@extends('layouts.admin')

@section('header', 'Events & FAQs Management')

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
    
    .events-container {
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
        max-width: 7xl;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
    }
    
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.25rem;
    }
    
    .section-description {
        color: #6b7280;
        font-size: 0.875rem;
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
    
    .btn-primary.green {
        background-color: #059669;
    }
    
    .btn-primary.green:hover {
        background-color: #047857;
    }
    
    .btn-primary.blue {
        background-color: #2563eb;
    }
    
    .btn-primary.blue:hover {
        background-color: #1d4ed8;
    }

    .btn-sm svg {
    width: 1rem;
    height: 1rem;
}

    /* Events Grid */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    /* Fixed-height wrapper to prevent vertical stretching across the grid */
    .event-card-wrap {
        display: flex;
        height: 460px; /* desktop default - ensures all details visible */
    }
    @media (max-width: 1024px) {
        .event-card-wrap { height: 440px; }
    }
    @media (max-width: 640px) {
        .event-card-wrap { height: 420px; }
    }
    
    .event-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: box-shadow 0.2s;
        display: flex;
        flex-direction: column;
        height: 100%; /* fill wrapper height */
    }
    
    .event-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    
    .event-image {
        /* Fixed height to crop tall images and keep grid consistent */
        height: 200px;
        width: 100%;
        background-color: #f9fafb;
        position: relative;
        flex: 0 0 auto;
        overflow: hidden;
    }
    
    .event-image img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* crop instead of stretching */
        object-position: center;
        display: block;
    }
    
    .event-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
    }
    
    .status-badge {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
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
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    .event-content {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1; /* occupy remaining space under image */
        min-height: 0; /* enable internal flex children to shrink */
    }
    
    .event-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.5rem;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 1; /* keep visible even when description exists */
        -webkit-box-orient: vertical;
        height: 1.5rem; /* fixed one-line height */
    }
    
    .event-description {
        color: #6b7280;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 1; /* single line */
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 1.4rem; /* exactly 1 line */
        white-space: normal;
        flex-shrink: 0;
    }
    
    .event-meta {
        margin-bottom: 1rem;
        flex: 0 0 4.5rem; /* space for Start, End, Order */
        overflow: hidden;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }
    
    .meta-icon {
        width: 0.875rem;
        height: 0.875rem;
        margin-right: 0.5rem;
        color: var(--accent-sage);
    }
    
    .event-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
        flex: 0 0 2.25rem; /* fixed action bar height */
        align-items: stretch;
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
    
    .btn-toggle {
        background-color: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border: 1px solid #d97706;
    }
    
    .btn-toggle:hover {
        background-color: rgba(245, 158, 11, 0.2);
    }
    
    .btn-toggle.activate {
        background-color: rgba(34, 197, 94, 0.1);
        color: #16a34a;
        border: 1px solid #16a34a;
    }
    
    .btn-toggle.activate:hover {
        background-color: rgba(34, 197, 94, 0.2);
    }
    
    .btn-delete {
        background-color: rgba(184, 84, 80, 0.1);
        color: var(--accent-red);
        border: 1px solid var(--accent-red);
    }
    
    .btn-delete:hover {
        background-color: rgba(184, 84, 80, 0.2);
    }

    /* FAQs Table */
    .faqs-table-container {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .faqs-table {
        width: 100%;
    }
    
    .faqs-table thead {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .faqs-table th {
        padding: 1rem;
        text-align: left;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sage);
    }

    .faqs-table th:nth-child(1) {
        width: 60%;
    }
    
    .faqs-table th:nth-child(2) {
        width: 20%;
    }
    
    .faqs-table th:nth-child(3) {
        width: 20%;
    }
    
    .faqs-table td {
        padding: 1rem;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .faqs-table tr:hover {
        background-color: #f9fafb;
    }
    
    .faqs-table tr:last-child td {
        border-bottom: none;
    }
    
    .table-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    /* Empty States */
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

    /* Section Spacing */
    .section-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(62, 95, 68, 0.1), transparent);
        margin: 3rem 0;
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

    @media (max-width: 768px) {
        .content-container {
            padding: 1rem;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .section-title {
            font-size: 1.4rem;
        }

        .btn-primary {
            width: 100%;
            justify-content: center;
        }

        .events-grid {
            grid-template-columns: 1fr;
        }

        .event-card-wrap {
            height: auto;
        }

        .event-actions {
            flex-direction: column;
            align-items: stretch;
            flex: 0 0 auto;
        }

        .event-actions form,
        .event-actions .btn-sm {
            width: 100%;
        }

        .faqs-table-container {
            overflow-x: auto;
        }

        .faqs-table {
            min-width: 700px;
        }

        .table-actions {
            justify-content: flex-start;
        }
    }
</style>

<div class="events-container">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="content-container">

            <!-- Events Section -->
            <div class="section-header">
                <div>
                    <h1 class="section-title">Events</h1>
                    <p class="section-description">Manage promotional events and materials</p>
                </div>
                <a href="{{ route('admin.events.create') }}" class="btn-primary green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add New Event
                </a>
            </div>

            <!-- Events Grid -->
            @if($events->count() > 0)
                <div class="events-grid">
                    @foreach($events as $event)
                    <div class="event-card-wrap">
                    <div class="event-card">
                        <!-- Event Image -->
                        <div class="event-image">
                            @if($event->image_path)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
                            @else
                                <div class="event-image-placeholder">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <div class="status-badge {{ $event->status === 'active' ? 'active' : 'inactive' }}">
                                {{ ucfirst($event->status) }}
                            </div>
                        </div>

                        <!-- Event Content -->
                        <div class="event-content">
                            <h3 class="event-title">{{ $event->title }}</h3>
                            
                            <p class="event-description">{{ $event->description ?: 'No description provided.' }}</p>

                            <!-- Event Meta -->
                            <div class="event-meta">
                                @if($event->start_date)
                                    <div class="meta-item">
                                        <svg class="meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Start: {{ $event->start_date->format('M d, Y') }}
                                    </div>
                                @endif
                                @if($event->end_date)
                                    <div class="meta-item">
                                        <svg class="meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        End: {{ $event->end_date->format('M d, Y') }}
                                    </div>
                                @endif
                                <div class="meta-item">
                                    <svg class="meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                    </svg>
                                    Order: {{ $event->sort_order }}
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="event-actions">
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn-sm btn-edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                
                                <form method="POST" action="{{ route('admin.events.toggleStatus', $event) }}">
                                    @csrf
                                    <button type="submit" class="btn-sm btn-toggle {{ $event->status === 'inactive' ? 'activate' : '' }}">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M{{ $event->status === 'active' ? '10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z' : '14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15a2 2 0 002-2V9a2 2 0 00-2-2h-1.172a1 1 0 01-.707-.293L10.707 4.293A1 1 0 0010 4H7a2 2 0 00-2 2v5a2 2 0 002 2z' }}"/>
                                        </svg>
                                        {{ $event->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    </div>
                    @endforeach
                </div>

                <!-- Events Pagination -->
                @if($events->hasPages())
                    <div class="mt-4 flex justify-center">
                        {{ $events->links('custom-pagination') }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="empty-title">No events found</h3>
                    <p class="empty-description">Get started by creating your first promotional event.</p>
                    <a href="{{ route('admin.events.create') }}" class="btn-primary green">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Create First Event
                    </a>
                </div>
            @endif

            <!-- Section Divider -->
            <div class="section-divider"></div>

            <!-- FAQs Section -->
            <div class="section-header">
                <div>
                    <h1 class="section-title">FAQs</h1>
                    <p class="section-description">Manage frequently asked questions</p>
                </div>
                <a href="{{ route('admin.faqs.create') }}" class="btn-primary blue">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add New FAQ
                </a>
            </div>

            <!-- FAQs Table -->
            @if($faqs->count() > 0)
                <div class="faqs-table-container">
                    <table class="faqs-table">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Sort Order</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($faqs as $faq)
                                <tr>
                                <td style="font-weight: 500; color: #374151; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $faq->question }}">{{ $faq->question }}</td>
                                    <td style="color: #6b7280;">{{ $faq->sort_order }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn-sm btn-edit">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Are you sure you want to delete this FAQ?')" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-sm btn-delete">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($faqs->hasPages())
                    <div class="mt-4 flex justify-center">
                        {{ $faqs->links('custom-pagination') }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="empty-title">No FAQs found</h3>
                    <p class="empty-description">Get started by creating your first FAQ.</p>
                    <a href="{{ route('admin.faqs.create') }}" class="btn-primary blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Create First FAQ
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection