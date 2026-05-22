@extends('layouts.admin')

@section('header', 'Add Developer')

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
    
    .form-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
    }
    
    .form-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        margin: 0;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 0.5rem;
    }
    
    .form-input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        transition: all 0.2s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .form-input.error {
        border-color: var(--accent-red);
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
</style>

<div class="form-container">
    <div class="max-w-xl mx-auto px-4 py-8">
        <div class="content-container">
            <div class="form-header">
                <h1 class="form-title">Add Developer</h1>
            </div>

            <form method="POST" action="{{ route('admin.developers.store') }}">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">Developer Name</label>
                    <input type="text" 
                           name="name" 
                           id="name"
                           value="{{ old('name') }}" 
                           required 
                           class="form-input @error('name') error @enderror"
                           placeholder="Enter developer name">
                    @error('name')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('admin.developers.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Developer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection