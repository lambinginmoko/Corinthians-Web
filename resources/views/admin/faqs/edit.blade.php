@extends('layouts.admin')

@section('header', 'Edit FAQ')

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
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: start;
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
    
    .required {
        color: var(--accent-red);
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
    
    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        resize: vertical;
        min-height: 120px;
        transition: all 0.2s;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .form-textarea.error {
        border-color: var(--accent-red);
    }
    
    .form-number {
        width: 100%;
        max-width: 6rem;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        transition: all 0.2s;
    }
    
    .form-number:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .error-message {
        color: var(--accent-red);
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }
    
    .bottom-section {
        grid-column: 1 / -1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: -3rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(62, 95, 68, 0.1);
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
    }
    
    .sort-order-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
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
    
    .form-help-text {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .bottom-section {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }
        
        .form-actions {
            justify-content: center;
        }
        
        .sort-order-container {
            justify-content: center;
        }
        
        .btn-primary, .btn-secondary {
            width: auto;
            justify-content: center;
        }
    }
</style>

<div class="form-container">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="content-container">
            <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <!-- Left Column - Question -->
                    <div>
                        <div class="form-group">
                            <label for="question" class="form-label">
                                Question <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="question" 
                                   id="question"
                                   value="{{ old('question', $faq->question) }}" 
                                   class="form-input @error('question') error @enderror" 
                                   placeholder="Enter the frequently asked question"
                                   required>
                            @error('question')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column - Answer -->
                    <div>
                        <div class="form-group">
                            <label for="answer" class="form-label">
                                Answer <span class="required">*</span>
                            </label>
                            <textarea name="answer" 
                                      id="answer"
                                      rows="6" 
                                      class="form-textarea @error('answer') error @enderror" 
                                      placeholder="Enter the detailed answer to this question"
                                      required>{{ old('answer', $faq->answer) }}</textarea>
                            @error('answer')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Bottom Section - Buttons and Sort Order -->
                    <div class="bottom-section">
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Update FAQ
                            </button>
                            <a href="{{ route('admin.faqs.index') }}" class="btn-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Cancel
                            </a>
                        </div>

                        <div class="sort-order-container">
                            <label for="sort_order" class="form-label" style="margin-bottom: 0; white-space: nowrap;">
                                Sort Order:
                            </label>
                            <input type="number" 
                                   name="sort_order" 
                                   id="sort_order"
                                   value="{{ old('sort_order', $faq->sort_order) }}" 
                                   min="0"
                                   class="form-number">
                            <p class="form-help-text" style="margin: 0 0 0 0.5rem;">Lower numbers appear first</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection