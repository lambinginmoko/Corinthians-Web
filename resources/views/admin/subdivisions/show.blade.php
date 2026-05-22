@extends('layouts.admin')

@section('header', 'Subdivision Details')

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
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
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
    
    .subdivision-info {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--accent-sage);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-icon {
        width: 1rem;
        height: 1rem;
        color: var(--sage);
    }
    
    .info-value {
        font-size: 1.125rem;
        color: #374151;
        font-weight: 500;
    }
    
    .properties-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--sage);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-icon {
        width: 1.25rem;
        height: 1.25rem;
        color: var(--accent-sage);
    }
    
    .properties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        width: 100%;
        overflow: hidden;
    }
    
    .property-card {
        background: var(--warm-cream);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        transition: all 0.2s;
        width: 100%;
        max-width: 100%;
        height: 320px;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
    }
    
    .property-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .property-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 1rem;
        line-height: 1.2;
        height: 2.5rem;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        flex-shrink: 0;
        word-break: break-word;
    }
    
    .property-details {
        margin-bottom: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
        color: #6b7280;
        min-height: 1.5rem;
        flex-shrink: 0;
        width: 100%;
        overflow: hidden;
    }
    
    .detail-label {
        font-weight: 500;
        color: #374151;
        flex-shrink: 0;
        min-width: 80px;
        max-width: 80px;
    }
    
    .detail-value {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
        max-width: calc(100% - 80px);
        text-align: right;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 9999px;
    }
    
    .status-badge.active {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .status-badge.inactive {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .property-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--accent-sage);
        margin-bottom: 1.5rem;
        flex-shrink: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .property-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
        flex-shrink: 0;
    }

    /* Ensure action controls align and take equal width */
    .property-actions > a,
    .property-actions > form {
        flex: 1;
        display: flex;
    }
    .property-actions > form .btn-sm,
    .property-actions > a.btn-sm {
        width: 100%;
        justify-content: center;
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
        flex: 1;
        justify-content: center;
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
    
    .btn-view {
        background-color: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid #3b82f6;
    }
    
    .btn-view:hover {
        background-color: rgba(59, 130, 246, 0.2);
    }
    
    .btn-delete {
        background-color: rgba(184, 84, 80, 0.1);
        color: var(--accent-red);
        border: 1px solid var(--accent-red);
    }
    
    .btn-delete:hover {
        background-color: rgba(184, 84, 80, 0.2);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
    }
    
    .empty-icon {
        width: 4rem;
        height: 4rem;
        margin: 0 auto 1rem;
        color: #d1d5db;
    }
    
    .empty-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .empty-description {
        margin-bottom: 1.5rem;
        color: #6b7280;
    }
    
    .add-property-section {
        text-align: right;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .properties-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 900px) {
        .properties-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 600px) {
        .properties-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .property-card {
            padding: 1rem;
            height: 300px;
        }
        
        .detail-label {
            min-width: 70px;
            max-width: 70px;
        }
        
        .detail-value {
            max-width: calc(100% - 70px);
        }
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

    /* Pagination container - centered layout */
    .mt-4.flex.justify-center {
        margin-top: 1.5rem !important;
    }
</style>

    <div class="max-w-7xl mx-auto px-4 py-8">
            <!-- Success Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="font-medium">Success:</span> {{ session('success') }}
                </div>
            @endif

            <!-- Subdivision Information -->
            <div class="subdivision-info">
            <div class="page-header">
                <h1 class="page-title">{{ $subdivision->subdivision_name }}</h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.subdivisions.edit', $subdivision) }}" class="btn-secondary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <button onclick="history.back()" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to List
                    </button>
                </div>
            </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Developer Name
                        </div>
                        <div class="info-value">{{ $subdivision->developer_name }}</div>
                    </div>
                   
 
                    <div class="info-item">
                        <div class="info-label">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Location
                        </div>
                        <div class="info-value">{{ $subdivision->location }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Total Properties
                        </div>
                        <div class="info-value">{{ $subdivision->properties->count() }} {{ Str::plural('property', $subdivision->properties->count()) }}</div>
                    </div>
                </div>
            </div>

            <!-- Properties Section -->
            <div class="properties-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Properties in this Subdivision
                    </h2>
                    <!-- Add Property Section -->
                    <div class="add-property-section">
                    <a href="{{ route('admin.properties.create', ['subdivision_id' => $subdivision->id]) }}" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Property
                    </a>
                </div>
                </div>
                
                
                @if($properties->count() > 0)
                    <div class="properties-grid">
                        @foreach($properties as $property)
                            <div class="property-card">
                                <h3 class="property-title" title="{{ $property->house_model_name }}">
                                    {{ Str::limit($property->house_model_name, 30) }}
                                    @if(strlen($property->house_model_name) > 30)
                                        <span class="text-gray-500">...</span>
                                    @endif
                                </h3>
                                
                                <div class="property-details">
                                    <div class="detail-row">
                                        <span class="detail-label">Model:</span>
                                        <span class="detail-value" title="{{ $property->house_model_name }}">
                                            {{ Str::limit($property->house_model_name, 20) }}
                                            @if(strlen($property->house_model_name) > 20)
                                                <span class="text-gray-500">...</span>
                                            @endif
                                        </span>
                                    </div>
                                    @if($property->lot_square_meters)
                                        <div class="detail-row">
                                            <span class="detail-label">Lot Area:</span>
                                            <span class="detail-value">{{ number_format($property->lot_square_meters, 2) }} sqm</span>
                                        </div>
                                    @endif
                                    @if($property->floor_square_meters)
                                        <div class="detail-row">
                                            <span class="detail-label">Floor Area:</span>
                                            <span class="detail-value">{{ number_format($property->floor_square_meters, 2) }} sqm</span>
                                        </div>
                                    @endif
                                    <div class="detail-row">
                                        <span class="detail-label">Status:</span>
                                        <span class="detail-value">
                                            <span class="status-badge {{ $property->status === 'active' ? 'active' : 'inactive' }}">
                                                {{ ucfirst($property->status) }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="property-price">₱{{ number_format($property->price, 2) }}</div>
                                
                                <div class="property-actions">
                                    <a href="{{ route('properties.show', $property) }}" class="btn-sm btn-view" target="_blank">View</a>
                                    <a href="{{ route('admin.properties.edit', $property) }}" class="btn-sm btn-edit">Edit</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-4 flex justify-center">
                        {{ $properties->links('custom-pagination') }}
                    </div>
                @else
                    <div class="empty-state">
                        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <h3 class="empty-title">No Properties Found</h3>
                        <p class="empty-description">This subdivision doesn't have any properties yet.</p>
                    </div>
                @endif
            </div>
        </div>

@endsection