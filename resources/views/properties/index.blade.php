@extends('layouts.app')

@section('content')
<style>
    body { 
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
        background-color: #f9fafb; 
    }
    .property-card { 
        border-radius: 8px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
        border: 1px solid #e5e7eb; 
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    /* Target the specific container that's sticking to the search bar */
    .bg-white.overflow-hidden.shadow-sm.sm\:rounded-lg {
        margin-top: 3rem !important;
    }
    
    /* Remove the inner container's constraints */
    .p-6.bg-white.border-b.border-gray-200 {
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }
    
    /* Make the min-h-screen container fit content when no properties */
    .min-h-screen.bg-gray-50 {
        margin-top: 0;
        min-height: auto !important; /* Remove full screen height */
        height: auto !important; /* Fit content */
    }
    
    /* Adjust main container spacing */
    .list-top-spacing {
        margin-top: 2rem !important;
    }
    
    /* Container padding */
    /* Heading spacing */
    .text-2xl.font-semibold.mb-4.text-gray-800 {
        margin-top: 1.5rem !important;
        margin-bottom: 2rem !important;
    }
    
    /* Property card padding */
    .property-card .p-4 {
        padding: 1.5rem !important;
    }

    /* Make the inner content fill and push actions to bottom */
    .property-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }

    .property-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
        flex: 0 0 2.25rem; /* fixed action bar height similar to admin events */
        align-items: stretch;
    }
    
    /* Style for no properties message container */
    .text-center.py-10 {
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
    
    /* Make the no properties message container more compact */
    .bg-white.rounded-lg.shadow-sm.p-8.max-w-md.mx-auto {
        margin-top: 1rem !important;
        margin-bottom: 1rem !important;
    }

    .mt-4.flex.justify-center {
        margin-top: 1.5rem !important;
    }

    /* Two-line clamp for long house model + subdivision names */
    .property-title {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        max-height: 2.8rem; /* 2 lines x 1.4 */
        word-break: break-word;
    }

    /* Mobile layout tweaks */
    @media (max-width: 640px) {
        .container.mx-auto.px-4 {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        .property-card .p-4 {
            padding: 1.25rem !important;
        }

        .property-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .property-actions a {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="min-h-screen bg-gray-50">
    <main class="container mx-auto px-4 pt-12 pb-12 list-top-spacing">
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Available Properties</h2>

        @if($properties->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($properties as $property)
                <div class="bg-white shadow-md rounded-lg overflow-hidden property-card" data-property-id="{{ $property->id }}">
                    @if ($property->images->isNotEmpty())
                        <img class="w-full h-48 object-cover" src="{{ \App\Helpers\ImageHelper::getImageUrl($property->images->first()->path) }}" alt="Property image">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">No Image</div>
                    @endif

                    <div class="p-4 property-content">
                        <h3 class="text-lg font-semibold text-gray-800 property-title">{{ $property->house_model_name ?? 'House' }} in {{ $property->subdivision_name }}</h3>
                        <p class="text-gray-600 text-sm mb-1 font-medium">{{ $property->developer_name }}</p>
                        <p class="text-gray-600 text-sm mb-1">{{ $property->location }}</p>
                        <p class="text-gray-600 text-sm mb-2 font-semibold">Price: ₱{{ number_format($property->price, 2) }}</p>
                        
                        <div class="property-actions">
                            <a href="{{ route('properties.show', $property) }}" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                View Details
                                <svg class="ml-2 -mr-0.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Properties Found</h3>
                <p class="text-gray-500">No properties match your filters. Try adjusting your search.</p>
        @endif

        <div class="mt-4 flex justify-center">
        {{ $properties->links('custom-pagination') }}
        </div>
    </main>
</div>

<script>
    // Clear negotiation session when navigating to properties index
    document.addEventListener('DOMContentLoaded', function() {
        // Clear any negotiation session data when on properties index
        fetch('/clear-redirect-session', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
    });
</script>
@endsection