@extends('layouts.admin')

@section('header', 'Developers')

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
    
    .developers-container {
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
        min-height: 100vh;
        padding: 1rem 0;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        margin: 0;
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
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-weight: 500;
        font-size: 0.75rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        transition: all 0.2s;
    }
    
    .btn-secondary:hover {
        background-color: var(--sage);
        color: white;
    }
    
    .inline-form {
        background: var(--warm-cream);
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: none;
    }
    
    .form-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 1rem;
    }
    
    .form-row {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .form-input {
        flex: 1;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
    }
    
    .form-file {
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        background: white;
    }
    
    .btn-save {
        background-color: #059669;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
    }
    
    .btn-cancel {
        background-color: white;
        color: #374151;
        border: 1px solid #d1d5db;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
    }
    
    .developers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .developer-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: box-shadow 0.2s;
    }
    
    .developer-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    
    .developer-row {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
    }
    
    .developer-content {
        flex: 1;
        min-width: 0;
    }
    
    .developer-logo-section {
        flex: 0 0 auto;
    }
    
    .developer-name-form {
        margin-bottom: 1rem;
    }
    
    .developer-name-input {
        width: 100%;
        max-width: 240px;
        padding: 0.625rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-weight: 600;
        color: var(--sage);
        font-size: 0.875rem;
        background: var(--warm-cream);
    }
    
    .developer-name-input:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 2px rgba(62, 95, 68, 0.1);
    }
    
    .developer-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-sm {
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        transition: all 0.2s;
    }
    
    .btn-edit {
        background-color: rgba(62, 95, 68, 0.1);
        color: var(--sage);
        border: 1px solid var(--sage);
    }
    
    .btn-edit:hover {
        background-color: rgba(62, 95, 68, 0.2);
    }
    
    .btn-delete {
        background-color: rgba(184, 84, 80, 0.1);
        color: var(--accent-red);
        border: 1px solid var(--accent-red);
    }
    
    .btn-delete:hover {
        background-color: rgba(184, 84, 80, 0.2);
    }
    
    .developer-logo {
        width: 8rem;
        height: 8rem;
        border-radius: 0.75rem;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .developer-logo:hover {
        border-color: var(--sage);
    }
    
    .developer-logo-placeholder {
        width: 8rem;
        height: 8rem;
        border-radius: 0.75rem;
        background: #f1f5f9;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #9ca3af;
        transition: all 0.2s;
    }
    
    .developer-logo-placeholder:hover {
        border-color: var(--sage);
        background: rgba(62, 95, 68, 0.05);
    }
    
    .logo-file-input {
        display: none;
    }
    
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }
</style>

<div class="developers-container">
            <!-- Page Header -->
            <div class="page-header">
                <a href="{{ route('admin.properties.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <button onclick="toggleAddForm()" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add Developer
                </button>
            </div>

            <!-- Inline Add Form -->
            <div id="addDevForm" class="inline-form">
                <h3 class="form-title">Add New Developer</h3>
                <form method="POST" action="{{ route('admin.developers.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <input type="text" name="name" placeholder="Developer name" class="form-input" required>
                        <input type="file" name="logo" accept="image/*" class="form-file">
                        <button type="submit" class="btn-save">Save</button>
                        <button type="button" class="btn-cancel" onclick="toggleAddForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Developers Grid -->
            <div class="developers-grid">
                @foreach($developers as $developer)
                    <div class="developer-card">
                        <div class="developer-row">
                            <div class="developer-content">
                                <!-- Name Form -->
                                <form id="name-form-{{ $developer->id }}" method="POST" action="{{ route('admin.developers.update', $developer) }}" enctype="multipart/form-data" class="developer-name-form">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" 
                                           name="name" 
                                           value="{{ $developer->name }}" 
                                           class="developer-name-input" 
                                           title="{{ $developer->name }}">
                                </form>

                                <!-- Actions -->
                                <div class="developer-actions">
                                    <button type="button" class="btn-sm btn-edit" onclick="submitNameForm({{ $developer->id }})">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Update
                                    </button>
                                    
                                </div>
                            </div>

                            <!-- Logo Section -->
                            <div class="developer-logo-section">
                                <form method="POST" action="{{ route('admin.developers.update', $developer) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="name" value="{{ $developer->name }}">
                                    <input id="logo-input-{{ $developer->id }}" type="file" name="logo" accept="image/*" class="logo-file-input" onchange="this.form.submit()">
                                    <label for="logo-input-{{ $developer->id }}">
                                        @if($developer->logo_path)
                                            <img src="{{ \App\Helpers\ImageHelper::getImageUrl($developer->logo_path) }}" 
                                                 alt="{{ $developer->name }} logo" 
                                                 class="developer-logo">
                                        @else
                                            <div class="developer-logo-placeholder">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </label>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($developers->hasPages())
                <div class="pagination-container">
                    {{ $developers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleAddForm(){
    const form = document.getElementById('addDevForm');
    if (form.style.display === 'none' || !form.style.display) {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}
</script>
<script>
function submitNameForm(id){
    const form = document.getElementById(`name-form-${id}`);
    if(form){
        form.submit();
    }
}
</script>
@endsection