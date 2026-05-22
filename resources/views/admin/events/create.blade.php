@extends('layouts.admin')

@section('header', 'Create New Event')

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
    
    .bottom-row {
        display: grid;
        grid-template-columns: auto 1fr 1fr;
        gap: 2rem;
        margin-bottom: 1.5rem;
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
    
    .form-input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        transition: all 0.2s;
    }
    
    .form-input.compact {
        max-width: 150px;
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
        min-height: 80px;
        transition: all 0.2s;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }
    
    .upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
        transition: border-color 0.2s;
        background: #f9fafb;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .upload-area:hover {
        border-color: var(--sage);
        background: rgba(62, 95, 68, 0.02);
    }
    
    .upload-icon {
        width: 2.5rem;
        height: 2.5rem;
        margin: 0 auto 0.75rem;
        color: #9ca3af;
    }
    
    .upload-text {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .upload-label {
        color: var(--sage);
        font-weight: 600;
        cursor: pointer;
        text-decoration: underline;
    }
    
    .upload-label:hover {
        color: var(--dark-sage);
    }
    
    .upload-hint {
        font-size: 0.75rem;
        color: #9ca3af;
    }
    
    .current-image {
        background: var(--warm-cream);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .current-image img {
        width: 6rem;
        height: 4rem;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid #d1d5db;
    }
    
    .image-info {
        flex: 1;
    }
    
    .image-meta p {
        margin: 0.25rem 0;
        font-size: 0.75rem;
        color: #6b7280;
    }
    
    .upload-note {
        font-size: 0.75rem;
        color: var(--sage);
        margin-top: 0.5rem;
        font-style: italic;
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
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .bottom-row {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .form-input.compact {
            max-width: none;
        }
        
        .upload-area {
            min-height: 150px;
        }
    }
</style>

<div class="form-container">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="content-container">
            <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Main Grid: Title/Description on left, Image on right -->
                <div class="form-grid">
                    <!-- Left Column: Title and Description -->
                    <div class="left-column">
                        <div class="form-group">
                            <label for="title" class="form-label">
                                Event Title <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title') }}"
                                   class="form-input @error('title') error @enderror"
                                   placeholder="Enter event title"
                                   required>
                            @error('title')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">
                                Description
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3"
                                      class="form-textarea @error('description') error @enderror"
                                      placeholder="Enter event description">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column: Image Upload -->
                    <div class="right-column">
                        <div class="form-group">
                            <label for="image" class="form-label">
                                Event Image <span class="required">*</span>
                            </label>
                            
                            <!-- Current Image Display (hidden initially) -->
                            <div id="current-image-display" class="current-image" style="display: none;">
                                <img id="preview-image" src="" alt="Preview">
                                <div class="image-info">
                                    <div class="image-meta">
                                        <p><strong>File:</strong> <span id="file-name"></span></p>
                                        <p><strong>Size:</strong> <span id="file-size"></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="upload-area">
                                <svg class="upload-icon" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="upload-text">
                                    <label for="image" class="upload-label" id="upload-label">Upload an image</label>
                                    <span> or drag and drop</span>
                                    <input id="image" name="image" type="file" style="display: none;" accept="image/*" required>
                                </div>
                                <p class="upload-hint">PNG, JPG, GIF, WEBP up to 5MB</p>
                                <p id="upload-note" class="upload-note" style="display: none;">Upload a new image to replace the current one</p>
                            </div>
                            @error('image')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Bottom Row: Sort Order, Start Date, End Date -->
                <div class="bottom-row">
                    <div class="form-group">
                        <label for="sort_order" class="form-label">
                            Sort Order
                        </label>
                        <input type="number" 
                               name="sort_order" 
                               id="sort_order" 
                               value="{{ old('sort_order', 0) }}"
                               min="0"
                               class="form-input compact @error('sort_order') error @enderror"
                               placeholder="0">
                        @error('sort_order')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="start_date" class="form-label">
                            Start Date
                        </label>
                        <input type="date" 
                               name="start_date" 
                               id="start_date" 
                               value="{{ old('start_date') }}"
                               class="form-input @error('start_date') error @enderror">
                        @error('start_date')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date" class="form-label">
                            End Date
                        </label>
                        <input type="date" 
                               name="end_date" 
                               id="end_date" 
                               value="{{ old('end_date') }}"
                               class="form-input @error('end_date') error @enderror">
                        @error('end_date')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('admin.events.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn-primary">
                        Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Set minimum date for end_date based on start_date
document.getElementById('start_date').addEventListener('change', function() {
    const startDate = this.value;
    const endDateInput = document.getElementById('end_date');
    if (startDate) {
        endDateInput.min = startDate;
    }
});

// Handle file upload display
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Show the current image display
        const currentImageDisplay = document.getElementById('current-image-display');
        const previewImage = document.getElementById('preview-image');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const uploadLabel = document.getElementById('upload-label');
        const uploadNote = document.getElementById('upload-note');
        
        // Create preview URL
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Update file information
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        
        // Show the display and update labels
        currentImageDisplay.style.display = 'flex';
        uploadLabel.textContent = 'Upload new image';
        uploadNote.style.display = 'block';
    }
});

// Format file size for display
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>
@endsection