<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Subdivision;
use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with(['images', 'subdivision'])->latest()->paginate(10);
        $subdivisions = Subdivision::withCount('properties')->latest()->paginate(12);
        $developers = Developer::with(['subdivisions' => function($q){
            $q->withCount('properties');
        }])->orderBy('name')->get();

        return view('admin.properties.index', compact('properties', 'subdivisions', 'developers'));
    }

    public function create(Request $request)
    {
        $subdivisionId = $request->query('subdivision_id');
        $subdivisions = \App\Models\Subdivision::orderBy('subdivision_name')->get();

        return view('admin.properties.create', compact('subdivisions', 'subdivisionId'));
    }

    public function store(Request $request)
    {
        \Log::info('Property creation request data:', $request->all());
        
        $validated = $request->validate([
            'description' => 'nullable|string',
            'subdivision_id' => 'required|exists:subdivisions,id',
            'house_model_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            
            // Financing options validation
            'total_contract_price' => 'nullable|numeric|min:0',
            'reservation_fee' => 'nullable|numeric|min:0',
            'net_downpayment' => 'nullable|numeric|min:0',
            'loan_amount' => 'nullable|numeric|min:0',
            'monthly_amortization' => 'nullable|numeric|min:0',
            'required_income' => 'nullable|numeric|min:0',
            
            'lot_square_meters' => 'nullable|numeric|min:0',
            'floor_square_meters' => 'nullable|numeric|min:0',
            'unit_specifications' => 'nullable|array',
            'unit_specifications.bedrooms' => 'nullable|integer|min:0',
            'unit_specifications.living_room' => 'nullable|boolean',
            'unit_specifications.bathroom' => 'nullable|integer|min:0',
            'unit_specifications.kitchen' => 'nullable|boolean',
            'unit_specifications.dining_area' => 'nullable|boolean',
            'unit_specifications.storey' => 'nullable|integer|min:1|max:10',    
            'address' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        try {
            $property = Property::create($validated);
            \Log::info('Property created successfully with ID: ' . $property->id);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('property_images', 'public');
                    
                    $property->images()->create([
                        'path' => $path,
                        'order' => $index,
                    ]);
                }
                \Log::info('Images uploaded successfully');
            }

            return redirect()->route('admin.properties.index')->with('success', 'Property created successfully!');
        } catch (\Exception $e) {
            \Log::error('Error creating property: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error creating property: ' . $e->getMessage());
        }
    }

    public function show(Property $property)
    {
        return redirect()->route('admin.properties.edit', $property);
    }

    public function edit(Property $property)
    {
        $property->load(['images', 'subdivision']);
        $subdivisions = Subdivision::orderBy('subdivision_name')->get();
        return view('admin.properties.edit', compact('property', 'subdivisions'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'description' => 'nullable|string',
            'subdivision_id' => 'required|exists:subdivisions,id',
            'house_model_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',            
            'lot_square_meters' => 'nullable|numeric|min:0',
            'floor_square_meters' => 'nullable|numeric|min:0',
            'unit_specifications' => 'nullable|array',
            'unit_specifications.bedrooms' => 'nullable|integer|min:0',
            'unit_specifications.living_room' => 'nullable|boolean',
            'unit_specifications.bathroom' => 'nullable|integer|min:0',
            'unit_specifications.kitchen' => 'nullable|boolean',
            'unit_specifications.dining_area' => 'nullable|boolean',
            'unit_specifications.storey' => 'nullable|integer|min:1|max:10',
            'amenities' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive', 'reserved'])],
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'existing_images_to_delete' => 'nullable|array',
            'existing_images_to_delete.*' => 'integer|exists:property_images,id',

            // Financing options validation
            'total_contract_price' => 'nullable|numeric|min:0',
            'reservation_fee' => 'nullable|numeric|min:0',
            'net_downpayment' => 'nullable|numeric|min:0',
            'loan_amount' => 'nullable|numeric|min:0',
            'monthly_amortization' => 'nullable|numeric|min:0',
            'required_income' => 'nullable|numeric|min:0',
        ]);

        $property->update($validated);

        $property->update([
            'total_contract_price' => $request->total_contract_price,
            'reservation_fee'      => $request->reservation_fee,
            'net_downpayment'      => $request->net_downpayment,
            'downpayment_terms'    => json_encode($request->downpayment_terms),
            'loan_amount'          => $request->loan_amount,
            'monthly_amortization' => $request->monthly_amortization,
            'required_income'      => $request->required_income,
        ]);

        if (isset($validated['existing_images_to_delete'])) {
            $imagesToDelete = PropertyImage::whereIn('id', $validated['existing_images_to_delete'])
                                          ->where('property_id', $property->id)
                                          ->get();
            foreach ($imagesToDelete as $image) {
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            $maxOrder = $property->images()->max('order') ?? -1;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('property_images', 'public');
                $property->images()->create([
                    'path' => $path,
                    'order' => $maxOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully!');
    }


    public function toggleStatus(Property $property)
    {
        $property->status = $property->status === 'active' ? 'reserved' : 'active';
        $property->save();

        return back()->with('success', 'Property status updated to ' . $property->status);
    }

    // API endpoint for chatbot to get financing data
    public function getFinancingData(Property $property)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_contract_price' => $property->total_contract_price,
                'reservation_fee' => $property->reservation_fee,
                'net_downpayment' => $property->net_downpayment,
                'downpayment_terms' => $property->downpayment_terms,
                'loan_amount' => $property->loan_amount,
                'monthly_amortization' => $property->monthly_amortization,
                'required_income' => $property->required_income,
                'has_financing_data' => $property->hasFinancingData()
            ]
        ]);
    }
}