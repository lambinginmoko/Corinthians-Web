@extends('layouts.admin')

@section('header', 'Manage Inquiries')

@section('content')

<style>
    :root {
        --cream: #FAF9EE;
        --sage: #3E5F44;
        --dark-sage: #2A4030;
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
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
    }

    .page-title {
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.25rem;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 1rem;
        font-weight: 500;
    }

    .stats-header {
        margin-bottom: 1.5rem;
    }

    .stats-bar {
        background: white;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.75rem;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 3rem;
        box-shadow: 0 2px 8px rgba(62, 95, 68, 0.08);
    }

    .stats-items {
        display: flex;
        justify-content: center;
        gap: 3rem;
        flex: 1;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        display: block;
    }

    .stat-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-top: 0.25rem;
    }

/* Horizontal alignment for search and calendar */
.search-container {
    display: inline-block;
    width: 400px;
    vertical-align: top;
    position: relative;
}

.calendar-section {
    display: inline-block;
    margin-left: 2rem;
    vertical-align: top;
    margin-top: 0;
}

/* Container to hold both search and calendar inline */
.search-calendar-inline {
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    gap: 1rem;
}

/* Search bar with internal buttons */
.search-bar-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: white;
    border: 2px solid rgba(62, 95, 68, 0.2);
    border-radius: 0.5rem;
    overflow: hidden;
    transition: border-color 0.3s ease;
}

.search-bar-wrapper:focus-within {
    border-color: var(--sage);
    box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
}

.search-input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: none;
    outline: none;
    font-size: 0.875rem;
    background: transparent;
}

.search-input::placeholder {
    color: #9ca3af;
}

.search-buttons {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    padding-right: 0.5rem;
}

.search-btn, .clear-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
    transition: all 0.2s ease;
    background: transparent;
}

.search-btn {
    color: var(--sage);
}

.search-btn:hover {
    background: rgba(62, 95, 68, 0.1);
    color: var(--dark-sage);
}

.clear-btn {
    color: #9ca3af;
    opacity: 0.7;
}

.clear-btn:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
    opacity: 1;
}

.clear-btn.hidden {
    display: none;
}

/* Update calendar button to include text */
.btn-calendar-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--sage), var(--dark-sage));
    color: white;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    font-weight: 600;
    text-decoration: none;
    border: 2px solid var(--dark-sage);
    cursor: pointer;
    transition: all 0.3s ease;
    height: 48px;
    box-shadow: 0 4px 12px rgba(62, 95, 68, 0.25);
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
    gap: 0.5rem;
    font-size: 0.875rem;
    white-space: nowrap;
}

/* Hide the separate calendar header */
.calendar-header {
    display: none;
}

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid rgba(62, 95, 68, 0.2);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: white;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }

    .search-input::placeholder {
        color: #9ca3af;
    }

    .calendar-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .calendar-header {
        font-size: 1rem;
        font-weight: 600;
        color: var(--sage);
        margin: 0;
    }

    /* Calendar Button - Updated for new position */
    .btn-calendar-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--sage), var(--dark-sage));
        color: white;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        text-decoration: none;
        border: 2px solid var(--dark-sage);
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 48px;
        height: 48px;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.25);
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .inquiries-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.2rem;
    margin-bottom: 2rem;
    width: 100%;
    overflow: hidden;
}

.inquiry-card {
    background: var(--warm-cream);
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1.5rem;
    transition: all 0.2s;
    height: 280px;
    width: 100%;
    max-width: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
    box-sizing: border-box;
}

.inquiry-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.inquiry-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--sage);
    margin-bottom: 1rem;
    line-height: 1.4;
    height: 2.5rem;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    flex-shrink: 0;
}

.inquiry-details {
    margin-bottom: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.detail-row {
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
    color: #6b7280;
    gap: 0.5rem;
    min-height: 1.5rem;
    flex-shrink: 0;
    width: 100%;
    overflow: hidden;
}

.detail-label {
    font-weight: 500;
    color: #374151;
    flex-shrink: 0;
    min-width: 120px;
    max-width: 120px;
}

.detail-value {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
    max-width: calc(100% - 120px - 0.5rem);
}

.inquiry-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: auto;
    flex-shrink: 0;
}

