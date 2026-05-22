<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Property') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Load built assets -->
    <link href="{{ asset('build/assets/app-DvTDR7mb.css') }}" rel="stylesheet">
    <script src="{{ asset('build/assets/app-T1DpEqax.js') }}"></script>
    
    <!-- CRS Chatbot script is loaded globally in layout -->
    <style>
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background-color: #f9fafb; 
        }
        
        .property-card { 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
            border: 1px solid #e5e7eb; 
        }
        
        .form-input { 
            border: 1px solid #d1d5db; 
            border-radius: 0; 
            padding: 0.7rem 1rem; 
            background-color: white;
            height: 44px; /* Fixed height for all inputs */
            box-sizing: border-box;
        }
        
        .form-input:focus { 
            border-color: #3b82f6; 
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1); 
            outline: none; 
        }

        /* Search form specific styling */
        .search-form-container .form-input {
            min-width: 180px;
            width: 180px;
        }

        .search-form-container .price-input {
            min-width: 140px;
            width: 140px;
        }

        .search-form-container .search-button {
            height: 44px;
            padding: 0 1.5rem;
            min-width: 100px;
        }

        /* Custom select (scrollable with max 5 visible items) */
        .custom-select { position: relative; width: 180px; }
        .custom-select .cs-control {
            height: 44px; width: 100%; border: 1px solid #d1d5db; border-radius: 0;
            padding: 0.7rem 2rem 0.7rem 1rem; background: #fff; text-align: left; cursor: pointer;
        }
        .custom-select .cs-control .cs-label { display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .custom-select .cs-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .custom-select .cs-arrow { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #6b7280; }
        .custom-select .cs-menu {
            position: absolute; z-index: 50; top: calc(100% + 4px); left: 0; right: 0; background: #fff;
            border: 1px solid #e5e7eb; border-radius: 0; box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            max-height: 200px; overflow-y: auto; display: none;
        }
        .custom-select.open .cs-menu { display: block; }
        .custom-select .cs-option { display: block; width: 100%; text-align: left; padding: 0.6rem 0.75rem; background: #fff; border: none; cursor: pointer; white-space:normal; word-break:break-word; }
        .custom-select .cs-option:hover { background: #f3f4f6; }
        .custom-select .cs-option[aria-selected="true"] { background: #eef2ff; color: #3730a3; }

        /* Remove number input arrows */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
        }
        
        .featured-header {
            margin: 1.5rem 0;
        }
        
        .featured-header h2 {
            font-size: 2.25rem;
            font-weight: 700;
            color: #1f2937;
            text-align: left;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .section-header h2 {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1f2937;
            text-align: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .view-all-btn {
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        
        .promo-section {
            margin: 2rem 0;
            padding: 0;
            background-color: white;
        }
        
        .promo-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        /* Footer styles moved to footer component */
        }

        /* Hide BotMan bubble on homepage; chat opens only via navbar trigger */
        #botmanWidgetButton,
        .botman-widget-button,
        .desktop-closed-message-avatar {
            display: none !important;
        }

        /* Events Gallery Styles - Adjusted sizing */
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Events Section - image-only cards (3-up on desktop) */
        .event-card {
            flex: 0 0 calc(33.333% - 16px); /* show 3 items on large screens */
            max-width: calc(33.333% - 16px);
            background: transparent;
            border: none;
            box-shadow: none;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            display: block;
        }

        .event-image-container {
            width: 100%;
            position: relative;
            display: block;
            aspect-ratio: 16 / 9; /* landscape */
            overflow: hidden;
            border-radius: 8px;
        }

        .event-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Dates overlay on bottom-right of image when not enlarged */
        .event-dates-overlay {
            position: absolute;
            right: 8px;
            bottom: 8px;
            background: rgba(0,0,0,0.7);
            color: #fff;
            font-size: 0.75rem;
            line-height: 1.2;
            padding: 6px 10px;
            border-radius: 6px;
            text-align: right;
            max-width: calc(100% - 16px);
        }

        .event-content {
            padding: 12px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .event-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            line-height: 1.4;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
        }

        .event-description {
            font-size: 0.875rem;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 12px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-dates {
            font-size: 0.75rem;
            color: #9ca3af;
            line-height: 1.3;
            text-align: right; /* align to right edge */
            align-self: flex-end; /* push dates to the right within flex container */
        }

        .event-dates div {
            margin-bottom: 2px;
        }

        .event-dates div:last-child {
            margin-bottom: 0;
        }

        /* Events Gallery with horizontal scroll */
        .events-gallery {
            position: relative;
        }

        .events-gallery .flex {
            display: flex;
            gap: 1.5rem; /* match gap-6 */
            overflow-x: auto;
            scroll-behavior: smooth;
        }

        /* Responsive widths for event items */
        @media (max-width: 1023px) {
            .event-card {
                flex: 0 0 calc(50% - 12px); /* ~2 items on tablets */
                max-width: calc(50% - 12px);
            }
        }
        @media (max-width: 639px) {
            .event-card {
                flex: 0 0 85vw; /* single large card on mobile */
                max-width: 85vw;
            }
        }

        .events-gallery .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .events-gallery .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        /* Event Modal Styles */
        .event-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .event-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .event-modal-content {
            max-width: 90vw;
            max-height: 90vh;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            transform: scale(0.8);
            transition: transform 0.3s ease;
            display: flex;               /* center children and size text to image width */
            flex-direction: column;
            align-items: center;
        }

        .event-modal.active .event-modal-content {
            transform: scale(1);
        }

        .event-modal-image {
            max-width: 100%;
            max-height: 70vh;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        /* Ensure modal text width follows displayed image width to avoid side white space */
        .event-modal-text {
            width: 100%;
            max-width: var(--modal-image-width, 100%);
        }

        /* Developers Section - Fixed card structure */
        .developer-card {
            width: 280px;
            height: 320px;
            flex-shrink: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .developer-logo-container {
            height: 180px;
            background-color: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .developer-logo {
            max-height: 140px;
            max-width: 220px;
            object-fit: contain;
        }

        .developer-info {
            height: 140px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .developer-name {
            font-weight: 600;
            color: #1f2937;
            text-align: center;
            line-height: 1.25;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
            display: flex;
            align-items: center;
        }

        .developer-stats {
            text-align: center;
            margin-top: auto;
        }

        .developer-stats .number {
            font-weight: 700;
            color: #111827;
            font-size: 1.125rem;
        }

        .developer-stats .label {
            color: #6b7280;
            font-size: 0.875rem;
        }

        /* Home developers scroll arrows reuse scroll-button style from events */
        .scroll-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 9999px;
            background: white;
            border: 1px solid rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            z-index: 5;
        }
        .scroll-button.left { left: -18px; }
        .scroll-button.right { right: -18px; }
        .scroll-button.hidden { display: none !important; }

        /* Responsive grid for developers */
        #homeDevelopersList {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            scroll-behavior: smooth;
        }

        /* Mobile tweaks for hero search + promos */
        @media (max-width: 640px) {
            .search-form-container form {
                flex-direction: column;
                align-items: stretch;
            }

            .search-form-container .form-input,
            .search-form-container .price-input,
            .search-form-container .search-button,
            .custom-select {
                width: 100%;
                min-width: 0;
            }

            .promo-image {
                height: auto;
                max-height: 400px;
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 min-h-screen bg-gray-50">

    @include('partials.navbar')

    {{-- Hero Section --}}
    <section class="relative w-full flex items-center justify-center"
             style="background-image: url('{{ asset('images/homebg.jpg') }}'); background-size: cover; background-position: bottom; background-repeat: no-repeat; height: 500px;">
    
        <div class="hero-overlay"></div>

        <div class="relative z-10 w-full px-4 py-0">
            
            {{-- Centered Search Form --}}
            <div class="flex justify-center mt-10">
                {{-- New Search Form matching properties.index --}}
                <div class="search-form-container">
                    <form action="{{ route('properties.search') }}" method="GET" class="flex flex-wrap items-center justify-center gap-0 max-w-4xl">
                        {{-- Subdivision --}}
                        <div>
                            <div class="custom-select" id="cs-subdivision-hero">
                                <input type="hidden" name="subdivision_id" id="subdivision_id" value="{{ request('subdivision_id') }}">
                                <button type="button" class="cs-control rounded-none border-r-0" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="cs-label">
                                        @php
                                            $selSub = isset($subdivisions) ? $subdivisions->firstWhere('id', (int) request('subdivision_id')) : null;
                                        @endphp
                                        {{ $selSub ? $selSub->subdivision_name : 'All Subdivisions' }}
                                    </span>
                                    <span class="cs-arrow">▾</span>
                                </button>
                                <div class="cs-menu" role="listbox">
                                    <button type="button" class="cs-option" role="option" data-value="" aria-selected="{{ request('subdivision_id') ? 'false' : 'true' }}">All Subdivisions</button>
                                    @if(isset($subdivisions))
                                        @foreach($subdivisions as $subdivision)
                                            <button type="button" class="cs-option" role="option" data-value="{{ $subdivision->id }}" data-location="{{ $subdivision->location }}" aria-selected="{{ (string)request('subdivision_id') === (string)$subdivision->id ? 'true' : 'false' }}">{{ $subdivision->subdivision_name }}</button>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Location --}}
                        <div>
                            <div class="custom-select" id="cs-location-hero">
                                <input type="hidden" name="location" id="location" value="{{ request('location') }}">
                                <button type="button" class="cs-control rounded-none border-r-0" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="cs-label">{{ request('location') ?: 'All Locations' }}</span>
                                    <span class="cs-arrow">▾</span>
                                </button>
                                <div class="cs-menu" role="listbox">
                                    <button type="button" class="cs-option" role="option" data-value="" aria-selected="{{ request('location') ? 'false' : 'true' }}">All Locations</button>
                                    @if(isset($locations))
                                        @foreach($locations as $loc)
                                            <button type="button" class="cs-option" role="option" data-value="{{ $loc }}" aria-selected="{{ (string)request('location') === (string)$loc ? 'true' : 'false' }}">{{ $loc }}</button>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Min Price --}}
                        <div>
                            <input type="number" id="min_price" name="min_price" class="form-input price-input text-base rounded-none border-r-0" placeholder="Min Price" value="{{ request('min_price') }}" step="0.01" max="99999999.99" oninput="limitPriceInput(this)">
                        </div>

                        {{-- Max Price --}}
                        <div>
                            <input type="number" id="max_price" name="max_price" class="form-input price-input text-base rounded-none border-r-0" placeholder="Max Price" value="{{ request('max_price') }}" step="0.01" max="99999999.99" oninput="limitPriceInput(this)">
                        </div>

                        {{-- Search Button --}}
                        <div>
                            <button type="submit" class="search-button bg-indigo-600 border border-transparent rounded-none font-semibold text-white uppercase tracking-widest focus:outline-none focus:ring focus:ring-indigo-300 text-base transition hover:bg-indigo-700">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Properties Section --}}
    <section class="py-6 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- New Properties Header --}}
            <div class="featured-header">
                <h2 class="text-3xl font-bold text-gray-800">New Properties</h2>
            </div>

            @if ($featuredProperties->isEmpty())
                <p class="text-center text-gray-600 font-medium">No featured properties available at the moment. Check back soon!</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($featuredProperties as $property)
                        <div class="property-card bg-gray-50 overflow-hidden transition-transform duration-200">
                            @if ($property->images->count() > 0)
                                <img class="w-full h-48 object-cover" src="{{ \App\Helpers\ImageHelper::getImageUrl($property->images->first()->path) }}" alt="{{ $property->house_model_name }} in {{ $property->subdivision_name }}">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500 text-lg font-medium">No Image Available</div>
                            @endif
                            <div class="p-4">
                                <h3 class="text-xl font-semibold text-gray-800 mb-1 truncate">{{ $property->house_model_name }} in {{ $property->subdivision_name }}</h3>
                                <p class="text-sm text-gray-600 mb-2 font-medium">{{ $property->subdivision->location ?? 'Location not specified' }}</p>
                                <p class="text-lg font-bold text-indigo-600 mb-3">₱{{ number_format($property->price, 2) }}</p>
                                <p class="text-sm text-gray-700 line-clamp-2">{{ $property->description ? Str::limit($property->description, 100) : 'No description provided.' }}</p>
                                <div class="mt-4 flex justify-end">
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
                
                @if(!isset($recommendedProperties) || $recommendedProperties->isEmpty())
                    {{-- Centered View All Properties Button with adjusted spacing --}}
                    <div class="view-all-btn flex justify-center">
                        <a href="{{ route('properties.index') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            View All Properties
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- Recommended Properties Section (additive analytics overlay) --}}
    @if(isset($recommendedProperties) && $recommendedProperties->isNotEmpty())
    <section class="py-6 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="featured-header">
                <h2 class="text-3xl font-bold text-gray-800">Recommended for You</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($recommendedProperties as $property)
                    <div class="property-card bg-gray-50 overflow-hidden transition-transform duration-200">
                        @if($property->images->count() > 0)
                            <img class="w-full h-48 object-cover" src="{{ \App\Helpers\ImageHelper::getImageUrl($property->images->first()->path) }}" alt="{{ $property->house_model_name }} in {{ $property->subdivision_name }}">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500 text-lg font-medium">No Image Available</div>
                        @endif
                        <div class="p-4">
                            <div class="text-xs font-semibold mb-2">{{ $property->recommendation_badge ?? '⭐ Popular' }}</div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-1 truncate">{{ $property->house_model_name }} in {{ $property->subdivision_name }}</h3>
                            <p class="text-sm text-gray-600 mb-2 font-medium">{{ $property->subdivision->location ?? 'Location not specified' }}</p>
                            <p class="text-lg font-bold text-indigo-600 mb-3">₱{{ number_format($property->price, 2) }}</p>
                            <p class="text-sm text-gray-700 line-clamp-2">{{ $property->description ? Str::limit($property->description, 100) : 'No description provided.' }}</p>
                            <div class="mt-4 flex justify-end">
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
            <div class="view-all-btn flex justify-center">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    View All Properties
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- Events Section - Updated with fixed card sizing --}}
    @if($events->isNotEmpty())
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="section-header text-2xl font-bold text-gray-800 mb-4">Current Events & Promotions</h2>
                <p class="text-lg text-gray-600 font-medium">Don't miss out on our latest offers and special events</p>
            </div>

            <!-- Events Gallery with horizontal scroll -->
            <div class="events-gallery">
                <div class="relative">
                    <button id="eventScrollLeft" class="scroll-button left hidden" aria-label="Scroll left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    
                    <div id="homeEventsList" class="flex gap-6 overflow-x-auto scrollbar-hide py-2" style="scroll-behavior:smooth;">
                        @foreach($events as $event)
                        <div class="event-card cursor-pointer" 
                             onclick="openEventModal({{ $event->id }}, '{{ addslashes($event->title) }}', '{{ addslashes($event->description ?? '') }}', '{{ $event->image_url }}')">
                            {{-- Image Container with Dates Overlay --}}
                            <div class="event-image-container">
                                <img src="{{ $event->image_url }}" 
                                     alt="{{ $event->title }}" 
                                     class="event-image">
                                <div class="event-dates-overlay">
                                    @if($event->start_date)
                                        <div>{{ $event->start_date->format('M d, Y') }}</div>
                                    @endif
                                    @if($event->end_date)
                                        <div>Until {{ $event->end_date->format('M d, Y') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <button id="eventScrollRight" class="scroll-button right hidden" aria-label="Scroll right">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Developers Section - Updated with fixed card structure --}}
@if(isset($developers) && $developers->isNotEmpty())
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="section-header text-2xl font-bold text-gray-800 mb-2">Developers</h2>
            <p class="text-lg text-gray-600 font-medium">Explore our partner developers</p>
        </div>

        <div class="relative">
            <button id="devScrollLeft" class="scroll-button left hidden" aria-label="Scroll left">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            
            <div id="homeDevelopersList" class="flex gap-6 overflow-x-auto scrollbar-hide py-2" style="scroll-behavior:smooth;">
                @foreach($developers as $dev)
                    <div class="developer-card">
                        {{-- Logo Container with Fixed Height --}}
                        <div class="developer-logo-container">
                            @if($dev->logo_path)
                                <img src="{{ \App\Helpers\ImageHelper::getImageUrl($dev->logo_path) }}" alt="{{ $dev->name }} logo" 
                                     class="developer-logo">
                            @else
                                <div class="text-gray-400 text-sm font-medium">No Logo Available</div>
                            @endif
                        </div>
                        
                        {{-- Info Container with Fixed Height --}}
                        <div class="developer-info">
                            <div class="developer-name" title="{{ $dev->name }}">
                                {{ $dev->name }}
                            </div>
                            <div class="developer-stats">
                                <span class="number">{{ $dev->properties_count }}</span>
                                <span class="label">Properties</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <button id="devScrollRight" class="scroll-button right hidden" aria-label="Scroll right">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle developer section scrolling and arrow visibility
        const devsContainer = document.getElementById('homeDevelopersList');
        const devScrollLeftBtn = document.getElementById('devScrollLeft');
        const devScrollRightBtn = document.getElementById('devScrollRight');
        
        if (devsContainer) {
            // Check if scrolling is needed
            const checkDevScroll = () => {
                const hasHorizontalScroll = devsContainer.scrollWidth > devsContainer.clientWidth;
                
                if (hasHorizontalScroll) {
                    devScrollLeftBtn.classList.remove('hidden');
                    devScrollRightBtn.classList.remove('hidden');
                    
                    // Check initial scroll position
                    updateDevArrowVisibility();
                } else {
                    devScrollLeftBtn.classList.add('hidden');
                    devScrollRightBtn.classList.add('hidden');
                }
            };
            
            // Update arrow visibility based on scroll position
            const updateDevArrowVisibility = () => {
                const scrollLeft = devsContainer.scrollLeft;
                const maxScroll = devsContainer.scrollWidth - devsContainer.clientWidth;
                
                devScrollLeftBtn.style.display = scrollLeft > 10 ? 'flex' : 'none';
                devScrollRightBtn.style.display = scrollLeft < maxScroll - 10 ? 'flex' : 'none';
            };
            
            // Set up scroll event listener
            devsContainer.addEventListener('scroll', updateDevArrowVisibility);
            
            // Set up button click handlers
            devScrollLeftBtn.addEventListener('click', () => {
                devsContainer.scrollBy({ left: -350, behavior: 'smooth' });
            });
            
            devScrollRightBtn.addEventListener('click', () => {
                devsContainer.scrollBy({ left: 350, behavior: 'smooth' });
            });
            
            // Initial check
            setTimeout(checkDevScroll, 100); // Small delay to ensure DOM is fully rendered
            
            // Also check on window resize
            window.addEventListener('resize', checkDevScroll);
        }

        // Handle events section scrolling and arrow visibility
        const eventsContainer = document.getElementById('homeEventsList');
        const eventScrollLeftBtn = document.getElementById('eventScrollLeft');
        const eventScrollRightBtn = document.getElementById('eventScrollRight');
        
        if (eventsContainer) {
            // Check if scrolling is needed
            const checkEventScroll = () => {
                const hasHorizontalScroll = eventsContainer.scrollWidth > eventsContainer.clientWidth;
                
                if (hasHorizontalScroll) {
                    eventScrollLeftBtn.classList.remove('hidden');
                    eventScrollRightBtn.classList.remove('hidden');
                    
                    // Check initial scroll position
                    updateEventArrowVisibility();
                } else {
                    eventScrollLeftBtn.classList.add('hidden');
                    eventScrollRightBtn.classList.add('hidden');
                }
            };
            
            // Update arrow visibility based on scroll position
            const updateEventArrowVisibility = () => {
                const scrollLeft = eventsContainer.scrollLeft;
                const maxScroll = eventsContainer.scrollWidth - eventsContainer.clientWidth;
                
                eventScrollLeftBtn.style.display = scrollLeft > 10 ? 'flex' : 'none';
                eventScrollRightBtn.style.display = scrollLeft < maxScroll - 10 ? 'flex' : 'none';
            };
            
            // Set up scroll event listener
            eventsContainer.addEventListener('scroll', updateEventArrowVisibility);
            
            // Set up button click handlers
            eventScrollLeftBtn.addEventListener('click', () => {
                eventsContainer.scrollBy({ left: -450, behavior: 'smooth' });
            });
            
            eventScrollRightBtn.addEventListener('click', () => {
                eventsContainer.scrollBy({ left: 450, behavior: 'smooth' });
            });
            
            // Initial check
            setTimeout(checkEventScroll, 100); // Small delay to ensure DOM is fully rendered
            
            // Also check on window resize
            window.addEventListener('resize', checkEventScroll);
        }
    });
