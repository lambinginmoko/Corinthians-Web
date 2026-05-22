@extends('layouts.admin')

@section('header', 'Properties Management')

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
    
    .subdivision-container {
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
    
    .page-title {
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.25rem;
    }

    .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.page-header .page-title {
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
    }
    
    /* Developers Section - Clean Design */
    .developers-section {
        background: white;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .developers-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    
    .developers-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--sage);
    }
    
    .developers-scroll-container {
        position: relative;
        overflow: hidden;
    }
    
    .developers-list {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 0.5rem;
        scroll-behavior: smooth;
        -ms-overflow-style: none;
        scrollbar-width: none;
        max-width: calc(5 * 200px + 4 * 1rem + 1rem); /* 5 cards + gaps + padding */
        width: 100%;
        overflow: hidden;
    }
    
    .developers-list::-webkit-scrollbar {
        display: none;
    }
    
    .developer-card {
        flex: 0 0 auto;
        width: 200px;
        height: 240px;
        max-width: 200px;
        display: flex;
        flex-direction: column;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
        background: white;
        cursor: pointer;
        overflow: hidden;
        box-sizing: border-box;
    }
    
    .developer-card.selected {
        border: 2px solid var(--sage);
        background: rgba(62, 95, 68, 0.05);
    }
    
    .developer-logo-container {
        height: 120px;
        background-color: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        border-bottom: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
    
    .developer-logo {
        max-height: 90px;
        max-width: 150px;
        object-fit: contain;
    }
    
    .developer-logo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
    }
    
    .developer-info {
        height: 120px;
        padding: 0.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    
    .developer-info-name {
        font-weight: 600;
        color: #1f2937;
        text-align: center;
        line-height: 1.25;
        margin-bottom: 0.75rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.875rem;
        height: 2.5rem;
        flex-shrink: 0;
    }
    
    .developer-stats {
        text-align: center;
        margin-top: 0;
    }
    
    .developer-stats .number {
        font-weight: 700;
        color: #111827;
        font-size: 1rem;
    }
    
    .developer-stats .label {
        color: #6b7280;
        font-size: 0.75rem;
    }
    
    .developer-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    /* Custom scrollbar for developers list */
    .developers-list::-webkit-scrollbar {
        display: block;
        height: 8px;
    }
    
    .developers-list::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    
    .developers-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    .developers-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* For Firefox */
    .developers-list {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
    
    .inline-dev-form {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .inline-dev-form h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 0.75rem;
    }
    
    .inline-dev-form .flex {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .inline-dev-form input[type="text"],
    .inline-dev-form input[type="file"] {
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .inline-dev-form input[type="text"] {
        flex: 1;
    }
    
    .inline-dev-form button {
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
    }
    
    .inline-dev-form button[type="submit"] {
        background-color: #059669;
        color: white;
        border: none;
    }
    
    .inline-dev-form button[type="button"] {
        background-color: white;
        color: #374151;
        border: 1px solid #d1d5db;
    }
    
    /* Subdivision Cards - Clean Design */
    .subdivision-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
        width: 100%;
        overflow: hidden;
    }
    
    .subdivision-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        width: 100%;
        max-width: 100%;
        height: 280px;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
    }
    
    .subdivision-header {
        margin-bottom: 1rem;
        flex-shrink: 0;
    }
    
    .subdivision-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.5rem;
        height: 2.5rem;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        flex-shrink: 0;
        line-height: 1.2;
        word-break: break-word;
    }
    
    .developer-name {
        font-size: 0.875rem;
        color: var(--accent-sage);
        font-weight: 500;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex-shrink: 0;
        margin-bottom: 0.5rem;
    }
    
    .subdivision-details {
        margin-bottom: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        color: #6b7280;
        min-height: 1.5rem;
        flex-shrink: 0;
        width: 100%;
        overflow: hidden;
    }
    
    .detail-icon {
        width: 1rem;
        height: 1rem;
        margin-right: 0.5rem;
        color: var(--sage);
        flex-shrink: 0;
    }
    
    .detail-text {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }
    
    .property-count {
        background: var(--warm-cream);
        border-radius: 0.375rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sage);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        flex-shrink: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .card-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
        flex-shrink: 0;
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
    }
    
    .btn-edit {
        background-color: rgba(62, 95, 68, 0.1);
        color: var(--sage);
        border: 1px solid var(--sage);
    }
    
    .faqs-table .btn-edit {
    flex: none;
    max-width: fit-content;
    white-space: nowrap;
}

    .btn-delete {
        background-color: rgba(184, 84, 80, 0.1);
        color: var(--accent-red);
        border: 1px solid var(--accent-red);
    }
    
    .btn-view {
        background-color: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid #3b82f6;
    }
    
    .no-subdivisions {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
    }
    
    .no-subdivisions-icon {
        width: 4rem;
        height: 4rem;
        margin: 0 auto 1rem;
        color: #d1d5db;
    }
    
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* Pagination container - centered layout */
    .mt-4.flex.justify-center {
        margin-top: 1.5rem !important;
    }

    /* Alert styles */
    .alert {
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .alert-success {
        background-color: #d1fae5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    
    .alert-error {
        background-color: #fee2e2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .subdivision-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 900px) {
        .subdivision-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 600px) {
        .subdivision-grid {
            grid-template-columns: 1fr;
        }

        .content-container {
            padding: 1rem;
        }

        .developers-header,
        .page-header {
            flex-direction: column;
            align-items: stretch;
            gap: 0.75rem;
        }

        .developer-actions {
            width: 100%;
            flex-direction: column;
        }

        .developer-actions .btn-sm,
        .page-header .btn-primary {
            width: 100%;
            justify-content: center;
        }

        .card-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .card-actions .btn-sm {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .subdivision-card {
            padding: 1rem;
            height: 260px;
        }
        
        .developer-card {
            width: 180px;
            height: 220px;
            max-width: 180px;
        }
        
        .developer-info {
            height: 100px;
        }
        
        .developer-info-name {
            height: 2rem;
            font-size: 0.8rem;
        }
    }
</style>

<!-- Developers Section -->
            <div class="developers-section">
                <div class="developers-header">
                    <h2 class="developers-title">Developers</h2>
                    <div class="developer-actions">
                        <a href="{{ route('admin.developers.index') }}" class="btn-sm btn-view" title="Manage Developers">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Manage
                        </a>
                        <button class="btn-sm btn-edit" onclick="toggleDevForm()">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Developer
                        </button>
                    </div>
                </div>

                <div class="developers-scroll-container">
                    <div id="developersList" class="developers-list">
                        @foreach($developers as $dev)
                            <div class="developer-card" data-dev-id="{{ $dev->id }}" onclick="selectDeveloper({{ $dev->id }})">
                                <!-- Logo Container with Fixed Height -->
                                <div class="developer-logo-container">
                                    @if($dev->logo_path)
                                        <img src="{{ \App\Helpers\ImageHelper::getImageUrl($dev->logo_path) }}" alt="{{ $dev->name }} logo" class="developer-logo">
                                    @else
                                        <div class="developer-logo-placeholder">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Info Container with Fixed Height -->
                                <div class="developer-info">
                                    <div class="developer-info-name" title="{{ $dev->name }}">{{ $dev->name }}</div>
                                    <div class="developer-stats">
                                        <span class="number">{{ $dev->subdivisions->count() }}</span>
                                        <span class="label">subdivisions</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Add Developer Form -->
                <div id="devFormMain" class="inline-dev-form" style="display:none; margin-top:16px;">
                    <h3>Add Developer</h3>
                    <form method="POST" action="{{ route('admin.developers.store') }}" enctype="multipart/form-data" class="flex items-center gap-2">
                        @csrf
                        <input type="text" name="name" placeholder="Developer name" required>
                        <input type="file" name="logo" accept="image/*">
                        <button type="submit">Save</button>
                        <button type="button" onclick="toggleDevForm()">Cancel</button>
                    </form>
                </div>
            </div>

            <div class="subdivision-container">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="content-container">
            <!-- Page Header -->
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 class="page-title" style="margin: 0;">Subdivisions</h2>
    <a id="addSubBtn" href="{{ route('admin.subdivisions.create') }}" class="btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add Subdivision
    </a>
</div>

            <!-- Subdivisions Section -->
            @if($subdivisions->count() > 0)
                <div class="subdivision-grid" id="subsGrid">
                    @foreach($subdivisions as $subdivision)
                        <div class="subdivision-card" data-dev="{{ $subdivision->developer_id }}">
                            <div class="subdivision-header">
                                <h3 class="subdivision-name" title="{{ $subdivision->subdivision_name }}">
                                    {{ Str::limit($subdivision->subdivision_name, 25) }}
                                    @if(strlen($subdivision->subdivision_name) > 25)
                                        <span class="text-gray-500">...</span>
                                    @endif
                                </h3>
                                <p class="developer-name" title="{{ $subdivision->developer_name }}">{{ $subdivision->developer_name }}</p>
                            </div>
                            <div class="subdivision-details">
                                <div class="detail-item">
                                    <svg class="detail-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="detail-text">{{ $subdivision->location }}</span>
                                </div>
                                <div class="property-count">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ $subdivision->properties_count }} {{ Str::plural('property', $subdivision->properties_count) }}
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.subdivisions.show', $subdivision) }}" class="btn-sm btn-view">View</a>
                                <a href="{{ route('admin.subdivisions.edit', $subdivision) }}" class="btn-sm btn-edit">Edit</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-4 flex justify-center">
                    {{ $subdivisions->links('custom-pagination') }}
                </div>
            @else
                <div class="no-subdivisions">
                    <svg class="no-subdivisions-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No Subdivisions Found</h3>
                    <p class="text-gray-500 mb-4">Get started by creating your first subdivision.</p>
                    <a href="{{ route('admin.subdivisions.create') }}" class="btn-primary">Add First Subdivision</a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
let selectedDev = null;

function toggleDevForm(){
    const el = document.getElementById('devFormMain');
    if (!el) return;
    el.style.display = (!el.style.display || el.style.display==='none') ? 'block' : 'none';
}

function selectDeveloper(id){
    selectedDev = id;
    
    // Update developer card selection
    document.querySelectorAll('.developer-card').forEach(card => {
        if (parseInt(card.getAttribute('data-dev-id')) === id) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
    
    // Filter subdivisions
    document.querySelectorAll('#subsGrid .subdivision-card').forEach(card => {
        const devId = card.getAttribute('data-dev');
        if (!devId || devId == id.toString()) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Update add subdivision button URL
    const addSub = document.getElementById('addSubBtn');
    if (addSub) {
        const base = addSub.getAttribute('data-base') || addSub.getAttribute('href');
        const url = new URL(base, window.location.origin);
        url.searchParams.set('developer_id', id);
        addSub.href = url.toString();
        addSub.setAttribute('data-base', base);
    }
}

// Initialize developer section - limit to 5 visible cards with horizontal scrollbar
(function(){
    function limitDevelopersVisible(){
        var list = document.getElementById('developersList');
        if(!list) return;
        var cards = list.querySelectorAll('.developer-card');
        if(cards.length === 0) return;
        var first = cards[0];
        var cardWidth = first.offsetWidth;
        var gap = 0;
        try {
            var style = window.getComputedStyle(list);
            var gapStr = style.columnGap || style.gap || '0';
            gap = parseFloat(gapStr) || 0;
        } catch(e) {}
        var visible = Math.min(5, cards.length); // Changed to 5 cards
        var totalWidth = (cardWidth * visible) + (gap * (visible - 1)) + 16;
        list.style.maxWidth = totalWidth + 'px';
        list.style.overflowX = cards.length > 5 ? 'auto' : 'hidden'; // Changed to 5 cards
    }
    document.addEventListener('DOMContentLoaded', limitDevelopersVisible);
    window.addEventListener('load', limitDevelopersVisible);
    window.addEventListener('resize', limitDevelopersVisible);
})();
</script>
@endsection