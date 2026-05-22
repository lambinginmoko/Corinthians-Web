<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyView;
use App\Models\Inquiry;
use App\Models\InquiryDocument; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryReceived;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PropertyController extends Controller
{
    private const MAX_MESSAGE_LENGTH = 5000;
    private const MAX_COMBINED_LENGTH = 10000;
    public function index()
    {
        $properties = Property::where('status', 'active')->with(['images', 'subdivision'])->latest()->paginate(12);
        
        // Get subdivisions and locations for filter dropdowns
        $subdivisions = \App\Models\Subdivision::orderBy('subdivision_name')->get();
        $locations = \App\Models\Subdivision::select('location')->distinct()->orderBy('location')->pluck('location');
        
        return view('properties.index', compact('properties', 'subdivisions', 'locations'));
    }

    public function search(Request $request)
    {
        $subdivisionId = $request->input('subdivision_id');
        $location = $request->input('location');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        $query = Property::where('status', 'active')->with(['images', 'subdivision']);

        if ($subdivisionId) {
            $query->where('subdivision_id', $subdivisionId);
        }

        if ($location) {
            $query->whereHas('subdivision', function($q) use ($location) {
                $q->where('location', 'like', '%' . $location . '%');
            });
        }

        if ($minPrice) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        $subdivisions = \App\Models\Subdivision::orderBy('subdivision_name')->get();
        $locations = \App\Models\Subdivision::select('location')->distinct()->orderBy('location')->pluck('location');

        return view('properties.index', compact('properties', 'subdivisions', 'locations'));
    }

    public function show(Property $property)
    {
        if (Auth::check()) {
            session(['inquiry_property_id' => $property->id]);
        }

        $property->load(['images', 'subdivision']);
        if ($property->status !== 'active') {
            abort(404, 'Property not found or not available.');
        }

        // Session-based view tracking (prevents refresh counting as multiple views)
        $viewedProperties = session('viewed_properties', []);
        
        if (!in_array($property->id, $viewedProperties)) {
            // Only create a view record if this property hasn't been viewed in this session
            PropertyView::create([
                'property_id' => $property->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            
            // Add this property to the viewed properties list in session
            $viewedProperties[] = $property->id;
            session(['viewed_properties' => $viewedProperties]);
        }

        return view('properties.show', compact('property'));
    }

    /**
     * Clear viewed properties session (useful for testing)
     */
    public function clearViewedProperties()
    {
        session()->forget('viewed_properties');
        return response()->json(['message' => 'Viewed properties session cleared']);
    }

    public function inquireForm(Property $property)
    {
        return view('properties.inquire-form', compact('property'));
    }

    /**
     * Handles both inquiries and negotiations.
     */
    public function submitInquiry(Request $request, Property $property)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('properties.show', $property);
        }

        if (!$user->hasVerifiedEmail()) {
            $request->session()->put('inquiry_property_id', $property->id);
            return back()
                ->withErrors([
                    'email_verification' => 'Please verify your email to submit an inquiry.',
                ])
                ->with('show_resend_verification', true);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:' . self::MAX_MESSAGE_LENGTH,
            'type' => 'required|in:inquiry,negotiation',
            'negotiation_message' => 'nullable|string|max:' . self::MAX_MESSAGE_LENGTH,
            // Make schedule viewing required together
            'viewing_date' => 'required|date|after_or_equal:today',
            'viewing_time' => 'required|date_format:H:i',
            'occupation_type' => 'nullable|in:locally_employed,ofw_seaman,business_owner',
            'proof_income' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'proof_billing' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'valid_ids' => 'nullable|array|min:2|max:2',
            'valid_ids.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'birth_marriage_cert' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'message.max' => 'Message cannot exceed ' . number_format(self::MAX_MESSAGE_LENGTH) . ' characters.',
            'negotiation_message.max' => 'Negotiation message cannot exceed ' . number_format(self::MAX_MESSAGE_LENGTH) . ' characters.',
            'proof_income.mimes' => 'Proof of Income must be a PDF, JPG, JPEG, PNG, DOC, or DOCX file.',
            'proof_income.max' => 'Proof of Income file size cannot exceed 5MB.',
            'proof_billing.mimes' => 'Proof of Billing must be a PDF, JPG, JPEG, PNG, DOC, or DOCX file.',
            'proof_billing.max' => 'Proof of Billing file size cannot exceed 5MB.',
            'valid_ids.*.mimes' => 'Valid IDs must be PDF, JPG, JPEG, PNG, DOC, or DOCX files.',
            'valid_ids.*.max' => 'Valid ID file size cannot exceed 5MB.',
            'birth_marriage_cert.mimes' => 'Birth/Marriage Certificate must be a PDF, JPG, JPEG, PNG, DOC, or DOCX file.',
            'birth_marriage_cert.max' => 'Birth/Marriage Certificate file size cannot exceed 5MB.',
        ]);

        $scheduledAt = null;
        if (!empty($validated['viewing_date']) && !empty($validated['viewing_time'])) {
            $scheduledAt = $validated['viewing_date'] . ' ' . $validated['viewing_time'] . ':00';
        }

        $inquiry = new Inquiry();
        $inquiry->property_id = $property->id;
        $inquiry->name = $validated['name'];
        $inquiry->email = $user->email;
        $inquiry->phone = $validated['phone'] ?? null;
        $inquiry->occupation_type = $validated['occupation_type'];
        $inquiry->scheduled_at = $scheduledAt;
        $inquiry->status = 'pending';

        // Negotiation vs regular inquiry with combined limit
        if ($validated['type'] === 'negotiation' && !empty($validated['negotiation_message'])) {
            $negotiationPart = "NEGOTIATION REQUEST:\n" . trim($validated['negotiation_message']);
            $additionalPart = !empty($validated['message']) ? "\n\nADDITIONAL MESSAGE:\n" . trim($validated['message']) : '';
            $combinedMessage = $negotiationPart . $additionalPart;

            if (strlen($combinedMessage) > self::MAX_COMBINED_LENGTH) {
                return back()->withErrors([
                    'message' => 'Combined negotiation and additional message is too long. Please shorten your messages.'
                ])->withInput();
            }

            $inquiry->message = $combinedMessage;
            $inquiry->inquiry_type = 'negotiation';
            $inquiry->negotiation_message = trim($validated['negotiation_message']);
        } else {
            $inquiry->message = $validated['message'] ?? 'No message provided';
            $inquiry->inquiry_type = 'inquiry';
            $inquiry->negotiation_message = null;
        }

        $inquiry->save();

        // Clear negotiation-related sessions for this property and general flags
        $this->clearNegotiationSessions($property->id);

        // Process documents
        $this->processDocumentUpload($inquiry, 'proof_income', $request->file('proof_income'));
        $this->processDocumentUpload($inquiry, 'proof_billing', $request->file('proof_billing'));
        $this->processDocumentUpload($inquiry, 'birth_marriage_cert', $request->file('birth_marriage_cert'));

        if ($request->hasFile('valid_ids')) {
            foreach ((array) $request->file('valid_ids') as $index => $file) {
                $this->processDocumentUpload($inquiry, 'valid_ids', $file, $index);
            }
        }

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Inquiry upon evaluation, please check your inbox from time to time for the inquiry details.');
    }

    /**
     * Clear all negotiation-related sessions for a property
     */
    private function clearNegotiationSessions($propertyId)
    {
        session()->forget([
            'negotiation_message_' . $propertyId,
            'negotiation_message',
            'immediate_redirect_to_property',
            'redirect_to_property',
        ]);
    }

    /**
     * API endpoint to clear negotiation session
     */
    public function clearNegotiationSession($propertyId)
    {
        $this->clearNegotiationSessions($propertyId);
        return response()->json(['success' => true]);
    }

    /**
     * API endpoint to clear redirect session
     */
    public function clearRedirectSession()
    {
        session()->forget([
            'negotiation_message',
            'immediate_redirect_to_property',
            'redirect_to_property',
        ]);
        return response()->json(['success' => true]);
    }

    /**
     * Process and store uploaded documents
     */
    private function processDocumentUpload($inquiry, $documentType, $file, $index = null)
    {
        if ($file && $file->isValid()) {
            $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/documents', $filename);

            InquiryDocument::create([
                'inquiry_id' => $inquiry->id,
                'document_type' => $documentType,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }
    }
}
