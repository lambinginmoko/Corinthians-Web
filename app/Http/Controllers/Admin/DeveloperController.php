<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Developer;
use Illuminate\Http\Request;

class DeveloperController extends Controller
{
    public function index()
    {
        $developers = Developer::orderBy('name')->paginate(12);
        return view('admin.developers.index', compact('developers'));
    }

    public function show(Developer $developer)
    {
        // No dedicated show page; redirect to index with filter if needed
        return redirect()->route('admin.developers.index');
    }

    public function create()
    {
        return view('admin.developers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:developers,name',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = ['name' => $validated['name']];
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('developer_logos', 'public');
            $data['logo_path'] = $path;
        }

        Developer::create($data);

        return redirect()->route('admin.developers.index')
            ->with('success', 'Developer added successfully');
    }

    public function update(Request $request, Developer $developer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:developers,name,' . $developer->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $developer->name = $validated['name'];
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('developer_logos', 'public');
            $developer->logo_path = $path;
        }
        $developer->save();

        return back()->with('success', 'Developer updated');
    }

}


