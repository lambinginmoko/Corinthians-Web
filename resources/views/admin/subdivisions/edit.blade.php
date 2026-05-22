@extends('layouts.admin')

@section('header', 'Edit Subdivision')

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
    
    .form-container {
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
    }
    
    .form-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 1.5rem;
    }
    
    .left-column {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .right-column {
        display: flex;
        flex-direction: column;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 0.5rem;
    }
    
    .required {
        color: var(--accent-red);
    }
    
    .form-input, .form-select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        transition: all 0.2s;
        background: white;
    }
    
    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .form-input.error, .form-select.error {
        border-color: var(--accent-red);
    }
    
    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        resize: vertical;
        min-height: 80px;
        transition: all 0.2s;
        background: white;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .helper-text {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }
    
    .quick-add-text {
        font-size: 0.75rem;
        color: var(--sage);
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    
    .error-message {
        color: var(--accent-red);
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(62, 95, 68, 0.1);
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
        transition: background-color 0.2s;
    }
    
    .btn-primary:hover {
        background-color: var(--dark-sage);
    }
    
    .btn-secondary {
        background-color: rgba(62, 95, 68, 0.1);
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
        transition: all 0.2s;
    }
    
    .btn-secondary:hover {
        background-color: var(--sage);
        color: white;
    }
    
    .error-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }
    
    @media (max-width: 768px) {
        .form-layout {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .content-container {
            padding: 1.5rem;
        }
    }
</style>

<div class="form-container">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="content-container">
            
            @if(session('error'))
                <div class="error-alert">
                    <span class="font-medium">Error:</span> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.subdivisions.update', $subdivision) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Main Layout: Developer/Quick Add on left, Location on right -->
                <div class="form-layout">
                    <!-- Left Column: Developer and Quick Add -->
                    <div class="left-column">
                        <!-- Developer Select -->
                        <div class="form-group">
                            <label for="developer_id" class="form-label">
                                Developer <span class="required">*</span>
                            </label>
                            <select name="developer_id" id="developer_id" class="form-select @error('developer_id') error @enderror">
                                <option value="">Select existing developer</option>
                                @foreach($developers as $dev)
                                    <option value="{{ $dev->id }}" {{ old('developer_id', $subdivision->developer_id) == $dev->id ? 'selected' : '' }}>{{ $dev->name }}</option>
                                @endforeach
                            </select>
                            @error('developer_id')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quick Add Developer -->
                        <div class="form-group">
                            <div class="quick-add-text">Quick Add</div>
                            <input type="text" 
                                   name="new_developer_name" 
                                   id="new_developer_name" 
                                   value="{{ old('new_developer_name') }}"
                                   class="form-input @error('new_developer_name') error @enderror"
                                   placeholder="New developer name (unique)">
                            @error('new_developer_name')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subdivision Name -->
                        <div class="form-group">
                            <label for="subdivision_name" class="form-label">
                                Subdivision Name <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="subdivision_name" 
                                   id="subdivision_name" 
                                   value="{{ old('subdivision_name', $subdivision->subdivision_name) }}"
                                   class="form-input @error('subdivision_name') error @enderror"
                                   placeholder="Enter subdivision name (e.g., Green Meadows Residences 5)"
                                   required>
                            @error('subdivision_name')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column: Location -->
                    <div class="right-column">
                        <div class="form-group">
                            <label for="location" class="form-label">
                                Location <span class="required">*</span>
                            </label>
                            <textarea name="location" 
                                      id="location" 
                                      class="form-textarea @error('location') error @enderror" 
                                      rows="3" 
                                      placeholder="Enter location (City + Barangay + Province)"
                                      required>{{ old('location', $subdivision->location) }}</textarea>
                            <p class="helper-text">Format: City, Barangay, Province (e.g., Quezon City, Barangay 123, Metro Manila)</p>
                            @error('location')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="button" onclick="history.back()" class="btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="btn-primary">
                        Update Subdivision
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection