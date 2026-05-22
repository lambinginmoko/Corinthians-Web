@extends('layouts.admin')

@section('header')
Admin Dashboard
@endsection

@section('header_actions')
@include('admin.partials.invite-button')
@endsection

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
    
    .dashboard-container {
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
        min-height: 100vh;
        padding: 1rem 0;
    }
    
    .stat-card {
        background: #fff;
        border: 1px solid rgba(62, 95, 68, 0.1);
        position: relative;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .stat-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
    }
    
    .total-properties .stat-icon {
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
    }
    
    .active-properties .stat-icon {
        background: linear-gradient(135deg, #10b981, #059669);
    }
    
    .inactive-properties .stat-icon {
        background: linear-gradient(135deg, var(--accent-red), var(--dark-red));
    }
    
    .stat-number {
        font-size: 1.875rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.25rem;
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stat-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .inquiries-section, .analytics-section {
        background: #fff;
        border: 1px solid rgba(62, 95, 68, 0.1);
        box-shadow: 0 4px 10px rgba(62, 95, 68, 0.08);
        margin-bottom: 1.5rem;
        border-radius: 0.5rem;
        padding: 1.5rem;
    }
    
    .section-header {
        color: var(--sage);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
    }
    
    .table-container {
        border-radius: 0;
        overflow: hidden;
        border: 1px solid rgba(62, 95, 68, 0.1);
    }
    
    .table-header {
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        color: white;
    }
    
    .table-header th {
        padding: 0.75rem 1rem;
        font-weight: 500;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .table-row {
        background: white;
        border-bottom: 1px solid rgba(62, 95, 68, 0.05);
    }
    
    .table-row td {
        padding: 0.75rem 1rem;
        font-size: 0.8125rem;
    }
    
    .btn-view {
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        color: white;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        font-weight: 500;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        border: none;
        cursor: pointer;
    }
    
    .property-link {
        color: var(--sage);
        font-weight: 500;
        text-decoration: none;
    }
    
    .property-link:hover {
        text-decoration: underline;
    }
    
    .no-data {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
    }
    
    .no-data-icon {
        width: 3rem;
        height: 3rem;
        margin: 0 auto 0.75rem;
        background: linear-gradient(135deg, #e5e7eb, #d1d5db);
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .dashboard-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .dashboard-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.5rem;
    }
    
    .dashboard-subtitle {
        font-size: 1rem;
        color: #6b7280;
        font-weight: 400;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
    }
    
    /* Analytics specific styles */
    .chart-container {
        position: relative;
        height: 300px;
        margin-bottom: 1.5rem;
    }
    
    .analytics-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .highlights-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    
    .highlight-card {
        background: #fff;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.5rem;
        padding: 1rem;
        text-align: center;
    }
    
    .highlight-title {
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .highlight-value {
        font-size: 1.25rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    
    .highlight-property {
        font-size: 0.75rem;
        color: var(--sage);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .conversion-rate {
        font-size: 0.75rem;
        color: #059669;
        font-weight: 500;
    }
    
    /* Property Performance Analytics Styles */
    .property-performance-table {
        font-size: 0.875rem;
    }
    
    .property-performance-table .table-row:hover {
        background-color: rgba(62, 95, 68, 0.02);
    }
    
    .conversion-badge {
        font-weight: 600;
    }
    
    .conversion-badge.high {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .conversion-badge.medium {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .conversion-badge.low {
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    /* Inquiry Trends Styles */
    .top-properties {
        background: #fff;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .top-property-item {
        transition: all 0.2s ease;
    }
    
    .top-property-item:hover {
        background-color: rgba(62, 95, 68, 0.05);
        transform: translateY(-1px);
    }
    
    .rank-badge {
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        color: white;
        font-weight: 700;
    }
    
    /* Calendar Styles */
    .calendar-container {
        background: #fff;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.5rem;
        padding: 1rem;
    }
    
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        background: rgba(62, 95, 68, 0.1);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .calendar-header {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        color: white;
    }
    
    .calendar-day-header {
        padding: 0.75rem 0.5rem;
        text-align: center;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .calendar-body {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        background: rgba(62, 95, 68, 0.1);
    }
    
    .calendar-day {
        background: #fff;
        min-height: 80px;
        padding: 0.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        transition: all 0.2s ease;
        position: relative;
    }
    
    .calendar-day:hover {
        background: rgba(62, 95, 68, 0.05);
    }
    
    .calendar-day-other {
        background: #f9fafb;
        color: #9ca3af;
    }
    
    .calendar-day-today {
        background: rgba(62, 95, 68, 0.1);
        border: 2px solid var(--sage);
    }
    
    .calendar-day-past {
        background: #f3f4f6;
        color: #6b7280;
    }
    
    .calendar-day-number {
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }
    
    .calendar-day-inquiries {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: auto;
    }
    
    .inquiry-count {
        background: linear-gradient(135deg, var(--sage), var(--accent-sage));
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.125rem 0.375rem;
        border-radius: 0.375rem;
        margin-bottom: 0.125rem;
    }
    
    .inquiry-label {
        font-size: 0.625rem;
        color: #6b7280;
        text-align: center;
    }

    /* Improved Table Styles */
    .performance-table {
    border-collapse: separate;
    border-spacing: 0;
    background: white;
    border-radius: 0; /* Changed from 0.5rem */
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.performance-table thead {
    background: linear-gradient(135deg, var(--sage), var(--accent-sage));
}

.performance-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    color: white;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    white-space: nowrap;
}

.performance-table th:last-child {
    border-right: none;
}

.performance-table tbody tr {
    border-bottom: 1px solid #e5e7eb;
    transition: background-color 0.15s ease;
}

.performance-table tbody tr:hover {
    background-color: rgba(62, 95, 68, 0.02);
}

.performance-table tbody tr:last-child {
    border-bottom: none;
}

.performance-table td {
    padding: 1rem;
    text-align: left;
    vertical-align: middle;
    border-right: 1px solid #f3f4f6;
    font-size: 0.875rem;
}

.performance-table td:last-child {
    border-right: none;
}

/* Numeric columns styling */
.performance-table .numeric-col {
    text-align: right;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
}

.performance-table th.numeric-col {
    text-align: right;
}

/* Rank styling */
.rank-cell {
    width: 60px;
    text-align: center !important;
}

.rank-badge-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--sage), var(--accent-sage));
    color: white;
    font-weight: 700;
    font-size: 0.75rem;
}

/* Property/Name column */
.name-col {
    min-width: 200px;
}

.property-name {
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.25rem;
}

.property-location {
    font-size: 0.75rem;
    color: #6b7280;
}

/* Developer column */
.developer-col {
    min-width: 150px;
    color: #374151;
}

/* Clean card container */
.table-card {
    background: white;
    border-radius: 0; /* Changed from 0.5rem */
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.table-card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
}

.table-card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--sage);
    margin: 0;
}
    
    @media (max-width: 1024px) {
        .analytics-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .highlights-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            max-width: 300px;
        }
    }
</style>

<div class="dashboard-container">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Statistics Cards - Centered with 3 cards -->
        <div class="stats-grid">
            <div class="stat-card total-properties text-center">
                <div class="stat-icon mx-auto">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="stat-number">{{ $totalProperties }}</div>
                <div class="stat-label">Total Properties</div>
            </div>

            <div class="stat-card active-properties text-center">
                <div class="stat-icon mx-auto">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-number" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ $activeProperties }}</div>
                <div class="stat-label">Active Properties</div>
            </div>

            <div class="stat-card inactive-properties text-center">
                <div class="stat-icon mx-auto">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div class="stat-number" style="background: linear-gradient(135deg, var(--accent-red), var(--dark-red)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ $inactiveProperties }}</div>
                <div class="stat-label">Inactive Properties</div>
            </div>

        </div>

        <!-- Performance Metrics Tabs -->
        <div class="analytics-section" id="performance-metrics">
            <h3 class="section-header">Performance Metrics</h3>

            <style>
                .tabs-list { display: grid; grid-template-columns: repeat(3, 1fr); background: #f3f4f6; border-radius: 0.5rem; padding: 0.25rem; margin-bottom: 1rem; }
                .tab-btn { justify-content: center; white-space: nowrap; border-radius: 0.375rem; padding: 0.375rem 0.75rem; font-size: 0.875rem; font-weight: 600; color: #6b7280; background: transparent; border: none; cursor: pointer; }
                .tab-btn[aria-selected="true"] { background: #fff; color: #111827; box-shadow: 0 1px 2px rgba(0,0,0,0.06); }
                .subtabs { display: grid; grid-template-columns: repeat(3, 1fr); background: #f9fafb; border-radius: 0.5rem; padding: 0.25rem; margin: 0.5rem 0 1rem; }
                .subtab-btn { justify-content: center; white-space: nowrap; border-radius: 0.375rem; padding: 0.375rem 0.75rem; font-size: 0.8125rem; font-weight: 600; color: #6b7280; background: transparent; border: none; cursor: pointer; }
                .subtab-btn[aria-selected="true"] { background: #fff; color: #111827; box-shadow: 0 1px 2px rgba(0,0,0,0.06); }
                .rank-badge-sm { display:flex; align-items:center; justify-content:center; width: 2rem; height: 2rem; border-radius: 9999px; background: #3e5f44; color:#fff; font-weight:700; font-size:0.75rem; }
                .performance-highlights { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
                .performance-highlight-card { background: #fff; border: 1px solid rgba(62, 95, 68, 0.1); border-radius: 0.5rem; padding: 1rem; }
                .performance-highlight-title { font-size: 0.875rem; font-weight: 600; color: #6b7280; margin-bottom: 0.5rem; }
                .performance-highlight-value { font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: 0.25rem; }
                .performance-highlight-property { font-size: 0.75rem; color: #6b7280; }
                .conversion-rate { font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem; }
                .table-container { position: relative; }
                .table-wrapper { overflow-x: auto; }
                
                /* Pagination Styles */
                .pagination-container {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-top: 1.5rem;
                    padding: 0 1rem;
                }
                
                .pagination-summary {
                    font-size: 0.875rem;
                    color: #6b7280;
                }
                
                .pagination-summary .font-medium {
                    font-weight: 500;
                    color: #374151;
                }
                
                .pagination-nav {
                    display: flex;
                    align-items: center;
                    gap: 0.25rem;
                }
                
                .pagination-btn {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    padding: 0.5rem;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #6b7280;
                    background: #fff;
                    border: 1px solid #d1d5db;
                    cursor: pointer;
                    transition: all 0.15s ease;
                    min-width: 2.5rem;
                    height: 2.5rem;
                }
                
                .pagination-btn:hover:not(:disabled) {
                    color: #374151;
                    background: #f9fafb;
                }
                
                .pagination-btn:disabled {
                    opacity: 0.5;
                    cursor: not-allowed;
                }
                
                .pagination-btn.active {
                    color: #fff;
                    background: var(--sage);
                    border-color: var(--sage);
                }
                
                .pagination-btn.first {
                    border-top-left-radius: 0.375rem;
                    border-bottom-left-radius: 0.375rem;
                }
                
                .pagination-btn.last {
                    border-top-right-radius: 0.375rem;
                    border-bottom-right-radius: 0.375rem;
                }
                
                .pagination-btn.prev,
                .pagination-btn.next {
                    border-radius: 0.375rem;
                }
                
            </style>

            <!-- Performance Highlights -->
            <div class="performance-highlights">
                <div class="performance-highlight-card">
                    <div class="performance-highlight-title">Top Performing Location</div>
                    <div class="performance-highlight-value">{{ $performanceHighlights['top_location']['name'] }}</div>
                    <div class="performance-highlight-property">{{ $performanceHighlights['top_location']['description'] }}</div>
                </div>
                
                <div class="performance-highlight-card">
                    <div class="performance-highlight-title">Inquiry Conversion Rate</div>
                    <div class="performance-highlight-value">{{ $performanceHighlights['conversion_rate']['rate'] }}%</div>
                    <div class="performance-highlight-property">{{ $performanceHighlights['conversion_rate']['description'] }}</div>
                    <div class="conversion-rate">{{ $conversionTrendInsight }}</div>
                </div>
                
                <div class="performance-highlight-card">
                    <div class="performance-highlight-title">Inquiry Trend</div>
                    <div class="performance-highlight-value">{{ $performanceHighlights['inquiry_trend']['description'] }}</div>
                    <div class="performance-highlight-property">Monthly inquiry movement</div>
                    <div class="conversion-rate">{{ $inquiryTrendInsight }}</div>
                </div>
            </div>

            <div class="performance-highlights" style="grid-template-columns: repeat(2, 1fr);">
                <div class="performance-highlight-card">
                    <div class="performance-highlight-title">Highest Conversion Rate Property</div>
                    <div class="performance-highlight-value">
                        {{ $highestConversionProperty['property_name'] ?? 'No data' }}
                    </div>
                    <div class="performance-highlight-property">
                        {{ isset($highestConversionProperty['conversion_rate']) ? number_format($highestConversionProperty['conversion_rate'], 2) . '%' : 'N/A' }}
                    </div>
                </div>
                <div class="performance-highlight-card">
                    <div class="performance-highlight-title">Most Viewed but Low Inquiry</div>
                    <div class="performance-highlight-value">
                        {{ $underperformingHighlight['property_name'] ?? 'No underperforming property' }}
                    </div>
                    <div class="performance-highlight-property">
                        @if(isset($underperformingHighlight['views']))
                            {{ number_format($underperformingHighlight['views']) }} views / {{ number_format($underperformingHighlight['inquiries']) }} inquiries
                        @else
                            N/A
                        @endif
                    </div>
                </div>
            </div>

            <div class="tabs-list" role="tablist" aria-orientation="horizontal">
                <button type="button" class="tab-btn" role="tab" aria-selected="true" data-tab="props">Properties</button>
                <button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="subs">Subdivisions</button>
                <button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="devs">Developers</button>
            </div>

            <!-- Properties Tab Content -->
            <div id="tab-props" role="tabpanel">
                <div class="subtabs" role="tablist" aria-orientation="horizontal">
                    <button type="button" class="subtab-btn" role="tab" aria-selected="true" data-subtab="views">Most Viewed</button>
                    <button type="button" class="subtab-btn" role="tab" aria-selected="false" data-subtab="inqs">Most Inquired</button>
                    <button type="button" class="subtab-btn" role="tab" aria-selected="false" data-subtab="conv">Top by Conversion</button>
                </div>

                <!-- Most Viewed Properties -->
                <div id="props-views">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h4 class="table-card-title">Most Viewed Properties</h4>
                        </div>
                        <div class="table-container">
                        <div class="overflow-x-auto">
                            <table class="performance-table w-full">
                                <thead>
                                    <tr>
                                        <th class="rank-cell">Rank</th>
                                        <th class="name-col">Property</th>
                                        <th class="developer-col">Developer</th>
                                        <th>Subdivision</th>
                                        <th class="numeric-col">Price</th>
                                        <th class="numeric-col">Views</th>
                                    </tr>
                                </thead>
                                <tbody id="props-views-tbody">
                                        @php $rank = 1; $topViewed = $propertyAnalytics->sortByDesc('views_count'); @endphp
                                    @foreach ($topViewed as $prop)
                                        <tr>
                                            <td class="rank-cell">
                                                <div class="rank-badge-sm">{{ $rank++ }}</div>
                                            </td>
                                            <td class="name-col">
                                                <div class="property-name">{{ $prop->house_model_name ?? $prop->title }}</div>
                                                <div class="property-location">{{ $prop->address ?? ($prop->subdivision->location ?? '') }}</div>
                                            </td>
                                            <td class="developer-col">{{ $prop->subdivision->developer->name ?? $prop->subdivision->developer_name ?? '—' }}</td>
                                            <td>{{ $prop->subdivision->subdivision_name ?? $prop->subdivision_name ?? '—' }}</td>
                                            <td class="numeric-col">₱{{ number_format($prop->price ?? $prop->total_contract_price ?? 0, 0) }}</td>
                                            <td class="numeric-col">{{ number_format($prop->views_count) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                            
                            <!-- Pagination for Properties Views -->
                            <div class="pagination-container" id="props-views-pagination" style="display: none;">
                                <div class="pagination-summary">
                                    <span>Showing <span class="font-medium" id="props-views-start">1</span> to <span class="font-medium" id="props-views-end">5</span> of <span class="font-medium" id="props-views-total">0</span> results</span>
                                </div>
                                <nav class="pagination-nav" role="navigation" aria-label="Pagination Navigation">
                                    <button class="pagination-btn first" id="props-views-first" disabled>&laquo;</button>
                                    <button class="pagination-btn prev" id="props-views-prev" disabled>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <div id="props-views-pages" class="flex gap-1"></div>
                                    <button class="pagination-btn next" id="props-views-next">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <button class="pagination-btn last" id="props-views-last">&raquo;</button>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Most Inquired Properties -->
                <div id="props-inqs" style="display:none;">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h4 class="table-card-title">Most Inquired Properties</h4>
                        </div>
                        <div class="table-container">
                        <div class="overflow-x-auto">
                            <table class="performance-table w-full">
                                <thead>
                                    <tr>
                                        <th class="rank-cell">Rank</th>
                                        <th class="name-col">Property</th>
                                        <th class="developer-col">Developer</th>
                                        <th>Subdivision</th>
                                        <th class="numeric-col">Price</th>
                                        <th class="numeric-col">Inquiries</th>
                                    </tr>
                                </thead>
                                <tbody id="props-inqs-tbody">
                                        @php $rank2 = 1; $topInq = $propertyAnalytics->sortByDesc('inquiries_count'); @endphp
                                    @foreach ($topInq as $prop)
                                        <tr>
                                            <td class="rank-cell">
                                                <div class="rank-badge-sm">{{ $rank2++ }}</div>
                                            </td>
                                            <td class="name-col">
                                                <div class="property-name">{{ $prop->house_model_name ?? $prop->title }}</div>
                                                <div class="property-location">{{ $prop->address ?? ($prop->subdivision->location ?? '') }}</div>
                                            </td>
                                            <td class="developer-col">{{ $prop->subdivision->developer->name ?? $prop->subdivision->developer_name ?? '—' }}</td>
                                            <td>{{ $prop->subdivision->subdivision_name ?? $prop->subdivision_name ?? '—' }}</td>
                                            <td class="numeric-col">₱{{ number_format($prop->price ?? $prop->total_contract_price ?? 0, 0) }}</td>
                                            <td class="numeric-col">{{ number_format($prop->inquiries_count) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                            
                            <!-- Pagination for Properties Inquiries -->
                            <div class="pagination-container" id="props-inqs-pagination" style="display: none;">
                                <div class="pagination-summary">
                                    <span>Showing <span class="font-medium" id="props-inqs-start">1</span> to <span class="font-medium" id="props-inqs-end">5</span> of <span class="font-medium" id="props-inqs-total">0</span> results</span>
                                </div>
                                <nav class="pagination-nav" role="navigation" aria-label="Pagination Navigation">
                                    <button class="pagination-btn first" id="props-inqs-first" disabled>&laquo;</button>
                                    <button class="pagination-btn prev" id="props-inqs-prev" disabled>
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <div id="props-inqs-pages" class="flex gap-1"></div>
                                    <button class="pagination-btn next" id="props-inqs-next">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <button class="pagination-btn last" id="props-inqs-last">&raquo;</button>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="props-conv" style="display:none;">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h4 class="table-card-title">Top Properties by Conversion Rate</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="performance-table w-full">
                                <thead>
                                    <tr>
                                        <th>Property Name</th>
                                        <th class="numeric-col">Views</th>
                                        <th class="numeric-col">Inquiries</th>
                                        <th class="numeric-col">Conversion Rate (%)</th>
                                        <th>Performance Status</th>
                                    </tr>
                                </thead>
                                <tbody id="props-conv-tbody">
                                    @forelse($propertyAnalyticsTable as $row)
                                        <tr>
                                            <td>{{ $row['property_name'] }}</td>
                                            <td class="numeric-col">{{ number_format($row['views']) }}</td>
                                            <td class="numeric-col">{{ number_format($row['inquiries']) }}</td>
                                            <td class="numeric-col">{{ number_format($row['conversion_rate'], 2) }}</td>
                                            <td>
                                                @if($row['performance_status'] === 'top')
                                                    🔥 Top Performing
                                                @elseif($row['performance_status'] === 'underperforming')
                                                    ⚠️ Underperforming
                                                @else
                                                    ➖ Average
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-6 text-gray-500">No analytics data available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-container" id="props-conv-pagination" style="display: none;">
                            <div class="pagination-summary">
                                <span>Showing <span class="font-medium" id="props-conv-start">1</span> to <span class="font-medium" id="props-conv-end">5</span> of <span class="font-medium" id="props-conv-total">0</span> results</span>
                            </div>
                            <nav class="pagination-nav" role="navigation">
                                <button class="pagination-btn first" id="props-conv-first" disabled>&laquo;</button>
                                <button class="pagination-btn prev" id="props-conv-prev" disabled>‹</button>
                                <div id="props-conv-pages" class="flex gap-1"></div>
                                <button class="pagination-btn next" id="props-conv-next">›</button>
                                <button class="pagination-btn last" id="props-conv-last">&raquo;</button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subdivisions Tab Content -->
            <div id="tab-subs" role="tabpanel" style="display:none;">
                <div class="table-card">
                    <div class="table-card-header">
                        <h4 class="table-card-title">Subdivision Performance Rankings</h4>
                    </div>
                    <div class="table-container">
                    <div class="overflow-x-auto">
                        <table class="performance-table w-full">
                            <thead>
                                <tr>
                                    <th class="rank-cell">Rank</th>
                                    <th class="name-col">Subdivision</th>
                                    <th class="developer-col">Developer</th>
                                    <th class="numeric-col">Properties</th>
                                    <th class="numeric-col">Views</th>
                                    <th class="numeric-col">Inquiries</th>
                                </tr>
                            </thead>
                            <tbody id="subs-tbody">
                                @php $sRank = 1; @endphp
                                    @foreach ($subdivisionAnalytics as $sub)
                                    <tr>
                                        <td class="rank-cell">
                                            <div class="rank-badge-sm">{{ $sRank++ }}</div>
                                        </td>
                                        <td class="name-col">
                                            <div class="property-name">{{ $sub->subdivision_name }}</div>
                                            <div class="property-location">{{ $sub->location }}</div>
                                        </td>
                                        <td class="developer-col">{{ $sub->developer->name ?? $sub->developer_name ?? '—' }}</td>
                                        <td class="numeric-col">{{ $sub->properties_count }}</td>
                                        <td class="numeric-col">{{ number_format($sub->total_views) }}</td>
                                        <td class="numeric-col">{{ number_format($sub->total_inquiries) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                        
                        <!-- Pagination for Subdivisions -->
                        <div class="pagination-container" id="subs-pagination" style="display: none;">
                            <div class="pagination-summary">
                                <span>Showing <span class="font-medium" id="subs-start">1</span> to <span class="font-medium" id="subs-end">5</span> of <span class="font-medium" id="subs-total">0</span> results</span>
                            </div>
                            <nav class="pagination-nav" role="navigation" aria-label="Pagination Navigation">
                                <button class="pagination-btn first" id="subs-first" disabled>&laquo;</button>
                                <button class="pagination-btn prev" id="subs-prev" disabled>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <div id="subs-pages" class="flex gap-1"></div>
                                <button class="pagination-btn next" id="subs-next">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button class="pagination-btn last" id="subs-last">&raquo;</button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Developers Tab Content -->
            <div id="tab-devs" role="tabpanel" style="display:none;">
                <div class="table-card">
                    <div class="table-card-header">
                        <h4 class="table-card-title">Developer Performance Rankings</h4>
                    </div>
                    <div class="table-container">
                    <div class="overflow-x-auto">
                        <table class="performance-table w-full">
                            <thead>
                                <tr>
                                    <th class="rank-cell">Rank</th>
                                    <th class="name-col">Developer</th>
                                    <th class="numeric-col">Properties</th>
                                    <th class="numeric-col">Avg Conversion Rate (%)</th>
                                    <th>Performance Status</th>
                                </tr>
                            </thead>
                            <tbody id="devs-tbody">
                                @php $dRank = 1; @endphp
                                    @foreach ($developerPerformanceAnalytics as $dev)
                                    <tr>
                                        <td class="rank-cell">
                                            <div class="rank-badge-sm">{{ $dRank++ }}</div>
                                        </td>
                                        <td class="name-col">
                                            <div class="property-name">{{ $dev['developer_name'] }}</div>
                                        </td>
                                        <td class="numeric-col">{{ number_format($dev['total_properties']) }}</td>
                                        <td class="numeric-col">{{ number_format($dev['avg_conversion_rate'], 2) }}</td>
                                        <td>
                                            @if($dev['performance_status'] === 'top')
                                                🔥 Top Performing
                                            @elseif($dev['performance_status'] === 'underperforming')
                                                ⚠️ Underperforming
                                            @else
                                                ➖ Average
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                        
                        <!-- Pagination for Developers -->
                        <div class="pagination-container" id="devs-pagination" style="display: none;">
                            <div class="pagination-summary">
                                <span>Showing <span class="font-medium" id="devs-start">1</span> to <span class="font-medium" id="devs-end">5</span> of <span class="font-medium" id="devs-total">0</span> results</span>
                            </div>
                            <nav class="pagination-nav" role="navigation" aria-label="Pagination Navigation">
                                <button class="pagination-btn first" id="devs-first" disabled>&laquo;</button>
                                <button class="pagination-btn prev" id="devs-prev" disabled>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <div id="devs-pages" class="flex gap-1"></div>
                                <button class="pagination-btn next" id="devs-next">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <button class="pagination-btn last" id="devs-last">&raquo;</button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
                </div>
            </div>

            <script>
                (function(){
                    // Tab switching
                    const tabs = document.querySelectorAll('#performance-metrics .tab-btn');
                    const panes = {
                        props: document.getElementById('tab-props'),
                        subs: document.getElementById('tab-subs'),
                        devs: document.getElementById('tab-devs'),
                    };
                    function activateTab(name){
                        Object.keys(panes).forEach(k => { panes[k].style.display = (k===name) ? '' : 'none'; });
                        tabs.forEach(b => b.setAttribute('aria-selected', b.dataset.tab===name ? 'true':'false'));
                    }
                    tabs.forEach(b => b.addEventListener('click', ()=> activateTab(b.dataset.tab)));
                    activateTab('props');

                    // Sub-tab switching for Properties
                    const subTabs = document.querySelectorAll('#performance-metrics .subtab-btn');
                    const viewsPanel = document.getElementById('props-views');
                    const inqsPanel = document.getElementById('props-inqs');
                    const convPanel = document.getElementById('props-conv');
                    
                    subTabs.forEach(btn=>{
                        btn.addEventListener('click', ()=>{
                            subTabs.forEach(s=> s.setAttribute('aria-selected', s===btn ? 'true':'false'));
                            viewsPanel.style.display = btn.dataset.subtab === 'views' ? '' : 'none';
                            inqsPanel.style.display  = btn.dataset.subtab === 'inqs'  ? '' : 'none';
                            convPanel.style.display  = btn.dataset.subtab === 'conv'  ? '' : 'none';
                        });
                    });

                    // Pagination functionality for tables
                    function setupPagination(tableId, tbodyId, paginationId) {
                        const tbody = document.getElementById(tbodyId);
                        const pagination = document.getElementById(paginationId);
                        
                        if (!tbody || !pagination) return;
                        
                        const rows = tbody.querySelectorAll('tr');
                        const itemsPerPage = 5;
                        let currentPage = 1;
                        const totalPages = Math.ceil(rows.length / itemsPerPage);
                        
                        // Get pagination elements
                        const firstBtn = document.getElementById(paginationId.replace('-pagination', '-first'));
                        const prevBtn = document.getElementById(paginationId.replace('-pagination', '-prev'));
                        const nextBtn = document.getElementById(paginationId.replace('-pagination', '-next'));
                        const lastBtn = document.getElementById(paginationId.replace('-pagination', '-last'));
                        const pagesContainer = document.getElementById(paginationId.replace('-pagination', '-pages'));
                        const startSpan = document.getElementById(paginationId.replace('-pagination', '-start'));
                        const endSpan = document.getElementById(paginationId.replace('-pagination', '-end'));
                        const totalSpan = document.getElementById(paginationId.replace('-pagination', '-total'));
                        
                        function updateDisplay() {
                            // Show/hide pagination based on total items
                            if (rows.length <= itemsPerPage) {
                                pagination.style.display = 'none';
                                return;
                            }
                            
                            pagination.style.display = 'flex';
                            
                            // Calculate display range
                            const startIndex = (currentPage - 1) * itemsPerPage;
                            const endIndex = Math.min(startIndex + itemsPerPage, rows.length);
                            
                            // Show/hide rows
                            rows.forEach((row, index) => {
                                if (index >= startIndex && index < endIndex) {
                                    row.style.display = '';
                                } else {
                                    row.style.display = 'none';
                                }
                            });
                            
                            // Update summary
                            startSpan.textContent = startIndex + 1;
                            endSpan.textContent = endIndex;
                            totalSpan.textContent = rows.length;
                            
                            // Update button states
                            firstBtn.disabled = currentPage === 1;
                            prevBtn.disabled = currentPage === 1;
                            nextBtn.disabled = currentPage === totalPages;
                            lastBtn.disabled = currentPage === totalPages;
                            
                            // Generate page numbers
                            pagesContainer.innerHTML = '';
                            const startPage = Math.max(1, currentPage - 2);
                            const endPage = Math.min(totalPages, startPage + 4);
                            
                            for (let page = startPage; page <= endPage; page++) {
                                const pageBtn = document.createElement('button');
                                pageBtn.className = `pagination-btn ${page === currentPage ? 'active' : ''}`;
                                pageBtn.textContent = page;
                                pageBtn.addEventListener('click', () => {
                                    currentPage = page;
                                    updateDisplay();
                                });
                                pagesContainer.appendChild(pageBtn);
                            }
                        }
                        
                        // Event listeners
                        firstBtn.addEventListener('click', () => {
                            if (currentPage > 1) {
                                currentPage = 1;
                                updateDisplay();
                            }
                        });
                        
                        prevBtn.addEventListener('click', () => {
                            if (currentPage > 1) {
                                currentPage--;
                                updateDisplay();
                            }
                        });
                        
                        nextBtn.addEventListener('click', () => {
                            if (currentPage < totalPages) {
                                currentPage++;
                        updateDisplay();
                    }
                        });
                        
                        lastBtn.addEventListener('click', () => {
                            if (currentPage < totalPages) {
                                currentPage = totalPages;
                                updateDisplay();
                            }
                        });
                        
                        updateDisplay();
                    }
                    
                    // Setup pagination for each table
                    setupPagination('props-views', 'props-views-tbody', 'props-views-pagination');
                    setupPagination('props-inqs', 'props-inqs-tbody', 'props-inqs-pagination');
                    setupPagination('props-conv', 'props-conv-tbody', 'props-conv-pagination');
                    setupPagination('subs', 'subs-tbody', 'subs-pagination');
                    setupPagination('devs', 'devs-tbody', 'devs-pagination');
                })();
            </script>
        </div>

    </div>
</div>
@endsection