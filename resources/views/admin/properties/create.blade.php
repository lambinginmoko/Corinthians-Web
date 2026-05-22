@extends('layouts.admin')

@section('header', 'Add New Property')

@section('content')
<style>
    :root {
        --cream: #FAF9EE;
        --sage: #3E5F44;
        --dark-sage: #2A4030;
        --light-sage: #4A6B50;
        --accent-sage: #5A7B60;
        --accent-red: #B85450;
        --dark-red: #A13D39;
        --warm-cream: #F8F6F0;
    }
    
    body { 
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
    }
    
    .edit-container {
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
        min-height: 100vh;
        padding: 1rem 0;
    }
    
    .content-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.1);
        margin: 0 auto;
        max-width: 6xl;
    }
    
    .form-section {
        background: transparent;
        border: none;
        border-radius: 0;
        margin-bottom: 1.25rem;
        box-shadow: none;
        overflow: visible;
    }
    
    .section-header {
        color: var(--sage);
        padding: 0;
        margin: 1.25rem 0 0.75rem 0;
        font-size: 1.25rem;
        font-weight: 700;
        border-bottom: none;
    }
    
    .section-content {
        padding: 0;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .form-grid.two-cols {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .form-grid.full-width {
        grid-template-columns: 1fr;
    }
    
    .form-group {
        position: relative;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 0.5rem;
    }
    
    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
        color: #374151;
    }
    
    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 2px rgba(62, 95, 68, 0.1);
    }
    
    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .error-message {
        color: var(--accent-red);
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    
    .required-field .form-label::after {
        content: '*';
        color: var(--accent-red);
        margin-left: 0.25rem;
    }
    
    .helper-text {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
        line-height: 1.4;
    }
    
    .unit-specs-container {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .unit-specs-inputs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    
    .unit-specs-checkboxes {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    
    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .checkbox-item input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        accent-color: var(--sage);
    }
    
    .checkbox-item label {
        font-size: 0.875rem;
        color: #374151;
    }
    
    .uploaded-files-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .file-preview {
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        aspect-ratio: 1;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    
    .file-preview:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.15);
    }
    
    .file-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .file-overlay {
        position: absolute;
        inset: 0;
        background: rgba(184, 84, 80, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        transition: opacity 0.2s ease;
        cursor: pointer;
    }
    
    .file-preview:hover .file-overlay {
        opacity: 1;
    }
    
    .file-remove-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: #ffffff;
        color: #b91c1c;
        border: none;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.5rem;
        cursor: pointer;
    }
    
    .upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        padding: 2rem 1rem;
        text-align: center;
        transition: all 0.2s ease;
        background: #f9fafb;
    }
    
    .upload-area:hover {
        border-color: var(--sage);
        background: var(--cream);
    }
    
    .file-input {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        cursor: pointer;
    }
    
    .financing-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .form-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(62, 95, 68, 0.1);
        margin-top: 2rem;
    }
    
    .btn-primary {
        background-color: var(--sage);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }
    
    .btn-primary:hover {
        background-color: var(--dark-sage);
        transform: translateY(-1px);
    }
    
    .btn-secondary {
        background-color: white;
        color: var(--sage);
        border: 1px solid var(--sage);
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }
    
    .btn-secondary:hover {
        background-color: rgba(62, 95, 68, 0.1);
    }
    
    .no-files-message {
        text-align: center;
        color: #6b7280;
        font-style: italic;
        padding: 1.5rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        border: 1px dashed #d1d5db;
        font-size: 0.875rem;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .financing-grid {
            grid-template-columns: 1fr;
        }
        
        .unit-specs-inputs,
        .unit-specs-checkboxes {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .content-container {
            padding: 1rem;
        }
    }
</style>

<div class="edit-container">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="content-container">

            @if(session('error'))
                <div class="bg-red-100 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm mb-4">
                    <span class="font-medium">Error:</span> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="status" value="active">

                <!-- Property Details Section -->
                <div class="form-section">
                    <div class="section-header">Property Details</div>
                    <div class="section-content">
                        
                        <!-- Basic Info Grid -->
                        <div class="form-grid">
                            <div class="form-group required-field">
                                <label for="subdivision_id" class="form-label">Subdivision</label>
                                <select name="subdivision_id" id="subdivision_id" class="form-select" required>
                                    <option value="">Select Subdivision</option>
                                    @foreach($subdivisions as $subdivision)
                                        <option value="{{ $subdivision->id }}" {{ (old('subdivision_id') == $subdivision->id || (isset($subdivisionId) && $subdivisionId == $subdivision->id)) ? 'selected' : '' }}>
                                            {{ $subdivision->subdivision_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subdivision_id')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group required-field">
                                <label for="house_model_name" class="form-label">House Model Name</label>
                                <input type="text" name="house_model_name" id="house_model_name" class="form-input" value="{{ old('house_model_name') }}" required placeholder="Enter house model name">
                                @error('house_model_name')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Location (Auto-filled)</label>
                                <div id="location-display" class="form-input bg-gray-100 text-gray-600" style="pointer-events: none;">
                                    Select a subdivision to see the location
                                </div>
                                <p class="helper-text">Location is automatically determined by the selected subdivision.</p>
                            </div>
                        </div>

                        <!-- Pricing & Areas Row -->
                        <div class="form-grid">
                            <div class="form-group required-field">
                                <label for="price" class="form-label">Price (₱)</label>
                                <input type="number" name="price" id="price" class="form-input" value="{{ old('price') }}" min="0" step="0.01" placeholder="Enter listing price" required>
                                @error('price')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="lot_square_meters" class="form-label">Lot Square Meters</label>
                                <input type="number" name="lot_square_meters" id="lot_square_meters" class="form-input" value="{{ old('lot_square_meters') }}" min="0" step="0.01" placeholder="Enter lot square meters">
                                @error('lot_square_meters')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="floor_square_meters" class="form-label">Floor Square Meters</label>
                                <input type="number" name="floor_square_meters" id="floor_square_meters" class="form-input" value="{{ old('floor_square_meters') }}" min="0" step="0.01" placeholder="Enter floor square meters">
                                @error('floor_square_meters')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Address & Unit Specifications side by side -->
                        <div class="form-grid two-cols">
                            <div class="form-group">
                                <label for="address" class="form-label">Property Address (for Google Maps)</label>
                                <textarea name="address" id="address" class="form-textarea" rows="3" placeholder="Enter the complete address for Google Maps embedding">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                                <p class="helper-text">Enter the complete address to display the property location on a map.</p>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Unit Specifications</label>
                                <div class="unit-specs-container">
                                    <div class="unit-specs-inputs">
                                        <div>
                                            <label for="bedrooms" class="block text-xs font-medium text-gray-700 mb-1">Bedroom</label>
                                            <input type="number" name="unit_specifications[bedrooms]" id="bedrooms" class="form-input" value="{{ old('unit_specifications.bedrooms') }}" min="0" placeholder="0">
                                        </div>
                                        <div>
                                            <label for="bathroom" class="block text-xs font-medium text-gray-700 mb-1">Bathroom</label>
                                            <input type="number" name="unit_specifications[bathroom]" id="bathroom" class="form-input" value="{{ old('unit_specifications.bathroom') }}" min="0" placeholder="0">
                                        </div>
                                        <div>
                                            <label for="storey" class="block text-xs font-medium text-gray-700 mb-1">Storey</label>
                                            <input type="number" name="unit_specifications[storey]" id="storey" class="form-input" value="{{ old('unit_specifications.storey') }}" min="1" max="10" placeholder="1">
                                        </div>
                                    </div>
                                    <div class="unit-specs-checkboxes">
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="unit_specifications[living_room]" id="living_room" value="1" {{ old('unit_specifications.living_room') ? 'checked' : '' }}>
                                            <label for="living_room">Living Room</label>
                                        </div>
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="unit_specifications[kitchen]" id="kitchen" value="1" {{ old('unit_specifications.kitchen') ? 'checked' : '' }}>
                                            <label for="kitchen">Kitchen</label>
                                        </div>
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="unit_specifications[dining_area]" id="dining_area" value="1" {{ old('unit_specifications.dining_area') ? 'checked' : '' }}>
                                            <label for="dining_area">Dining</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description full width -->
                        <div class="form-grid full-width">
                            <div class="form-group">
                                <label for="description" class="form-label">Property Description</label>
                                <textarea name="description" id="description" class="form-textarea" rows="3" placeholder="Describe the property features, location benefits, and unique selling points...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financing Options Section -->
                <div class="form-section">
                    <div class="section-header">Financing Options</div>
                    <div class="section-content">
                        
                        <div class="financing-grid">
                            <div>
                                <label for="total_contract_price" class="form-label">Total Contract Price (₱)</label>
                                <input type="number" name="total_contract_price" id="total_contract_price" class="form-input" value="{{ old('total_contract_price') }}" min="0" step="0.01" placeholder="Enter TCP">
                                @error('total_contract_price')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label for="reservation_fee" class="form-label">Reservation Fee (₱)</label>
                                <input type="number" name="reservation_fee" id="reservation_fee" class="form-input" value="{{ old('reservation_fee') }}" min="0" step="0.01" placeholder="Enter reservation fee">
                                @error('reservation_fee')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label for="net_downpayment" class="form-label">Net Downpayment (₱)</label>
                                <input type="number" name="net_downpayment" id="net_downpayment" class="form-input" value="{{ old('net_downpayment') }}" min="0" step="0.01" placeholder="Enter net downpayment">
                                @error('net_downpayment')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label for="loan_amount" class="form-label">Loan Amount (₱)</label>
                                <input type="number" name="loan_amount" id="loan_amount" class="form-input" value="{{ old('loan_amount') }}" min="0" step="0.01" placeholder="Enter loan amount">
                                @error('loan_amount')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label for="monthly_amortization" class="form-label">Monthly Amortization (₱)</label>
                                <input type="number" name="monthly_amortization" id="monthly_amortization" class="form-input" value="{{ old('monthly_amortization') }}" min="0" step="0.01" placeholder="Enter monthly amortization">
                                @error('monthly_amortization')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label for="required_income" class="form-label">Required Income (₱)</label>
                                <input type="number" name="required_income" id="required_income" class="form-input" value="{{ old('required_income') }}" min="0" step="0.01" placeholder="Enter required income">
                                @error('required_income')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add New Images Section -->
                <div class="form-section">
                    <div class="section-header">Add New Images</div>
                    <div class="section-content">
                        <div class="upload-area">
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <p class="text-sm font-medium text-gray-700 mb-1">Upload New Property Images</p>
                                <p class="text-xs text-gray-500 mb-3">PNG, JPG, GIF up to 10MB each. Select multiple files to upload.</p>
                            </div>
                            <input type="file" name="images[]" id="images" multiple accept="image/*" class="file-input">
                        </div>
                        @error('images')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Uploaded Files Preview Section -->
                <div class="form-section">
                    <div class="section-header">Uploaded Files Preview</div>
                    <div class="section-content">
                        <div id="uploaded-files-preview" class="uploaded-files-grid">
                            <div class="no-files-message">
                                No files uploaded yet. Select files below to preview them here.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" onclick="history.back()" class="btn-secondary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </button>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Property
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Subdivision data for location auto-fill
    const subdivisions = @json($subdivisions->keyBy('id'));

    const subdivisionSelect = document.getElementById('subdivision_id');
    const locationDisplay = document.getElementById('location-display');

    if (subdivisionSelect && locationDisplay) {
        subdivisionSelect.addEventListener('change', function() {
            const selectedId = this.value;
            if (selectedId && subdivisions[selectedId]) {
                locationDisplay.textContent = subdivisions[selectedId].location;
                locationDisplay.classList.remove('text-gray-600');
                locationDisplay.classList.add('text-gray-900');
            } else {
                locationDisplay.textContent = 'Select a subdivision to see the location';
                locationDisplay.classList.remove('text-gray-900');
                locationDisplay.classList.add('text-gray-600');
            }
        });
    }

    // File upload preview functionality
    const fileInput = document.getElementById('images');
    const previewContainer = document.getElementById('uploaded-files-preview');
    let previewClickBound = false;

    if (fileInput && previewContainer) {
        fileInput.addEventListener('change', function(e) {
            const files = e.target.files;
            
            if (files.length === 0) {
                previewContainer.innerHTML = '<div class="no-files-message">No files uploaded yet. Select files below to preview them here.</div>';
                return;
            }
            
            previewContainer.innerHTML = '';
            
            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'file-preview';
                        previewDiv.innerHTML = `
                            <img src="${e.target.result}" alt="Preview ${index + 1}">
                            <div class="file-overlay">
                                <button type="button" class="file-remove-btn" data-index="${index}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Remove
                                </button>
                            </div>
                        `;
                        previewContainer.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Bind click handler only once to avoid duplication on multiple changes
        if (!previewClickBound) {
            previewContainer.addEventListener('click', function(ev) {
                const btn = ev.target.closest('.file-remove-btn');
                if (!btn) return;
                const removeIndex = parseInt(btn.getAttribute('data-index'), 10);
                if (Number.isNaN(removeIndex)) return;

                const dt = new DataTransfer();
                Array.from(fileInput.files).forEach((f, i) => {
                    if (i !== removeIndex) dt.items.add(f);
                });
                fileInput.files = dt.files;

                const evt = new Event('change');
                fileInput.dispatchEvent(evt);
            });
            previewClickBound = true;
        }
    }
</script>
@endsection