.inquiry-actions > a {
    flex: 1;
    display: flex;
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

.btn-view {
    background-color: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border: 1px solid #3b82f6;
}

.btn-view:hover {
    background-color: rgba(59, 130, 246, 0.2);
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .inquiries-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 900px) {
    .inquiries-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .search-calendar-section {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .search-container {
        max-width: none;
    }
    
    .calendar-section {
        justify-content: center;
    }
}

@media (max-width: 600px) {
    .inquiries-grid {
        grid-template-columns: 1fr;
    }
    
    .search-calendar-section {
        padding: 1rem;
    }
    
    .calendar-section {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
    
    .calendar-header {
        font-size: 0.875rem;
    }
}

@media (max-width: 480px) {
    .inquiry-card {
        padding: 1rem;
    }
    
    .inquiry-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .btn-view {
        text-align: center;
    }
    
    .detail-label {
        min-width: 100px;
        max-width: 100px;
    }
    
    .detail-value {
        max-width: calc(100% - 100px - 0.5rem);
    }
}

    .btn-calendar-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-calendar-icon:hover {
        background: linear-gradient(135deg, var(--dark-sage), var(--sage));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(62, 95, 68, 0.35);
        border-color: var(--sage);
    }

    .btn-calendar-icon:hover::before {
        left: 100%;
    }

    .btn-calendar-icon svg {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }

    .table-container {
        background: white;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(62, 95, 68, 0.08);
    }

    .table-header {
        background: var(--sage);
        color: white;
    }

    .table-header th {
        padding: 1rem 1.25rem;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-align: left;
    }

    .table-row {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s ease;
    }

    .table-row:hover {
        background: rgba(62, 95, 68, 0.05);
    }

    .table-row td {
        padding: 1rem 1.25rem;
        font-size: 0.875rem;
        vertical-align: middle;
        color: #1f2937;
    }

    .customer-name {
        font-weight: 600;
        color: var(--sage);
        font-size: 1rem;
    }

    .customer-email,
    .customer-phone {
        color: #6b7280;
        font-size: 0.875rem;
    }

    .property-link {
        color: var(--accent-sage);
        font-weight: 600;
        text-decoration: underline;
        font-size: 0.875rem;
        display: inline-block;
    }

    .property-link div {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 400;
    }

    .message-preview {
        color: #6b7280;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: default;
        max-width: 20ch; /* shorter preview without changing table size */
    }

    .date-received {
        color: #6b7280;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .date-received div {
        font-size: 0.625rem;
        color: #9ca3af;
    }

    .btn-view {
    background: var(--sage);
    color: white;
    padding: 0.625rem 1.25rem;
    border-radius: 0.5rem;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s ease;
    letter-spacing: 0.05em;
}

.btn-view:hover {
    background: var(--dark-sage);
}

    .priority-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.625rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .priority-high {
        background: #fbeaea;
        color: var(--dark-red);
        border: 1px solid #f2bcbc;
    }

    .priority-normal {
        background: #edf5f0;
        color: var(--sage);
        border: 1px solid #cbdacb;
    }

    .no-inquiries {
    text-align: center;
    padding: 4rem 2rem;
    color: #6b7280;
    grid-column: 1 / -1;
}

.no-inquiries-icon {
    width: 5rem;
    height: 5rem;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.no-inquiries h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    color: var(--sage);
}

.no-inquiries p {
    font-size: 1rem;
    line-height: 1.5;
}

/* Search results feedback */
.search-results-info {
    background: rgba(62, 95, 68, 0.05);
    border: 1px solid rgba(62, 95, 68, 0.2);
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex: 1;
    max-width: 400px;
    font-size: 0.8rem;
    min-width: 0; /* Allow flex item to shrink */
}

.search-results-info.has-results {
    background: rgba(16, 185, 129, 0.05);
    border-color: rgba(16, 185, 129, 0.2);
}

.search-results-info.no-results {
    background: rgba(239, 68, 68, 0.05);
    border-color: rgba(239, 68, 68, 0.2);
}

.search-results-icon {
    width: 1.25rem;
    height: 1.25rem;
    flex-shrink: 0;
}

.search-results-text {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--sage);
    flex: 1;
    min-width: 0; /* Allow text to shrink */
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.search-results-text.no-results {
    color: #dc2626;
}

.search-results-text.has-results {
    color: #059669;
}

    /* Pagination container - centered layout */
    .mt-4.flex.justify-center {
        margin-top: 1.5rem !important;
    }

    .inquiry-status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
    }

    .status-new .status-dot {
        background: var(--accent-red);
    }

    .status-read .status-dot {
        background: var(--sage);
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-pending {
        background: #fbd38d;
        color: #9c4221;
    }

    .status-confirmed {
        background: #9ae6b4;
        color: #2f855a;
    }

    .status-declined {
        background: #feb2b2;
        color: #c53030;
    }
</style>

<div class="stats-header">
    <div class="stats-bar" role="region" aria-label="Inquiry statistics">
        <div class="stats-items">
            <div class="stat-item">
                <span class="stat-number">{{ $inquiries->total() }}</span>
                <div class="stat-label">Total Inquiries</div>
            </div>
            <div class="stat-item">
                <span class="stat-number" style="background: linear-gradient(135deg, var(--accent-red), var(--dark-red)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    {{ $inquiries->where('created_at', '>=', now()->subDays(7))->count() }}
                </span>
                <div class="stat-label">This Week</div>
            </div>
            <div class="stat-item">
                <span class="stat-number" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    {{ $inquiries->where('created_at', '>=', now()->subDays(1))->count() }}
                </span>
                <div class="stat-label">Today</div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Calendar Section -->
<div class="search-calendar-inline">
    <div class="search-container">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="search-form">
            <div class="search-bar-wrapper">
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="Search by inquirer name..." 
                    value="{{ request('search') }}"
                    aria-label="Search inquiries by name"
                    id="searchInput"
                >
                <div class="search-buttons">
                    <button type="button" class="clear-btn {{ request('search') ? '' : 'hidden' }}" id="clearBtn" title="Clear search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <button type="submit" class="search-btn" title="Search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Search Results Feedback (inline) -->
    @if($hasSearch)
        @if($inquiries->count() > 0)
            <div class="search-results-info has-results">
                <svg class="search-results-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="search-results-text has-results">
                    Found {{ $inquiries->total() }} {{ $inquiries->total() === 1 ? 'inquiry' : 'inquiries' }} matching "{{ $searchTerm }}"
                </span>
            </div>
        @else
            <div class="search-results-info no-results">
                <svg class="search-results-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
                <span class="search-results-text no-results">
                    No results for "{{ $searchTerm }}"
                </span>
            </div>
        @endif
    @endif
    
    <div class="calendar-section">
        <a href="{{ route('admin.inquiries.calendar') }}" class="btn-calendar-icon" title="View Calendar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z" />
            </svg>
            <span>View Calendar</span>
        </a>
    </div>
</div>

<div class="inquiries-grid">
    @forelse ($inquiries as $inquiry)
        <div class="inquiry-card">
            <h3 class="inquiry-title">{{ $inquiry->name }}</h3>
            
            <div class="inquiry-details">
                <div class="detail-row">
                    <span class="detail-label">Property Interest:</span>
                    <span class="detail-value">{{ $inquiry->property->house_model_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Subdivision:</span>
                    <span class="detail-value">{{ $inquiry->property->subdivision_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date Received:</span>
                    <span class="detail-value">{{ $inquiry->created_at->format('M d, Y') }}</span>
                </div>
            </div>
            
            <div class="inquiry-actions">
                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn-sm btn-view" aria-label="View details for inquiry from {{ $inquiry->name }}">View Details</a>
            </div>
        </div>
    @empty
        @if($hasSearch)
            {{-- This empty state is handled by the search results feedback above --}}
        @else
            <div class="no-inquiries" role="alert" aria-live="polite">
                <div class="no-inquiries-icon" aria-hidden="true">
                    <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 2 0 00-2-2H6a2 2 0 00-2-2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <h3>No Inquiries Found</h3>
                <p>Customer inquiries will appear here when received.</p>
            </div>
        @endif
    @endforelse
</div>

@if($inquiries->hasPages())
    <div class="mt-4 flex justify-center">
        {{ $inquiries->links('custom-pagination') }}
    </div>
@endif

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.querySelector('.search-form');
    const clearBtn = document.getElementById('clearBtn');
    
    if (searchInput && searchForm && clearBtn) {
        // Toggle clear button visibility
        function toggleClearButton() {
            const value = searchInput.value.trim();
            if (value.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }
        }
        
        // Show/hide clear button on input
        searchInput.addEventListener('input', toggleClearButton);
        
        // Clear button functionality
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            toggleClearButton();
            // Submit form to clear search results
            searchForm.submit();
        });
        
        // Handle Enter key press for immediate search
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchForm.submit();
            }
        });
        
        // Handle form submission
        searchForm.addEventListener('submit', function(e) {
            const value = searchInput.value.trim();
            if (value.length === 0) {
                // Remove search parameter from URL
                const url = new URL(window.location);
                url.searchParams.delete('search');
                window.location.href = url.toString();
                e.preventDefault();
            }
        });
        
        // Initialize clear button state
        toggleClearButton();
    }
});
</script>