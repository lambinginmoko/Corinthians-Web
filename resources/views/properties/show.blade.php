<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="auth-user" content="{{ auth()->id() }}">
    <title>Property Details - {{ $property->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .image-container { position: relative; overflow: hidden; border-radius: 6px; }
        .nav-button { background-color: rgba(255,255,255,0.9); width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,0.1); }
        .form-input { border:1px solid #d1d5db; border-radius:6px; padding:0.7rem 1rem; }
        .form-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.1); outline:none; }
        .submit-btn { background-color:#2563eb; border-radius:6px; padding:0.8rem; font-weight:500; }
        .submit-btn:hover { background-color:#1d4ed8; }
        .status-badge { display:inline-flex; align-items:center; padding:0.3rem 0.7rem; border-radius:4px; font-size:0.8rem; font-weight:500; }
        .detail-item { display:flex; align-items:center; padding:0.5rem 0; border-bottom:1px solid #f3f4f6; }
        .detail-item:last-child { border-bottom:none; }
        .unit-specs-inline {
            display: flex;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .unit-specs-inline .spec-items {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-left: 0.5rem;
        }
        .unit-specs-inline .spec-item {
            font-weight: 500;
            color: #374151;
        }
        .unit-specs-inline .spec-item span {
            font-weight: 400;
        }
        .sticky-form { position:sticky; top:2rem; }
        .rotate-180 { transform:rotate(180deg); }
        
        /* Property Image Modal Styles */
        .property-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .property-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .property-modal-content {
            max-width: 95vw;
            max-height: 95vh;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            transform: scale(0.8);
            transition: transform 0.3s ease;
            position: relative;
        }

        .property-modal.active .property-modal-content {
            transform: scale(1);
        }

        .property-modal-image {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .property-modal-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .property-modal-nav:hover {
            background: rgba(0, 0, 0, 0.9);
            transform: translateY(-50%) scale(1.1);
        }

        .property-modal-nav.prev {
            left: 20px;
        }

        .property-modal-nav.next {
            right: 20px;
        }

        .property-modal-counter {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
        }

        .property-image-clickable {
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .property-image-clickable:hover {
            transform: scale(1.02);
        }

        /* Consistent navbar styling to match index.blade.php */
nav { 
    border-bottom: 1px solid #e5e7eb; 
    background-color: white;
}
nav .container {
    max-width: 100%;
    padding-left: 1rem;
    padding-right: 1rem;
}
@media (min-width: 640px) {
    nav .container {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
}
@media (min-width: 1024px) {
    nav .container {
        padding-left: 2rem;
        padding-right: 2rem;
    }
}
/* Reduced navbar height for show page */
nav .h-20 {
    height: 4rem !important; /* Reduced from 5rem to 4rem */
}
nav img.h-16 {
    height: 3rem !important; /* Reduced from 4rem to 3rem */
}
nav a:hover:not(.logo),
nav button:hover { 
    background-color: transparent !important; 
    color: #2563eb !important; 
}

/* Remove breadcrumbs container spacing */
.flex.mb-6 {
    margin-bottom: 1rem !important; /* Reduced from mb-6 (1.5rem) to 1rem */
}

/* Adjust main container spacing to account for smaller navbar */
.container.mx-auto.px-4.py-6 {
    padding-top: 1rem !important; /* Reduced from py-6 (1.5rem) to 1rem */
    padding-bottom: 1rem !important;
}

        /* Property details in one line */
        .property-header-details {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        .property-detail-item {
            display: flex;
            align-items: center;
            color: #6b7280;
            font-size: 0.875rem;
        }
        .property-detail-item i {
            margin-right: 0.5rem;
            color: #2563eb;
        }
        .property-detail-separator {
            color: #d1d5db;
        }

        /* Breadcrumbs: remove underline on links and bottom border line */
        nav[aria-label="Breadcrumb"] a,
        nav[aria-label="Breadcrumb"] a:hover,
        nav[aria-label="Breadcrumb"] a:focus {
            text-decoration: none !important;
        }
        nav[aria-label="Breadcrumb"] { border-bottom: none !important; }
        /* Mortgage Calculator Enhanced Styling */
#mortgage-calculator .form-input {
    font-size: 0.875rem;
}
#mortgage-calculator #mc_result {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
}
#mortgage-calculator label {
    font-size: 0.813rem;
}

/* Footer height adjustment to match welcome.blade.php */
footer {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
}

footer .footer-content {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
}

footer .footer-logo-img {
    max-height: 60px !important;
}

footer .footer-logo-placeholder {
    width: 60px !important;
    height: 60px !important;
}

footer .copyright {
    font-size: 0.875rem !important;
    margin-top: 0.25rem !important;
}

footer .social-link {
    width: 36px !important;
    height: 36px !important;
}

footer .footer-contact {
    font-size: 0.875rem !important;
}

        /* Adapted modal controls to match admin inquiries layout */
        #propertyModal { background: rgba(0,0,0,0.95); }
        #propertyModal .property-modal-content { background: transparent; }
        .modal-close-btn {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 10001;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border-radius: 50%;
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .modal-close-btn:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.4); transform: scale(1.1); }
        .modal-nav-btn {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10001;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border-radius: 50%;
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .modal-nav-btn:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.4); transform: translateY(-50%) scale(1.1); }
        .modal-nav-prev { left: 2rem; }
        .modal-nav-next { right: 2rem; }
        #modalPropertyCounter {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.1);
            z-index: 10001;
        }

        /* Hide number input spinners for mortgage calculator numeric inputs */
        #mc_deposit_value::-webkit-outer-spin-button,
        #mc_deposit_value::-webkit-inner-spin-button,
        #mc_loan_amount::-webkit-outer-spin-button,
        #mc_loan_amount::-webkit-inner-spin-button,
        #mc_interest::-webkit-outer-spin-button,
        #mc_interest::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        #mc_deposit_value,
        #mc_loan_amount,
        #mc_interest {
            -moz-appearance: textfield;
            appearance: textfield;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    @if(session('email_verified_popup'))
    <div id="emailVerifiedModal" class="fixed inset-0 z-[10002] hidden bg-black/50 p-4">
        <div class="mx-auto mt-20 w-full max-w-lg rounded-lg bg-white p-5 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900">Email Verified</h3>
            <p class="mt-2 text-sm text-gray-700">{{ session('email_verified_popup') }}</p>
            <div class="mt-4 flex justify-end">
                <button type="button" onclick="closeEmailVerifiedModal()" class="submit-btn text-white px-4 py-2">
                    OK
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Include Search Bar / Navbar -->
    @include('partials.navbar')

    <main class="container mx-auto px-4 py-6">
        {{-- Breadcrumbs --}}
        <nav class="flex mb-6 bg-transparent p-0 shadow-none" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="javascript:history.back()" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Properties</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $property->house_model_name ?? 'Property' }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        @if(session('success'))
        <div class="max-w-4xl mx-auto mt-4 mb-6">
            <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm">
                <span class="font-medium">Inquiry Sent!</span> {{ session('success') }}
            </div>
        </div>
        @endif

        <!-- Property Heading -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">{{ $property->house_model_name }}</h1>
            <div class="property-header-details">
                <div class="property-detail-item">
                    <i class="fas fa-building text-sm"></i>
                    <span class="font-medium">{{ $property->developer_name }}</span>
                </div>
                <span class="property-detail-separator">•</span>
                <div class="property-detail-item">
                    <i class="fas fa-home text-sm"></i>
                    <span>{{ $property->subdivision_name }}</span>
                </div>
                <span class="property-detail-separator">•</span>
                <div class="property-detail-item">
                    <i class="fas fa-map-marker-alt text-sm"></i>
                    <span>{{ $property->location }}</span>
                </div>
            </div>
        </div>

        <!-- Flex Container -->
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- Left Column -->
            <div class="w-full lg:w-8/12">
                <div class="property-card bg-white overflow-hidden p-6 space-y-6">

                    <!-- Property Images -->
                    @if($property->images->isNotEmpty())
                    <div class="relative aspect-video overflow-hidden bg-gray-200">
                        <img id="propertyImage" 
                             src="{{ \App\Helpers\ImageHelper::getImageUrl($property->images->first()->path) }}" 
                             alt="Property Image" 
                             class="w-full h-full object-cover property-image-clickable"
                             onclick="openPropertyModal(0)">
                        <button onclick="prevImage()" class="nav-button absolute left-4 top-1/2 -translate-y-1/2">
                            <i class="fas fa-chevron-left text-gray-700"></i>
                        </button>
                        <button onclick="nextImage()" class="nav-button absolute right-4 top-1/2 -translate-y-1/2">
                            <i class="fas fa-chevron-right text-gray-700"></i>
                        </button>
                        <div id="imageCounter" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black bg-opacity-60 text-white text-xs px-3 py-1 rounded-full">
                            1 / {{ $property->images->count() }}
                        </div>
                        <!-- Click to enlarge hint -->
                        <div class="absolute top-4 right-4 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-full opacity-0 hover:opacity-100 transition-opacity">
                            <i class="fas fa-search-plus mr-1"></i>Click to enlarge
                        </div>
                    </div>
                    @else
                    <div class="aspect-video bg-gray-200 flex items-center justify-center text-gray-500 text-lg">
                        No Images Available
                    </div>
                    @endif

                    <!-- Description -->
                    <div class="pt-4">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">Description</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $property->description ?? 'No description provided.' }}</p>
                    </div>

                    <!-- Property Details -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">Property Details</h2>
                        <div class="space-y-1 text-gray-700">
                            <div class="detail-item">
                                <i class="fas fa-tag text-blue-600 w-6 mr-2"></i>
                                <span class="font-medium w-40">Price:</span>
                                <span class="ml-2">₱{{ number_format($property->price, 2) }}</span>
                            </div>
                            @if($property->lot_square_meters)
                            <div class="detail-item">
                                <i class="fas fa-expand-arrows-alt text-blue-600 w-6 mr-2"></i>
                                <span class="font-medium w-40">Lot Area:</span>
                                <span class="ml-2">{{ number_format($property->lot_square_meters, 2) }} sqm</span>
                            </div>
                            @endif
                            @if($property->floor_square_meters)
                            <div class="detail-item">
                                <i class="fas fa-home text-blue-600 w-6 mr-2"></i>
                                <span class="font-medium w-40">Floor Area:</span>
                                <span class="ml-2">{{ number_format($property->floor_square_meters, 2) }} sqm</span>
                            </div>
                            @endif
                            @if($property->unit_specifications && is_array($property->unit_specifications))
                                @php
                                    $specs = [];
                                    $features = [];
                                    
                                    if (isset($property->unit_specifications['bedrooms']) && $property->unit_specifications['bedrooms'] > 0) {
                                        $specs[] = 'Bedrooms: ' . $property->unit_specifications['bedrooms'];
                                    }
                                    if (isset($property->unit_specifications['bathroom']) && $property->unit_specifications['bathroom'] > 0) {
                                        $specs[] = 'Bathrooms: ' . $property->unit_specifications['bathroom'];
                                    }
                                    if (isset($property->unit_specifications['storey']) && $property->unit_specifications['storey'] > 0) {
                                        $specs[] = 'Storey: ' . $property->unit_specifications['storey'];
                                    }
                                    
                                    if (!empty($property->unit_specifications['living_room'])) { $features[] = 'Living Room'; }
                                    if (!empty($property->unit_specifications['kitchen'])) { $features[] = 'Kitchen'; }
                                    if (!empty($property->unit_specifications['dining_area'])) { $features[] = 'Dining Area'; }
                                    
                                    if (count($features)) {
                                        $specs[] = 'Features: ' . implode(' / ', $features);
                                    }
                                @endphp
                                
                                @if(count($specs))
                                <div class="unit-specs-inline">
                                    <i class="fas fa-home text-blue-600 w-6 mr-2"></i>
                                    <span class="font-medium w-40">Unit Specs:</span>
                                    <div class="spec-items">
                                        @foreach($specs as $spec)
                                            <div class="spec-item">{{ $spec }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Property Location -->
                    @if($property->address)
                    <div class="property-card bg-white overflow-hidden p-6 mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Property Location</h2>
                        <div class="map-container" style="width:100%; height:400px; border-radius: 8px; overflow: hidden;">
                            <iframe width="100%" height="100%" frameborder="0" style="border:0"
                                src="https://www.google.com/maps?q={{ urlencode($property->address) }}&output=embed&z=15" allowfullscreen>
                            </iframe>
                        </div>
                        <div class="mt-4 text-sm text-gray-600">
                            <p>📍 {{ $property->address }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                View larger map: 
                                <a href="https://maps.google.com/?q={{ urlencode($property->address) }}" target="_blank" class="text-blue-600 hover:text-blue-800">Open in Google Maps</a>
                            </p>
                        </div>
                    </div>
                    @endif

                    <!-- Property Cost Details Button -->
                    <div class="mt-6 text-center">
                        <button onclick="openChatWidgetWithProperty({{ $property->id }}, '{{ addslashes($property->house_model_name) }}', '{{ addslashes($property->subdivision_name) }}', {{ $property->price }})"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-md transition duration-200">
                            <i class="fas fa-calculator mr-2"></i>
                            Property Cost Details
                        </button>
                    </div>

                </div>
                <!-- Mortgage Calculator (Dynamic, Simplified) -->
@php
    $tcpDefault = $property->total_contract_price && $property->total_contract_price > 0 ? (float) $property->total_contract_price : (float) ($property->price ?? 0);
    $netDownDefault = $property->net_downpayment && $property->net_downpayment > 0 ? (float) $property->net_downpayment : 0;
    $loanDefault = $property->loan_amount && $property->loan_amount > 0 ? (float) $property->loan_amount : max($tcpDefault - $netDownDefault, 0);
@endphp
<div class="property-card bg-white overflow-hidden p-6 mt-6" id="mortgage-calculator">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Mortgage Calculator (Estimated)</h2>
    
    <!-- Row 1: TCP, Deposit, Financing Type, Interest Rate -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Total Contract Price</label>
            <input type="number" id="mc_tcp" class="w-full form-input" value="{{ number_format($tcpDefault, 2, '.', '') }}" min="0" step="0.01" readonly>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Deposit</label>
            <div class="flex gap-2">
                <select id="mc_deposit_mode" class="form-input" style="max-width: 80px;">
                    <option value="amount">₱</option>
                    <option value="percent">%</option>
                </select>
                <input type="number" id="mc_deposit_value" class="w-full form-input" value="{{ number_format($netDownDefault, 2, '.', '') }}" min="0" step="0.01">
            </div>
            <p id="mc_deposit_hint" class="text-xs text-gray-500 mt-1">Deposit must be ≤ TCP.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Financing Type</label>
            <select id="mc_financing_type" class="w-full form-input">
                <option value="bank">Bank</option>
                <option value="inhouse">In-House</option>
                <option value="pagibig">Pag-IBIG</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Annual Interest Rate (%)</label>
            <input type="number" id="mc_interest" class="w-full form-input" value="6.50" step="0.001" readonly aria-readonly="true">
            <p class="text-xs text-gray-500 mt-1">Auto-set by Financing Type.</p>
        </div>
    </div>
    
    <!-- Row 2: Loan Amount, Loan Term, Monthly Repayment -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start mt-4">
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Loan Amount</label>
            <div class="flex items-center gap-2">
                <input type="number" id="mc_loan_amount" class="w-full form-input" value="{{ number_format($loanDefault, 2, '.', '') }}" min="0" step="0.01">
                <label class="flex items-center text-sm text-gray-700 whitespace-nowrap">
                    <input type="checkbox" id="mc_manual_loan" class="mr-1">Manual
                </label>
            </div>
            <p id="mc_loan_hint" class="text-xs text-gray-500 mt-1">Auto: Loan = TCP − Deposit. Enable Manual to override (≤ TCP).</p>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Loan Term (Years)</label>
            <input type="number" id="mc_term_years" class="w-full form-input" value="20" min="1" max="30" step="1">
            <p class="text-xs text-gray-500 mt-1">Enter 1–30 years.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Estimated Monthly Repayment</label>
            <div id="mc_result" class="w-full form-input bg-gray-50 border border-gray-200 text-gray-900 font-bold text-lg">₱0.00</div>
        </div>
    </div>
    
    <p class="text-xs text-gray-500 mt-4">Interest rates are based on the selected financing option. This is an estimate only. Actual monthly payments may vary depending on financing institution, additional fees, and insurance upon approval. </p>
</div>
            </div>

            <!-- Right Column -->
            <div class="w-full lg:w-4/12">
                <div class="property-card bg-white overflow-hidden p-6 sticky-form" id="inquire-form">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Inquire About This Property</h2>
                    
                    @include('properties.inquire-form', ['property' => $property])
                </div>
            </div>

        </div><!-- end flex container -->

    </main>

   <script>
    // --- Image carousel ---
    const images = @json($property->images->map(fn($img) => \App\Helpers\ImageHelper::getImageUrl($img->path)));
    let currentIndex = 0;

    function showImage(index) {
        const img = document.getElementById('propertyImage');
        const counter = document.getElementById('imageCounter');
        img.src = images[index];
        counter.textContent = (index + 1) + ' / ' + images.length;
        
        // Update onclick to open modal with current index
        img.setAttribute('onclick', `openPropertyModal(${index})`);
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        showImage(currentIndex);
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        showImage(currentIndex);
    }

    // --- Property Cost Details ---
    function openChatWidgetWithProperty(propertyId, propertyName, subdivisionName, price) {
        if (window.CRSChatbot && typeof window.CRSChatbot.openWithProperty === 'function') {
            window.CRSChatbot.openWithProperty(propertyId, propertyName, subdivisionName, price);
        } else {
            const waitForChat = setInterval(() => {
                if (window.CRSChatbot && typeof window.CRSChatbot.openWithProperty === 'function') {
                    clearInterval(waitForChat);
                    window.CRSChatbot.openWithProperty(propertyId, propertyName, subdivisionName, price);
                }
            }, 150);
            // Ensure widget opens so it initializes
            const trigger = document.getElementById('navbarChatTrigger');
            if (trigger) trigger.click();
        }
    }

    // --- Negotiation pre-fill + scroll effect ---
    document.addEventListener("DOMContentLoaded", function() {
        const shouldShowVerifiedModal = @json(session('email_verified_popup') !== null);
        const shouldFocusInquiry = @json(session('open_inquiry_modal', false));
        if (shouldShowVerifiedModal) {
            const modal = document.getElementById('emailVerifiedModal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        const urlParams = new URLSearchParams(window.location.search);
        const hasNegotiation = urlParams.has('negotiation');
        const scheduleDate = urlParams.get('schedule_date');
        const scheduleTime = urlParams.get('schedule_time');
        const currentPropertyId = {{ $property->id }};
        const redirectPropertyId = {{ session('redirect_to_property', 'null') }};
        const negotiationMessage = @json(session('negotiation_message', ''));

        // Scroll + highlight for JIT-auth return and ?negotiation query param
        if (shouldFocusInquiry) {
            const inquireForm = document.getElementById('inquire-form');
            if (inquireForm) {
                setTimeout(() => {
                    inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    inquireForm.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
                    setTimeout(() => {
                        inquireForm.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
                    }, 2500);
                }, 300);
            }
        }

        // Scroll + highlight for ?negotiation query param
        if (hasNegotiation) {
            const inquireForm = document.getElementById('inquire-form');
            if (inquireForm) {
                setTimeout(() => {
                    inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    inquireForm.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
                    setTimeout(() => {
                        inquireForm.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
                    }, 3000);
                }, 500);
            }
        }

        // Pre-fill negotiation message from session (legacy) and place correctly
        @if(session()->has('negotiation_message_' . $property->id))
            const negotiationMessageOld = @json(session('negotiation_message_' . $property->id));
            const formLegacy = document.getElementById('inquire-form');
            if (formLegacy && negotiationMessageOld) {
                let msgField = document.getElementById('message');
                if (!msgField) {
                    const wrapper = document.createElement('div');
                    wrapper.id = 'crs-negotiation-message-wrapper';
                    wrapper.className = 'mt-3';
                    const label = document.createElement('label');
                    label.htmlFor = 'message';
                    label.className = 'block text-sm font-semibold';
                    label.textContent = 'Message';
                    msgField = document.createElement('textarea');
                    msgField.name = 'message';
                    msgField.id = 'message';
                    msgField.rows = 3;
                    msgField.className = 'w-full form-input resize-none';
                    wrapper.appendChild(label);
                    wrapper.appendChild(msgField);
                    const phoneInput = formLegacy.querySelector('#phone, input[name="phone"]');
                    const container = phoneInput ? phoneInput.closest('div') : null;
                    if (container && container.parentNode) {
                        container.parentNode.insertBefore(wrapper, container.nextSibling);
                    } else {
                        formLegacy.appendChild(wrapper);
                    }
                }
                msgField.value = negotiationMessageOld;
                setTimeout(() => {
                    formLegacy.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    formLegacy.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
                    setTimeout(() => { formLegacy.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50'); }, 3000);
                }, 500);

                // Clear session after use
                fetch('{{ route('api.chatbot.clear.negotiation', $property) }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });
            }
        @endif

        // Handle negotiation pre-fill only when explicit redirect/session or query flag is present
        const stored = (() => { try { return JSON.parse(localStorage.getItem('crs_negotiation') || 'null'); } catch(e){ return null; } })();
        const hasExplicitNegotiation = (redirectPropertyId && redirectPropertyId == currentPropertyId && negotiationMessage) || urlParams.has('negotiation');

        if (hasExplicitNegotiation) {
            setTimeout(() => {
                const inquireForm = document.getElementById('inquire-form');
                if (inquireForm) {
                    inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    inquireForm.classList.add('ring-4', 'ring-blue-500', 'ring-opacity-50', 'transition-all', 'duration-1000');

                    let messageField = document.getElementById('message');
                    if (!messageField) {
                        // Create message field dynamically if the form hides it by default
                        const wrapper = document.createElement('div');
                        wrapper.className = 'mt-3';
                        const label = document.createElement('label');
                        label.htmlFor = 'message';
                        label.className = 'block text-sm font-semibold';
                        label.textContent = 'Message';
                        messageField = document.createElement('textarea');
                        messageField.name = 'message';
                        messageField.id = 'message';
                        messageField.rows = 3;
                        messageField.className = 'w-full form-input resize-none';
                        // Ensure type=negotiation is submitted
                        let typeInput = inquireForm.querySelector('input[name="type"]');
                        if (!typeInput) {
                            typeInput = document.createElement('input');
                            typeInput.type = 'hidden';
                            typeInput.name = 'type';
                            inquireForm.appendChild(typeInput);
                        }
                        typeInput.value = 'negotiation';
                        wrapper.appendChild(label);
                        wrapper.appendChild(messageField);
                        // Place BELOW the phone input
                        const phoneInputDynamic = inquireForm.querySelector('#phone, input[name="phone"]');
                        const containerDynamic = phoneInputDynamic ? phoneInputDynamic.closest('div') : null;
                        if (containerDynamic && containerDynamic.parentNode) {
                            containerDynamic.parentNode.insertBefore(wrapper, containerDynamic.nextSibling);
                        } else {
                            inquireForm.appendChild(wrapper);
                        }
                    }
                    if (messageField) {
                        messageField.value = negotiationMessage || (stored && stored.message) || '';

                        // Auto-expand message section if collapsed
                        const content = messageField.closest('.border')?.querySelector('.dropdown-content');
                        const toggleBtn = messageField.closest('.border')?.querySelector('.dropdown-toggle svg');
                        if (content && content.classList.contains('hidden')) {
                            content.classList.remove('hidden');
                            if (toggleBtn) toggleBtn.classList.add('rotate-180');
                        }
                        // Ensure hidden negotiation_message mirrors the visible textarea
                        let hiddenNegotiation = inquireForm.querySelector('input[name="negotiation_message"]');
                        if (!hiddenNegotiation) {
                            hiddenNegotiation = document.createElement('input');
                            hiddenNegotiation.type = 'hidden';
                            hiddenNegotiation.name = 'negotiation_message';
                            inquireForm.appendChild(hiddenNegotiation);
                        }
                        hiddenNegotiation.value = messageField.value;
                    }

                    setTimeout(() => {
                        inquireForm.classList.remove('ring-4', 'ring-blue-500', 'ring-opacity-50');
                    }, 3000);

                    // Clear redirect session and local fallback
                    fetch('{{ route('api.chatbot.clear.redirect') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    // Keep localStorage until after we mirror into hidden, then clear to avoid immediate re-inject on repeat loads
                    setTimeout(() => { try { localStorage.removeItem('crs_negotiation'); } catch(e){} }, 250);
                }
            }, 500);
        }

        // Pre-fill schedule viewing fields from query params (?schedule_date=YYYY-MM-DD&schedule_time=HH:MM)
        if (scheduleDate && scheduleTime) {
            const dateInput = document.getElementById('viewing_date');
            const timeInput = document.getElementById('viewing_time');
            if (dateInput && timeInput) {
                dateInput.value = scheduleDate;
                timeInput.value = scheduleTime.slice(0, 5);
                dateInput.dispatchEvent(new Event('change', { bubbles: true }));
                timeInput.dispatchEvent(new Event('change', { bubbles: true }));

                const scheduleDropdown = document.getElementById('schedule-dropdown');
                const scheduleIcon = document.getElementById('schedule-toggle-icon');
                if (scheduleDropdown && scheduleDropdown.classList.contains('hidden')) {
                    scheduleDropdown.classList.remove('hidden');
                }
                if (scheduleIcon) {
                    scheduleIcon.classList.add('rotate-180');
                }

                // Scroll to form for convenience
                const inquireForm = document.getElementById('inquire-form');
                if (inquireForm) {
                    setTimeout(() => {
                        inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        inquireForm.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
                        setTimeout(() => {
                            inquireForm.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
                        }, 2500);
                    }, 350);
                }
            }
        }
    });

    function closeEmailVerifiedModal() {
        const modal = document.getElementById('emailVerifiedModal');
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Cleanup negotiation state so it doesn't persist when navigating between properties
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const url = new URL(window.location.href);
            if (url.searchParams.has('negotiation')) {
                url.searchParams.delete('negotiation');
                window.history.replaceState({}, document.title, url.toString());
            }
            // Clear any server-side negotiation session for this property
            fetch('/clear-negotiation-session/{{ $property->id }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
            }).catch(() => {});
        } catch (e) {}
    });

    // Property Image Modal Functions
    const propertyImages = @json($property->images->map(fn($img) => \App\Helpers\ImageHelper::getImageUrl($img->path)));
    let currentModalIndex = 0;

    function openPropertyModal(index) {
        currentModalIndex = index;
        const modal = document.getElementById('propertyModal');
        const modalImage = document.getElementById('modalPropertyImage');
        const modalCounter = document.getElementById('modalPropertyCounter');

        modalImage.src = propertyImages[index];
        modalCounter.textContent = `${index + 1} / ${propertyImages.length}`;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closePropertyModal() {
        const modal = document.getElementById('propertyModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function prevPropertyImage() {
        currentModalIndex = (currentModalIndex - 1 + propertyImages.length) % propertyImages.length;
        const modalImage = document.getElementById('modalPropertyImage');
        const modalCounter = document.getElementById('modalPropertyCounter');
        
        modalImage.src = propertyImages[currentModalIndex];
        modalCounter.textContent = `${currentModalIndex + 1} / ${propertyImages.length}`;
    }

    function nextPropertyImage() {
        currentModalIndex = (currentModalIndex + 1) % propertyImages.length;
        const modalImage = document.getElementById('modalPropertyImage');
        const modalCounter = document.getElementById('modalPropertyCounter');
        
        modalImage.src = propertyImages[currentModalIndex];
        modalCounter.textContent = `${currentModalIndex + 1} / ${propertyImages.length}`;
    }

    // Modal keyboard controls: Esc to close, arrows to navigate
    document.addEventListener('keydown', function(event) {
        const modal = document.getElementById('propertyModal');
        if (!modal || !modal.classList.contains('active')) return;

        switch (event.key) {
            case 'Escape':
                closePropertyModal();
                break;
            case 'ArrowLeft':
                event.preventDefault();
                prevPropertyImage();
                break;
            case 'ArrowRight':
                event.preventDefault();
                nextPropertyImage();
                break;
        }
    });

    // Close modal when clicking outside (guard if element not yet in DOM)
    document.addEventListener('DOMContentLoaded', function() {
        const modalRoot = document.getElementById('propertyModal');
        if (modalRoot) {
            modalRoot.addEventListener('click', function(event) {
                if (event.target === this) {
                    closePropertyModal();
                }
            });
        }
    });

    // Clear negotiation session when navigating to other properties
    document.addEventListener('DOMContentLoaded', function() {
        const currentPropertyId = {{ $property->id }};
        const immediateRedirectId = {{ session('immediate_redirect_to_property', 'null') }};
        
        // If we're not on the property that was negotiated, clear the session
        if (immediateRedirectId && immediateRedirectId !== currentPropertyId) {
            fetch('/clear-redirect-session', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }
    });
</script>

<!-- Property Image Modal -->
<div id="propertyModal" class="property-modal">
    <div class="property-modal-content" onclick="event.stopPropagation()">
        <img id="modalPropertyImage" src="" alt="Property Image" class="property-modal-image">
    </div>

    <!-- Floating Controls outside content -->
    <button onclick="closePropertyModal()" class="modal-close-btn" title="Close (Esc)">
        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    @if($property->images->count() > 1)
    <button onclick="prevPropertyImage()" class="modal-nav-btn modal-nav-prev" title="Previous (←)">
        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button onclick="nextPropertyImage()" class="modal-nav-btn modal-nav-next" title="Next (→)">
        <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
    @endif

    <div id="modalPropertyCounter" class="property-modal-counter"></div>
</div>

{{-- Footer Section --}}
@include('partials.footer')

</body>
</html>