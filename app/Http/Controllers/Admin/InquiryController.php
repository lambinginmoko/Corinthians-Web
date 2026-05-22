<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\InquiryDocument;
use Illuminate\Http\Request;
use App\Notifications\ViewingConfirmed;
use App\Notifications\ViewingDeclined;
use App\Notifications\ViewingRescheduled;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class InquiryController extends Controller
{
    /**
     * Display a listing of the inquiries for admin.
     */
    public function index(Request $request)
    {
        $query = Inquiry::with('property');
        $searchTerm = $request->get('search');
        $hasSearch = false;
        
        // Add search functionality for inquirer name
        if ($request->filled('search') && trim($searchTerm) !== '') {
            $hasSearch = true;
            $searchTerm = trim($searchTerm);
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }
        
        // Fetch inquiries ordered by latest creation
        $inquiries = $query->latest()->paginate(12); // Paginate for admin view

        return view('admin.inquiries.index', compact('inquiries', 'searchTerm', 'hasSearch'));
    }

    /**
     * Display the specified inquiry.
     */
    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Check for scheduling conflicts
     */
    private function hasSchedulingConflict($scheduledAt, $excludeInquiryId = null)
    {
        $oneHourLater = Carbon::parse($scheduledAt)->addHour();
    
    $query = Inquiry::whereNotNull('scheduled_at')
        ->whereIn('status', ['Confirmed', 'Rescheduled', 'Pending'])
        ->where(function($q) use ($scheduledAt, $oneHourLater) {
            $q->whereBetween('scheduled_at', [$scheduledAt, $oneHourLater])
              ->orWhere(function($q) use ($scheduledAt) {
                  // MySQL compatible overlap check:
                  // scheduled_at <= scheduledAt AND scheduled_at + 1 hour > scheduledAt
                  $q->where('scheduled_at', '<=', $scheduledAt)
                    ->whereRaw('DATE_ADD(scheduled_at, INTERVAL 1 HOUR) > ?', [$scheduledAt]);
              });
        });
    
    if ($excludeInquiryId) {
        $query->where('id', '!=', $excludeInquiryId);
    }
    
    return $query->exists();
    }

    /**
     * Update the inquiry status and send notifications.
     */
    public function update(Request $request, Inquiry $inquiry)
{
    $request->validate([
        'status' => 'required|in:Confirmed,Declined,Rescheduled',
        'scheduled_date' => 'required_if:status,Rescheduled|date',
        'scheduled_time' => 'required_if:status,Rescheduled|date_format:H:i',
        'decline_reason' => 'required_if:status,Declined|string|max:1000',
        'confirm_message' => 'nullable|string|max:1000',
        'reschedule_message' => 'nullable|string|max:1000',
    ]);

    // ✅ If Confirmed → rely on user's preferred schedule
    if ($request->status === 'Confirmed') {
        if ($inquiry->scheduled_at) {
            if ($this->hasSchedulingConflict($inquiry->scheduled_at, $inquiry->id)) {
                return redirect()->back()
                    ->with('error', 'Cannot confirm: Another viewing is scheduled within 1 hour of this time. Please reschedule first.')
                    ->withInput();
            }
        } else {
            return redirect()->back()
                ->with('error', 'No preferred viewing date/time provided by the inquirer.')
                ->withInput();
        }
    }

    // ✅ If Rescheduled → admin provides a new time
    if ($request->status === 'Rescheduled' && $request->scheduled_date && $request->scheduled_time) {
        $scheduledAt = $request->scheduled_date . ' ' . $request->scheduled_time . ':00';
        if ($this->hasSchedulingConflict($scheduledAt, $inquiry->id)) {
            return redirect()->back()
                ->with('error', 'Scheduling conflict: Another viewing is scheduled within 1 hour of this time.')
                ->withInput();
        }
        $inquiry->scheduled_at = $scheduledAt;
    }

    // Update status and messages if provided
    $inquiry->status = $request->status;
    
    // Increment status change count if status is actually changing
    if ($inquiry->getOriginal('status') !== $request->status) {
        $inquiry->status_change_count = $inquiry->status_change_count + 1;
    }
    
    if ($request->status === 'Declined' && $request->has('decline_reason')) {
        $inquiry->decline_reason = $request->decline_reason;
    }
    if ($request->status === 'Confirmed' && $request->has('confirm_message')) {
        $inquiry->confirm_message = $request->confirm_message;
    }
    if ($request->status === 'Rescheduled' && $request->has('reschedule_message')) {
        $inquiry->reschedule_message = $request->reschedule_message;
    }
    $inquiry->save();

    // ✅ Send appropriate email notification
    try {
        switch ($request->status) {
            case 'Confirmed':
                Notification::route('mail', $inquiry->email)
                    ->notify(new ViewingConfirmed($inquiry));
                break;

            case 'Declined':
                Notification::route('mail', $inquiry->email)
                    ->notify(new ViewingDeclined($inquiry));
                break;

            case 'Rescheduled':
                Notification::route('mail', $inquiry->email)
                    ->notify(new ViewingRescheduled($inquiry));
                break;
        }
    } catch (\Exception $e) {
        \Log::error('Email notification failed: ' . $e->getMessage());
    }

    return redirect()->route('admin.inquiries.show', $inquiry)
        ->with('success', 'Inquiry status updated successfully!');
}

    /**
     * Store a new inquiry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            // other validation rules...
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
        ]);

        $scheduled_at = $validated['scheduled_date'] . ' ' . $validated['scheduled_time'];

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            // other fields...
            'scheduled_at' => $scheduled_at,
        ]);

        return redirect()->back()->with('success', 'Your viewing request has been sent!');
    }

    /**
     * Calendar view of inquiries.
     */
    public function calendar()
    {
        try {
            // Fetch inquiries with scheduled dates - include ALL statuses
            $inquiries = Inquiry::whereNotNull('scheduled_at')
                ->whereIn('status', ['Confirmed', 'Rescheduled', 'Pending'])
                ->with('property')
                ->get();

            $events = [];

            foreach ($inquiries as $inquiry) {
                if (!$inquiry->scheduled_at) continue;

                try {
                    $scheduledAt = Carbon::parse($inquiry->scheduled_at);
                    
                    // Format time with AM/PM
                    $timeFormatted = $scheduledAt->format('g:i A');
                    
                    // Create title with time and inquirer name only
                    $title = $timeFormatted . ' - ' . $inquiry->name;

                    $events[] = [
                        'title' => $title,
                        'start' => $scheduledAt->toIso8601String(),
                        'url' => route('admin.inquiries.show', $inquiry->id),
                        'color' => $inquiry->status === 'Confirmed' ? '#3E5F44' : // Green for confirmed
                                  ($inquiry->status === 'Rescheduled' ? '#CC9900' : // Amber for rescheduled
                                  '#6c757d'), // Gray for pending
                        'extendedProps' => [
                            'status' => $inquiry->status,
                            'inquirer' => $inquiry->name,
                            'property' => $inquiry->property->name ?? 'Unknown Property',
                            'time' => $timeFormatted
                        ]
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }

            return view('admin.inquiries.calendar', compact('events'));
        } catch (\Exception $e) {
            \Log::error('Calendar error: ' . $e->getMessage());
            $events = [];
            return view('admin.inquiries.calendar', compact('events'));
        }
    }

    public function downloadDocument(Inquiry $inquiry, InquiryDocument $document, Request $request)
    {
        // Verify the document belongs to the inquiry
        if ($document->inquiry_id !== $inquiry->id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Check if the file exists
        if (!Storage::exists($document->file_path)) {
            abort(404, 'File not found.');
        }
        
        // If it's a preview request, return the file for display
        if ($request->has('preview')) {
            return response()->file(Storage::path($document->file_path));
        }
        
        // Otherwise, download the file
        return Storage::download($document->file_path, $document->original_name);
    }
}