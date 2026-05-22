<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subdivision;
use App\Models\Developer;
use Illuminate\Http\Request;

class SubdivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Subdivisions index view has been consolidated into admin.properties.index
        return redirect()->route('admin.properties.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $developers = Developer::orderBy('name')->get();
        return view('admin.subdivisions.create', compact('developers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'developer_id' => 'nullable|exists:developers,id',
            'new_developer_name' => 'nullable|string|max:255|unique:developers,name',
            'subdivision_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        // Resolve developer
        $developer = null;
        if (!empty($validated['new_developer_name'])) {
            $developer = Developer::create(['name' => $validated['new_developer_name']]);
        } elseif (!empty($validated['developer_id'])) {
            $developer = Developer::find($validated['developer_id']);
        }

        // Enforce selecting/creating a developer to avoid DB NOT NULL error on developer_name
        if (!$developer) {
            return back()->withInput()->with('error', 'Select a developer for this subdivision');
        }

        $subdivision = new Subdivision();
        $subdivision->subdivision_name = $validated['subdivision_name'];
        $subdivision->location = $validated['location'];
        $subdivision->developer_id = $developer->id;
        // Keep legacy column in sync if present
        $subdivision->developer_name = $developer->name;
        $subdivision->save();

        return redirect()->route('admin.properties.index')->with('success', 'Subdivision created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subdivision $subdivision)
    {
        $subdivision->load('properties.images');
        
        // Get paginated properties for this subdivision
        $properties = $subdivision->properties()->with('images')->latest()->paginate(12);
        
        return view('admin.subdivisions.show', compact('subdivision', 'properties'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subdivision $subdivision)
    {
        $developers = Developer::orderBy('name')->get();
        return view('admin.subdivisions.edit', compact('subdivision','developers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subdivision $subdivision)
    {
        $validated = $request->validate([
            'developer_id' => 'nullable|exists:developers,id',
            'new_developer_name' => 'nullable|string|max:255|unique:developers,name',
            'subdivision_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        $developer = null;
        if (!empty($validated['new_developer_name'])) {
            $developer = Developer::create(['name' => $validated['new_developer_name']]);
        } elseif (!empty($validated['developer_id'])) {
            $developer = Developer::find($validated['developer_id']);
        }

        $subdivision->subdivision_name = $validated['subdivision_name'];
        $subdivision->location = $validated['location'];
        if (!$developer && (is_null($subdivision->developer_id) || empty($subdivision->developer_name))) {
            return back()->withInput()->with('error', 'Select a developer for this subdivision');
        }
        if ($developer) {
            $subdivision->developer_id = $developer->id;
            $subdivision->developer_name = $developer->name;
        }
        $subdivision->save();

        return redirect()->route('admin.properties.index')->with('success', 'Subdivision updated successfully!');
    }

}