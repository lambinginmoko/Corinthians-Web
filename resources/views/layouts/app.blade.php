<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="auth-user" content="{{ auth()->id() }}">

    <title>{{ config('app.name', 'Laravel Property') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Load built assets -->
    <link href="{{ asset('build/assets/app-DvTDR7mb.css') }}" rel="stylesheet">
    <script src="{{ asset('build/assets/app-T1DpEqax.js') }}"></script>

    <style>
        /* Custom input styling for search form consistency */
        .search-bar-input {
            height: 44px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 0.7rem 1rem;
            background-color: white;
            box-sizing: border-box;
        }

        .search-bar-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
            outline: none;
        }

        /* Price inputs specific sizing */
        .price-input-sized {
            width: 140px;
            min-width: 140px;
        }

        /* Location and subdivision inputs */
        .location-input-sized {
            width: 240px;
            min-width: 240px;
        }

        /* Search button styling */
        .search-button-sized {
            height: 44px;
            padding: 0 1.5rem;
            min-width: 100px;
            border-radius: 6px;
        }

        /* Custom select (scrollable with max 5 visible items) */
        .custom-select { position: relative; width: 240px; }
        .custom-select .cs-control {
            height: 44px; width: 100%; border: 1px solid #d1d5db; border-radius: 6px;
            padding: 0.7rem 2rem 0.7rem 1rem; background: #fff; text-align: left; cursor: pointer;
        }
        .custom-select .cs-control .cs-label { display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .custom-select .cs-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .custom-select .cs-arrow { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #6b7280; }
        .custom-select .cs-menu {
            position: absolute; z-index: 50; top: calc(100% + 4px); left: 0; right: 0; background: #fff;
            border: 1px solid #e5e7eb; border-radius: 6px; box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            max-height: 200px; /* 5 items x ~40px */ overflow-y: auto; display: none;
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
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('partials.navbar')

        {{-- Search bar container with proper spacing --}}
<div class="w-full bg-white shadow-md py-6 mt-0 mb-14">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <form action="{{ route('properties.search') }}" method="GET" class="flex flex-wrap items-center justify-center gap-4 gap-y-3 py-1">

                        {{-- Subdivision Section --}}
                        <div class="my-3">
                            <div class="custom-select" id="cs-subdivision">
                                <input type="hidden" name="subdivision_id" id="subdivision_id" value="{{ request('subdivision_id') }}">
                                <button type="button" class="cs-control" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="cs-label">
                                        @php
                                            $selectedSubdivision = isset($subdivisions) ? $subdivisions->firstWhere('id', (int) request('subdivision_id')) : null;
                                        @endphp
                                        {{ $selectedSubdivision ? $selectedSubdivision->subdivision_name : 'All Subdivisions' }}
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

                        {{-- Location Section --}}
                        <div class="my-3">
                            <div class="custom-select" id="cs-location">
                                <input type="hidden" name="location" id="location" value="{{ request('location') }}">
                                <button type="button" class="cs-control" aria-haspopup="listbox" aria-expanded="false">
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

                        {{-- Min Price Section --}}
                        <div class="my-3">
                            <input type="number" id="min_price" name="min_price" class="search-bar-input price-input-sized" placeholder="Min Price" aria-label="Min Price" value="{{ request('min_price') }}" step="0.01" max="99999999.99" oninput="limitPriceInput(this)">
                        </div>

                        {{-- Max Price Section --}}
                        <div class="my-3">
                            <input type="number" id="max_price" name="max_price" class="search-bar-input price-input-sized" placeholder="Max Price" aria-label="Max Price" value="{{ request('max_price') }}" step="0.01" max="99999999.99" oninput="limitPriceInput(this)">
                        </div>

                        {{-- Search Button Section --}}
                        <div class="flex items-end">
                            <button type="submit" class="search-button-sized bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        

        {{-- The rest of your page content (property listings) goes here --}}
        @if(trim(View::yieldContent('content')) !== '')
            <main>
                <div class="py-6">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
                            <div class="p-6 bg-white border-b border-gray-200">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        @endif

    </div>
    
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

        // Custom select behavior (shows up to 5 items and scrolls)
        document.addEventListener('DOMContentLoaded', function() {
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
                    label.textContent = text || (rootId === 'cs-location' ? 'All Locations' : 'All Subdivisions');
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

                const csSubdivision = initCustomSelect('cs-subdivision');
                const csLocation = initCustomSelect('cs-location');

                // When a subdivision is selected, auto-fill the corresponding location
                if (csSubdivision && csLocation) {
                    csSubdivision.root.addEventListener('cs-change', function(e) {
                        const { value, location } = e.detail || {};
                        if (value && location) {
                            // Set location hidden input and label
                            csLocation.hidden.value = location;
                            const locLabel = csLocation.root.querySelector('.cs-label');
                            if (locLabel) locLabel.textContent = location;
                            // Update aria-selected in location menu
                            csLocation.menu.querySelectorAll('.cs-option').forEach(o => {
                                const isMatch = (o.getAttribute('data-value') || '') === location;
                                o.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                            });
                        }
                        if (!value) {
                            // If subdivision cleared, do not force location; keep user's current location selection
                        }
                    });

                    // When a location is selected, filter the subdivisions menu to that location
                    csLocation.root.addEventListener('cs-change', function(e) {
                        const { value } = e.detail || {};
                        const selectedLocation = value || '';
                        const subMenu = csSubdivision.menu;
                        if (!subMenu) return;
                        const options = Array.from(subMenu.querySelectorAll('.cs-option'));
                        const allOption = options.find(o => (o.getAttribute('data-value') || '') === '');
                        options.forEach(o => {
                            if (o === allOption) return; // Always show "All Subdivisions"
                            const oLoc = o.getAttribute('data-location') || '';
                            // Show if matches selected location or if no location selected
                            const shouldShow = selectedLocation === '' || oLoc === selectedLocation;
                            o.style.display = shouldShow ? 'block' : 'none';
                        });
                        // If current subdivision does not belong to selected location, reset to All Subdivisions
                        const currentSubId = csSubdivision.hidden.value || '';
                        if (currentSubId) {
                            const currentOption = subMenu.querySelector(`.cs-option[data-value="${currentSubId}"]`);
                            const currentLoc = currentOption ? (currentOption.getAttribute('data-location') || '') : '';
                            if (selectedLocation !== '' && currentLoc !== selectedLocation) {
                                csSubdivision.hidden.value = '';
                                const subLabel = csSubdivision.root.querySelector('.cs-label');
                                if (subLabel) subLabel.textContent = 'All Subdivisions';
                                subMenu.querySelectorAll('.cs-option').forEach(o => o.setAttribute('aria-selected', 'false'));
                                if (allOption) allOption.setAttribute('aria-selected', 'true');
                            }
                        }
                    });
                }
        });
    </script>
</body>
</html>