</script>
@endif

    {{-- Partners - Updated with smaller image --}}
   <section class="promo-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <img src="{{ asset('images/partners.png') }}" alt="partners" class="promo-image" style="height: 700px; object-fit: contain;">
    </div>
</section>

    {{-- Footer Section --}}
    @include('partials.footer')

    <!-- Event Modal -->
    <div id="eventModal" class="event-modal" onclick="closeEventModal()">
        <div class="event-modal-content" onclick="event.stopPropagation()">
            <div class="relative">
                <button onclick="closeEventModal()" class="absolute top-4 right-4 z-10 bg-black bg-opacity-50 text-white rounded-full w-8 h-8 flex items-center justify-center transition-all">
                    <i class="fas fa-times"></i>
                </button>
                <img id="modalEventImage" src="" alt="" class="event-modal-image">
                <div class="p-6 event-modal-text">
                    <h3 id="modalEventTitle" class="text-2xl font-bold text-gray-800 mb-2"></h3>
                    <p id="modalEventDescription" class="text-gray-600"></p>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    // Function to limit price input to 10 digits and 2 decimals
    function limitPriceInput(input) {
        let value = input.value;
        
        // Remove any non-numeric characters except decimal point
        value = value.replace(/[^0-9.]/g, '');
        
        // Ensure only one decimal point
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        
        // Limit to 2 decimal places
        if (parts[1] && parts[1].length > 2) {
            value = parts[0] + '.' + parts[1].substring(0, 2);
        }
        
        // Limit to 10 digits total (including decimal places)
        const digitsOnly = value.replace('.', '');
        if (digitsOnly.length > 10) {
            value = value.substring(0, value.length - (digitsOnly.length - 10));
        }
        
        // Ensure value doesn't exceed max
        if (parseFloat(value) > 99999999.99) {
            value = '99999999.99';
        }
        
        input.value = value;
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Clear negotiation session when navigating to welcome page
        fetch('/clear-redirect-session', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        // --- Custom select behavior (scrollable menus) ---
        function initCustomSelect(rootId) {
            const root = document.getElementById(rootId);
            if (!root) return null;
            const control = root.querySelector('.cs-control');
            const label = root.querySelector('.cs-label');
            const menu = root.querySelector('.cs-menu');
            const hidden = root.querySelector('input[type="hidden"]');
            if (!control || !menu || !hidden) return null;

            function closeAll() {
                document.querySelectorAll('.custom-select.open').forEach(el => {
                    el.classList.remove('open');
                    const btn = el.querySelector('.cs-control');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                });
            }

            control.addEventListener('click', function() {
                const isOpen = root.classList.contains('open');
                closeAll();
                if (!isOpen) {
                    root.classList.add('open');
                    control.setAttribute('aria-expanded', 'true');
                }
            });

            menu.addEventListener('click', function(e) {
                const opt = e.target.closest('.cs-option');
                if (!opt) return;
                const value = opt.getAttribute('data-value') || '';
                const text = opt.textContent.trim();
                hidden.value = value;
                label.textContent = text || (rootId.includes('location') ? 'All Locations' : 'All Subdivisions');
                menu.querySelectorAll('.cs-option').forEach(o => o.setAttribute('aria-selected', 'false'));
                opt.setAttribute('aria-selected', 'true');
                // Notify listeners about selection change
                const changeEvent = new CustomEvent('cs-change', { detail: { value, text, location: opt.getAttribute('data-location') || null } });
                root.dispatchEvent(changeEvent);
                closeAll();
            });

            document.addEventListener('click', function(e) {
                if (!root.contains(e.target)) {
                    root.classList.remove('open');
                    control.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAll();
            });

            return { root, control, menu, hidden };
        }

        const csSubdivisionHero = initCustomSelect('cs-subdivision-hero');
        const csLocationHero = initCustomSelect('cs-location-hero');

        // When a subdivision is selected, auto-fill the corresponding location
        if (csSubdivisionHero && csLocationHero) {
            csSubdivisionHero.root.addEventListener('cs-change', function(e) {
                const { value, location } = e.detail || {};
                if (value && location) {
                    csLocationHero.hidden.value = location;
                    const locLabel = csLocationHero.root.querySelector('.cs-label');
                    if (locLabel) locLabel.textContent = location;
                    csLocationHero.menu.querySelectorAll('.cs-option').forEach(o => {
                        const isMatch = (o.getAttribute('data-value') || '') === location;
                        o.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                    });
                }
            });

            // When a location is selected, filter the subdivisions menu to that location
            csLocationHero.root.addEventListener('cs-change', function(e) {
                const { value } = e.detail || {};
                const selectedLocation = value || '';
                const subMenu = csSubdivisionHero.menu;
                if (!subMenu) return;
                const options = Array.from(subMenu.querySelectorAll('.cs-option'));
                const allOption = options.find(o => (o.getAttribute('data-value') || '') === '');
                options.forEach(o => {
                    if (o === allOption) return;
                    const oLoc = o.getAttribute('data-location') || '';
                    const shouldShow = selectedLocation === '' || oLoc === selectedLocation;
                    o.style.display = shouldShow ? 'block' : 'none';
                });
                const currentSubId = csSubdivisionHero.hidden.value || '';
                if (currentSubId) {
                    const currentOption = subMenu.querySelector(`.cs-option[data-value="${currentSubId}"]`);
                    const currentLoc = currentOption ? (currentOption.getAttribute('data-location') || '') : '';
                    if (selectedLocation !== '' && currentLoc !== selectedLocation) {
                        csSubdivisionHero.hidden.value = '';
                        const subLabel = csSubdivisionHero.root.querySelector('.cs-label');
                        if (subLabel) subLabel.textContent = 'All Subdivisions';
                        subMenu.querySelectorAll('.cs-option').forEach(o => o.setAttribute('aria-selected', 'false'));
                        if (allOption) allOption.setAttribute('aria-selected', 'true');
                    }
                }
            });
        }

        // --- Botman Widget config ---
        window.botmanWidget = {
            title: 'CRS Assistant',
            aboutText: 'Property Bot',
            introMessage: "say 'hi'",
            mainColor: '#084F15',
            headerTextColor: '#ffffff',
        };
    });

    // Event Modal Functions
    function openEventModal(id, title, description, imageUrl) {
        const modal = document.getElementById('eventModal');
        const modalImage = document.getElementById('modalEventImage');
        const modalTitle = document.getElementById('modalEventTitle');
        const modalDescription = document.getElementById('modalEventDescription');
        const modalTextWrapper = modalTitle.closest('.event-modal-text');

        modalImage.src = imageUrl;
        modalImage.alt = title;
        modalTitle.textContent = title;
        modalDescription.textContent = description || 'No description';

        // Size text wrapper to the actual rendered image width once loaded
        const applyTextWidth = () => {
            const displayedWidth = modalImage.clientWidth;
            if (displayedWidth) {
                const content = document.querySelector('.event-modal-content');
                if (content) {
                    content.style.setProperty('--modal-image-width', displayedWidth + 'px');
                }
            }
        };

        if (modalImage.complete) {
            applyTextWidth();
        } else {
            modalImage.onload = applyTextWidth;
        }

        // Update on window resize to keep text aligned with image width
        const resizeHandler = () => applyTextWidth();
        window.addEventListener('resize', resizeHandler);
        // store handler on element for proper cleanup
        modal._resizeHandler = resizeHandler;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeEventModal() {
        const modal = document.getElementById('eventModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
        // Remove resize handler if added
        if (modal._resizeHandler) {
            window.removeEventListener('resize', modal._resizeHandler);
            delete modal._resizeHandler;
        }
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeEventModal();
        }
    });
    </script>
</html>
