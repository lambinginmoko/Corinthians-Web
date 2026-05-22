<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ViewingSchedule;
use App\Models\Property; 
use Illuminate\Http\Request;

class ViewingScheduleController extends Controller
{
    public function index()
    {
        $schedules = ViewingSchedule::with('property')->latest('scheduled_at')->paginate(10);
        return view('admin.viewing_schedules.index', compact('schedules'));
    }
}