{{-- Keep it clean, no extra card/container --}}
<p class="text-gray-600 mb-4">
    Please fill out the form below and we'll get back to you as soon as possible.
</p>

@if ($errors->any())
<div class="p-3 mb-4 rounded border border-red-200 bg-red-50 text-red-700 text-sm">
    <strong>There were some problems with your submission.</strong>
    <ul class="list-disc list-inside mt-2 space-y-1">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@auth
<form id="property-inquiry-form" action="{{ route('properties.inquire.submit', $property) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="space-y-4">
    @csrf

    <!-- Personal Details -->
    <div class="space-y-4">
        <h3 class="text-sm font-semibold text-gray-800 mb-2 flex items-center">
            <span class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-2">
                <i class="fas fa-user"></i>
            </span>
            Personal Details
        </h3>

        <div>
            <label for="name" class="block text-sm font-semibold">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" class="w-full form-input" value="{{ old('name', auth()->user()->name) }}" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" class="w-full form-input bg-gray-50" value="{{ auth()->user()->email }}" readonly required>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-semibold">Phone</label>
            <input type="text" name="phone" id="phone" class="w-full form-input" value="{{ old('phone') }}">
            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        @php
            $redirectPropertyId = session('redirect_to_property');
            $shouldShowNegotiation = request('type') === 'negotiation' || (session()->has('negotiation_message') && $redirectPropertyId == $property->id);
        @endphp
        @if($shouldShowNegotiation)
        <div>
            <label for="message" class="block text-sm font-semibold">Message</label>
            <textarea name="message" id="message" rows="3" class="w-full form-input resize-none">{{ old('message', session('negotiation_message', '')) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Max 5,000 characters.</p>
            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        @endif
    </div>

    @if($shouldShowNegotiation)
    <input type="hidden" name="type" value="negotiation">
    <input type="hidden" name="negotiation_message" value="{{ session('negotiation_message', request('message', '')) }}">
@else
    <input type="hidden" name="type" value="inquiry">
@endif

@if(session('status'))
<div class="p-3 mb-2 rounded border border-green-300 bg-green-50 text-green-800 text-sm">
    {{ session('status') }}
</div>
@endif

@if((session('show_resend_verification') || $errors->has('email_verification')) && !auth()->user()->hasVerifiedEmail())
<div class="p-3 mb-2 rounded border border-amber-300 bg-amber-50 text-amber-800 text-sm">
    <p class="font-medium">Your email is not yet verified. Please check your inbox to unlock full features.</p>
    <form method="POST" action="{{ route('verification.send') }}" class="mt-2">
        @csrf
        <button type="submit" class="text-sm underline font-semibold">Resend Verification Email</button>
    </form>
</div>
@endif

@php
    $scheduleHasError = $errors->has('viewing_date') || $errors->has('viewing_time');
    $anyFormError = $errors->any();
    $scheduleDropdownOpen = $scheduleHasError || $anyFormError ? '!block' : 'hidden';
@endphp

<div class="border rounded">
    <button type="button" 
            class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 text-sm font-semibold text-gray-800 focus:outline-none"
            aria-controls="schedule-dropdown" aria-expanded="{{ $scheduleDropdownOpen === '!block' ? 'true' : 'false' }}">
        <span class="flex items-center">
            <span class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-2">
                <i class="fas fa-calendar-alt"></i>
            </span>
            Schedule Viewing <span class="text-red-500">*</span>
        </span>
        <svg id="schedule-toggle-icon" class="h-4 w-4 transition-transform {{ $scheduleDropdownOpen === '!block' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div id="schedule-dropdown" class="dropdown-content {{ $scheduleDropdownOpen }} p-3 space-y-4">
        <div>
            <label for="viewing_date" class="block text-sm font-semibold">Preferred Date <span class="text-red-500">*</span></label>
            <input type="date" name="viewing_date" id="viewing_date" class="w-full form-input @error('viewing_date') border-red-400 @enderror" value="{{ old('viewing_date') }}" required>
            @error('viewing_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
    <label for="viewing_time" class="block text-sm font-semibold">
        Preferred Time <span class="text-red-500">*</span>
        <span class="font-normal text-gray-600">(9am to 2pm ONLY)</span>
    </label>
    <input type="time" name="viewing_time" id="viewing_time" class="w-full form-input @error('viewing_time') border-red-400 @enderror" value="{{ old('viewing_time') }}" required>
    @error('viewing_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
    </div>
</div>

<!-- Required Documents (Collapsible) -->
@php
    $docsHasError = $errors->has('occupation_type') || $errors->has('proof_income') || $errors->has('proof_billing') || $errors->has('valid_ids') || $errors->has('valid_ids.*') || $errors->has('birth_marriage_cert');
    $docsDropdownOpen = $docsHasError ? '!block' : 'hidden';
@endphp

<div class="border rounded">
    <button type="button" 
            class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 text-sm font-semibold text-gray-800 focus:outline-none"
            aria-controls="docs-dropdown" aria-expanded="{{ $docsDropdownOpen === '!block' ? 'true' : 'false' }}">
        <span class="flex items-center">
            <span class="bg-indigo-100 text-indigo-600 rounded-full p-2 mr-2">
                <i class="fas fa-file-alt"></i>
            </span>
            Required Documents
        </span>
        <svg id="docs-toggle-icon" class="h-4 w-4 transition-transform {{ $docsDropdownOpen === '!block' ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div id="docs-dropdown" class="dropdown-content {{ $docsDropdownOpen }} p-3 space-y-4">
        <!-- Terms and Agreement Notice -->
        <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                <p class="text-sm text-yellow-800">
    For faster processing of validation, uploading your documents is highly encouraged. Before submitting documents, you confirm that you have read and agree to the 
    <a href="javascript:void(0)" class="text-yellow-600 underline hover:text-yellow-700" onclick="openModal('document-handling-terms')">Document Handling Terms and Agreement</a>.
    {{-- 
    , as well as Corinthian's 
    <a href="javascript:void(0)" class="text-yellow-600 underline hover:text-yellow-700" onclick="openModal('terms-conditions')">Terms and Conditions</a> 
    and 
    <a href="javascript:void(0)" class="text-yellow-600 underline hover:text-yellow-700" onclick="openModal('privacy-policy')">Privacy Policy</a>
    --}}
</p>
                </div>
            </div>
        </div>

        <div>
            <label for="occupation_type" class="block text-sm font-semibold">Occupation Type</label>
            <select name="occupation_type" id="occupation_type" class="w-full form-input @error('occupation_type') border-red-400 @enderror" onchange="updateDocumentRequirements()">
                <option value="">Select Occupation Type</option>
                <option value="locally_employed" {{ old('occupation_type') == 'locally_employed' ? 'selected' : '' }}>Locally Employed</option>
                <option value="ofw_seaman" {{ old('occupation_type') == 'ofw_seaman' ? 'selected' : '' }}>OFW/Seaman</option>
                <option value="business_owner" {{ old('occupation_type') == 'business_owner' ? 'selected' : '' }}>Business Owner</option>
            </select>
            @error('occupation_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            
            <!-- Occupation-specific requirements notice -->
            <div id="occupation-notice" class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg hidden">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Document Requirements</h3>
                        <div id="occupation-requirements" class="mt-1 text-sm text-blue-700">
                            <!-- Requirements will be populated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label for="proof_income" class="block text-sm font-semibold">Proof of Income</label>
            <input type="file" name="proof_income" id="proof_income" class="w-full form-input @error('proof_income') border-red-400 @enderror" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            @error('proof_income') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="proof_billing" class="block text-sm font-semibold">Proof of Billing</label>
            <input type="file" name="proof_billing" id="proof_billing" class="w-full form-input @error('proof_billing') border-red-400 @enderror" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            @error('proof_billing') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="valid_ids" class="block text-sm font-semibold">Valid IDs (2 required)</label>
            <input type="file" name="valid_ids[]" id="valid_ids" class="w-full form-input @error('valid_ids') border-red-400 @enderror" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <p class="text-xs text-gray-500 mt-1">Please upload exactly 2 valid IDs</p>
            @error('valid_ids') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            @error('valid_ids.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="birth_marriage_cert" class="block text-sm font-semibold">Birth/Marriage Certificate</label>
            <input type="file" name="birth_marriage_cert" id="birth_marriage_cert" class="w-full form-input @error('birth_marriage_cert') border-red-400 @enderror" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            @error('birth_marriage_cert') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        
        <!-- Supported formats notice -->
        <div class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-gray-800">Supported File Formats</h3>
                    <div class="mt-1 text-sm text-gray-600">
                        <p>All documents must be in one of the following formats:</p>
                        <ul class="mt-1 list-disc list-inside space-y-1">
                            <li><strong>Images:</strong> JPG, JPEG, PNG</li>
                            <li><strong>Documents:</strong> PDF, DOC, DOCX</li>
                            <li><strong>File Size:</strong> Maximum 5MB per file</li>
                            <li><strong>Quality:</strong> Ensure documents are clear and readable</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

    <!-- Submit -->
    <div class="pt-4 space-y-3">
        <p id="inquiryValidationMessage" class="hidden text-sm text-red-600"></p>
        <button type="submit" id="submitInquiryBtn" class="w-full submit-btn text-white">Submit Inquiry</button>
        <a href="javascript:history.back()" 
           class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded font-medium text-sm">
            Back to Properties
        </a>
    </div>
</form>
@else
<div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
    <p class="font-medium">To inquire about this property, please log in or create an account.</p>
    <button type="button" onclick="openInquiryAuthModal({{ $property->id }})" class="mt-3 w-full submit-btn text-white">
        Inquire
    </button>
</div>
@endauth

<!-- Terms and Agreement Modals -->
@auth
<div id="document-handling-terms-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Document Handling Terms and Agreement</h3>
            </div>
            <div class="text-sm text-gray-600 space-y-4">
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">1. Purpose</h4>
        <p>Your uploaded documents will be used <strong>only for buyer verification and property transaction processing</strong> by Corinthians Realty Services.</p>
    </div>
    
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">2. User Responsibility</h4>
        <ul class="list-disc list-inside space-y-1 ml-2">
            <li>Upload only <strong>true and accurate</strong> documents.</li>
            <li>Do not submit fake, altered, or misleading files.</li>
            <li>Make sure files are <strong>free of malware or harmful content</strong>.</li>
        </ul>
    </div>
    
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">3. Confidentiality & Security</h4>
        <ul class="list-disc list-inside space-y-1 ml-2">
            <li>All uploaded files are treated as <strong>confidential</strong> and accessible only to authorized staff.</li>
            <li>The company uses reasonable security measures to <strong>protect your data</strong>.</li>
            <li>In case of a data breach, affected users will be notified promptly.</li>
        </ul>
    </div>
    
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">4. Document Ownership</h4>
        <p>You <strong>own your documents</strong>. The company only has permission to <strong>review and store them</strong> for verification and record purposes.</p>
    </div>
    
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">5. Storage & Deletion</h4>
        <p>Documents are kept only as long as necessary for processing or as required by law.</p>
        <p>You may request deletion by emailing <a href="mailto:corinthiansrealtyservices1@gmail.com" class="text-indigo-600 hover:text-indigo-800 underline">corinthiansrealtyservices1@gmail.com</a>.</p>
    </div>
    
    <div>
        <h4 class="font-semibold text-gray-900 mb-2">6. Governing Law</h4>
        <p>These terms follow the laws of the <strong>Republic of the Philippines</strong>.</p>
    </div>
</div>
            <div class="mt-4 flex justify-end">
                <button onclick="closeModal('document-handling-terms')" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endauth

{{--
<div id="terms-conditions-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Terms and Conditions</h3>
            </div>
            <div class="text-sm text-gray-600">
                <p>This content will be updated later with Corinthian's Terms and Conditions.</p>
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="closeModal('terms-conditions')" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div id="privacy-policy-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Privacy Policy</h3>
            </div>
            <div class="text-sm text-gray-600">
                <p>This content will be updated later with Corinthian's Privacy Policy.</p>
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="closeModal('privacy-policy')" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
--}}

<script>
document.addEventListener("DOMContentLoaded", () => {
    const inquiryForm = document.getElementById('property-inquiry-form');
    const submitInquiryBtn = document.getElementById('submitInquiryBtn');
    const validationMessage = document.getElementById('inquiryValidationMessage');
    const storageKey = 'inquiry_form_{{ $property->id }}';

    const showValidationMessage = (message) => {
        if (!validationMessage) return;
        validationMessage.textContent = message;
        validationMessage.classList.remove('hidden');
    };

    const clearValidationMessage = () => {
        if (!validationMessage) return;
        validationMessage.textContent = '';
        validationMessage.classList.add('hidden');
    };

    document.querySelectorAll(".dropdown-toggle").forEach((btn) => {
        btn.addEventListener("click", () => {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector("svg");

            content.classList.toggle("hidden");
            icon.classList.toggle("rotate-180");

            // Update aria-expanded for accessibility
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
        });
    });

    // --- NEW: Better UX for date/time fields ---
    const viewingDate = document.getElementById('viewing_date');
    const viewingTime = document.getElementById('viewing_time');
    
    if (viewingDate && viewingTime) {
        // Disable past dates
        const todayStr = new Date().toISOString().split('T')[0];
        viewingDate.setAttribute('min', todayStr);

        // Auto-open the schedule section when date is clicked
        viewingDate.addEventListener('focus', function() {
            const scheduleSection = document.getElementById('schedule-dropdown');
            if (scheduleSection && scheduleSection.classList.contains('hidden')) {
                scheduleSection.classList.remove('hidden');
                const toggleBtn = document.getElementById('schedule-toggle-icon');
                if (toggleBtn) toggleBtn.classList.add('rotate-180');
            }
        });

        // Make time required only if date is selected
        viewingDate.addEventListener('change', function() {
            if (this.value) {
                viewingTime.required = true;
                viewingTime.setAttribute('aria-required', 'true');
            } else {
                viewingTime.required = false;
                viewingTime.removeAttribute('aria-required');
                viewingTime.value = '';
            }
        });

        // Set time constraints: 9am to 2pm
        viewingDate.addEventListener('change', function() {
            const today = new Date().toISOString().split('T')[0];
            if (this.value === today) {
                const now = new Date();
                const currentHour = now.getHours();
                const currentMinute = now.getMinutes();
                
                // If current time is before 9am, set min to 9am
                if (currentHour < 9) {
                    viewingTime.min = '09:00';
                } else if (currentHour >= 14) {
                    // If current time is 2pm or later, disable time selection for today
                    viewingTime.min = '14:01';
                    viewingTime.max = '14:01';
                } else {
                    // Current time is between 9am and 2pm
                    const currentHourStr = currentHour.toString().padStart(2, '0');
                    const currentMinuteStr = currentMinute.toString().padStart(2, '0');
                    viewingTime.min = `${currentHourStr}:${currentMinuteStr}`;
                }
            } else {
                // For future dates, allow 9am to 2pm
                viewingTime.min = '09:00';
            }
            viewingTime.max = '14:00';
        });

        // Initialize time constraints on page load
        viewingTime.min = '09:00';
        viewingTime.max = '14:00';
        
        // Initialize required state on page load
        if (viewingDate.value) {
            viewingTime.required = true;
        }

        // Enforce hour bounds while allowing minute modifications
        const clampTimeToBounds = () => {
            if (!viewingTime.value) return;
            const min = viewingTime.min || '09:00';
            const max = viewingTime.max || '14:00';
            let [h, m] = viewingTime.value.split(':').map(Number);
            if (isNaN(h) || isNaN(m)) return;

            // Keep minutes as-is, only clamp hours
            let candidate = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}`;

            if (candidate < min) candidate = min;
            if (candidate > max) candidate = max;
            viewingTime.value = candidate;
        };

        ['input','blur','change'].forEach(evt => viewingTime.addEventListener(evt, clampTimeToBounds));
    }
    
    // File validation and preservation logic
    setupFileValidation();

    if (inquiryForm) {
        const fieldsToPersist = inquiryForm.querySelectorAll('input:not([type="file"]):not([type="password"]), textarea, select');

        const persistState = () => {
            const payload = {};
            fieldsToPersist.forEach((field) => {
                if (!field.name) return;
                if (field.type === 'checkbox' || field.type === 'radio') {
                    payload[field.name] = field.checked;
                } else {
                    payload[field.name] = field.value;
                }
            });
            localStorage.setItem(storageKey, JSON.stringify(payload));
        };

        const savedState = localStorage.getItem(storageKey);
        if (savedState) {
            try {
                const parsed = JSON.parse(savedState);
                fieldsToPersist.forEach((field) => {
                    if (!field.name || parsed[field.name] === undefined || parsed[field.name] === null) return;
                    if (field.type === 'checkbox' || field.type === 'radio') {
                        field.checked = Boolean(parsed[field.name]);
                    } else if (!field.value) {
                        field.value = parsed[field.name];
                    }
                });
            } catch (e) {
                localStorage.removeItem(storageKey);
            }
        }

        fieldsToPersist.forEach((field) => {
            field.addEventListener('input', persistState);
            field.addEventListener('change', persistState);
        });

        inquiryForm.addEventListener('submit', function (event) {
            clearValidationMessage();
            const viewingDate = document.getElementById('viewing_date');
            const viewingTime = document.getElementById('viewing_time');
            let hasError = false;

            [viewingDate, viewingTime].forEach((field) => {
                if (!field) return;
                field.classList.remove('border-red-400');
                if (!field.value) {
                    field.classList.add('border-red-400');
                    hasError = true;
                }
            });

            if (hasError) {
                event.preventDefault();
                showValidationMessage('Please fill out all required fields before submitting.');
                return;
            }

            if (submitInquiryBtn) {
                submitInquiryBtn.disabled = true;
                submitInquiryBtn.textContent = 'Submitting...';
                submitInquiryBtn.classList.add('opacity-70', 'cursor-not-allowed');
            }
        });
    }

    // --- Mortgage Calculator Logic (initialized if present on page) ---
    (function initMortgageCalc(){
        const fmt = (num) => {
            try { return new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 2 }).format(num || 0); } catch(e){ return '₱' + (num||0).toFixed(2); }
        };
        const toNum = (el) => Math.max(0, parseFloat((el.value || '0').replace(/,/g,'')) || 0);

        const tcpEl = document.getElementById('mc_tcp');
        const depModeEl = document.getElementById('mc_deposit_mode');
        const depValEl = document.getElementById('mc_deposit_value');
        const depHint = document.getElementById('mc_deposit_hint');
        const loanEl = document.getElementById('mc_loan_amount');
        const loanHint = document.getElementById('mc_loan_hint');
        const manualLoanEl = document.getElementById('mc_manual_loan');
        const termEl = document.getElementById('mc_term_years');
        const intEl = document.getElementById('mc_interest');
        const financingEl = document.getElementById('mc_financing_type');
        const resultEl = document.getElementById('mc_result');

        if (!tcpEl || !depModeEl || !depValEl || !loanEl || !manualLoanEl || !termEl || !intEl || !resultEl) return;

        const computeDepositAmount = () => {
            const tcp = toNum(tcpEl);
            let depAmt = 0;
            if (depModeEl.value === 'percent') {
                const pct = Math.max(0, Math.min(100, parseFloat(depValEl.value || '0')));
                depAmt = tcp * (pct/100);
            } else {
                depAmt = toNum(depValEl);
            }
            if (depAmt > tcp) depAmt = tcp;
            return depAmt;
        };

        const computeMonthly = (P, annualRate, years) => {
            const r = (annualRate/100) / 12;
            const n = Math.max(1, (years||0) * 12);
            if (r <= 0) return P / n;
            const pow = Math.pow(1 + r, n);
            return P * r * pow / (pow - 1);
        };

        const applyFinancingRules = () => {
            if (!financingEl || !termEl || !intEl) return;
            const type = (financingEl.value || '').toLowerCase();
            let years = parseInt(termEl.value || '20', 10) || 20;
            years = Math.min(30, Math.max(1, years));
            let rate = parseFloat(intEl.value || '0') || 0;

            if (type === 'bank') {
                rate = 8.5;
            } else if (type === 'pagibig') {
                rate = 6.375;
            } else if (type === 'inhouse') {
                if (years >= 2 && years <= 5) {
                    rate = 15;
                } else if (years >= 6 && years <= 30) {
                    rate = 18;
                }
            }
            intEl.value = (Math.round(rate * 1000) / 1000).toFixed(3);
        };

        const recalc = () => {
            const tcp = toNum(tcpEl);
            const depAmt = computeDepositAmount();

            if (!manualLoanEl.checked) {
                const autoLoan = Math.max(0, tcp - depAmt);
                loanEl.value = autoLoan.toFixed(2);
            }

            let loan = toNum(loanEl);
            if (loan > tcp) {
                loan = tcp;
                loanEl.value = tcp.toFixed(2);
            }

            // Apply financing rate rules before computing
            if (financingEl) {
                applyFinancingRules();
            }
            let annual = parseFloat(intEl.value || '0');
            if (isNaN(annual)) annual = 0;

            let years = parseInt(termEl.value || '20', 10) || 20;
            years = Math.min(30, Math.max(1, years));
            const monthly = computeMonthly(loan, annual, years);
            resultEl.textContent = fmt(monthly);

            depHint.textContent = 'Deposit must be ≤ TCP.';
            loanHint.textContent = manualLoanEl.checked ? 'Manual loan amount (≤ TCP).' : 'Auto: Loan = TCP − Deposit. Enable Manual to override (≤ TCP).';
        };

        ['input','change'].forEach(evt => {
            depModeEl.addEventListener(evt, recalc);
            depValEl.addEventListener(evt, recalc);
            loanEl.addEventListener(evt, recalc);
            manualLoanEl.addEventListener(evt, recalc);
            termEl.addEventListener(evt, recalc);
            intEl.addEventListener(evt, recalc);
            if (financingEl) financingEl.addEventListener(evt, recalc);
        });

        recalc();
    })();
});

function setupFileValidation() {
    const fileInputs = [
        'proof_income',
        'proof_billing', 
        'valid_ids',
        'birth_marriage_cert'
    ];
    
    fileInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (!input) return;
        
        // Store valid files when they're selected
        input.addEventListener('change', function() {
            const files = Array.from(this.files);
            const validFiles = [];
            const invalidFiles = [];
            
            files.forEach(file => {
                if (isValidFile(file)) {
                    validFiles.push(file);
                } else {
                    invalidFiles.push(file);
                }
            });
            
            // If there are invalid files, show error and clear only invalid ones
            if (invalidFiles.length > 0) {
                showFileError(this, `Invalid file format. Please upload only PDF, JPG, JPEG, PNG, DOC, or DOCX files.`);
                
                // Create new FileList with only valid files
                if (validFiles.length > 0) {
                    const dt = new DataTransfer();
                    validFiles.forEach(file => dt.items.add(file));
                    this.files = dt.files;
                } else {
                    this.value = ''; // Clear if no valid files
                }
            } else {
                clearFileError(this);
            }
        });
    });
}

function isValidFile(file) {
    const allowedTypes = [
        'application/pdf',
        'image/jpeg',
        'image/jpg', 
        'image/png',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];
    
    const allowedExtensions = ['.pdf', '.jpg', '.jpeg', '.png', '.doc', '.docx'];
    const maxSize = 5 * 1024 * 1024; // 5MB
    
    // Check file size
    if (file.size > maxSize) {
        return false;
    }
    
    // Check MIME type
    if (allowedTypes.includes(file.type)) {
        return true;
    }
    
    // Check file extension as fallback
    const fileName = file.name.toLowerCase();
    return allowedExtensions.some(ext => fileName.endsWith(ext));
}

function showFileError(input, message) {
    // Remove existing error message
    clearFileError(input);
    
    // Add error styling
    input.classList.add('border-red-400');
    
    // Create error message element
    const errorDiv = document.createElement('p');
    errorDiv.className = 'text-red-500 text-xs mt-1 file-error-message';
    errorDiv.textContent = message;
    
    // Insert after the input
    input.parentNode.insertBefore(errorDiv, input.nextSibling);
}

function clearFileError(input) {
    // Remove error styling
    input.classList.remove('border-red-400');
    
    // Remove error message
    const existingError = input.parentNode.querySelector('.file-error-message');
    if (existingError) {
        existingError.remove();
    }
}

function updateDocumentRequirements() {
    const occupationSelect = document.getElementById('occupation_type');
    const noticeDiv = document.getElementById('occupation-notice');
    const requirementsDiv = document.getElementById('occupation-requirements');
    
    if (!occupationSelect || !noticeDiv || !requirementsDiv) return;
    
    const selectedOccupation = occupationSelect.value;
    
    if (!selectedOccupation) {
        noticeDiv.classList.add('hidden');
        return;
    }
    
    // Show the notice
    noticeDiv.classList.remove('hidden');
    
    // Define occupation-specific requirements
    const requirements = {
        'locally_employed': {
            title: 'Locally Employed Requirements',
            items: [
                'Proof of Income & Employment: 1-month updated Payslip and COEC',
                'Proof of billing (Electric, water, mobile, barangay certificate etc)',
                'Two (2) Valid IDs (Company ID + 1 Government issued ID)',
                'Birth Certificate if single, Marriage Certificate if married'
            ]
        },
        'ofw_seaman': {
    title: 'OFW/Seaman Requirements',
    items: [
        'Proof of Income & Employment: Employment/Job Contract or 1-month updated Payslip<br>&nbsp;&nbsp;&nbsp;&nbsp;*Notarized SPA prior to financing processing<br>&nbsp;&nbsp;&nbsp;&nbsp;*6months Remittance (In-House only)',
        'Proof of billing (Electric, water, mobile, barangay certificate, etc)',
        'Two (2) Valid IDs (Passport + 1 Government issued ID)',
        'Birth Certificate if single, Marriage Certificate if married'
    ]
},
        'business_owner': {
            title: 'Business Owner Requirements',
            items: [
                'Proof of Income: ITR and Bank Statement',
                'Proof of billing (Electric, water, mobile, barangay certificate, etc)',
                'Two (2) Valid IDs (2 valid Government issued IDs)',
                'Birth Certificate if single, Marriage Certificate if married'
            ]
        }
    };
    
    const req = requirements[selectedOccupation];
    if (req) {
        requirementsDiv.innerHTML = `
            <h4 class="font-semibold text-blue-800 mb-2">${req.title}</h4>
            <p class="mb-2 text-blue-700">Please prepare the following documents:</p>
            <ul class="list-disc list-inside space-y-1">
                ${req.items.map(item => `<li class="text-blue-700">${item}</li>`).join('')}
            </ul>
        `;
    }
}

// Modal functions
function openModal(modalType) {
    const modal = document.getElementById(modalType + '-modal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
}

function closeModal(modalType) {
    const modal = document.getElementById(modalType + '-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Restore scrolling
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('bg-opacity-50')) {
        const modal = event.target;
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const openModals = document.querySelectorAll('[id$="-modal"]:not(.hidden)');
        openModals.forEach(modal => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        });

        const inquiryAuthModal = document.getElementById('inquiryAuthModal');
        if (inquiryAuthModal && !inquiryAuthModal.classList.contains('hidden')) {
            inquiryAuthModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
});

@guest
document.addEventListener('DOMContentLoaded', function () {
    const shouldOpenAuthModal = {{ ($errors->has('client_login') || $errors->has('password')) ? 'true' : 'false' }};
    if (shouldOpenAuthModal) {
        if (typeof window.openInquiryAuthModal === 'function') {
            window.openInquiryAuthModal({{ $property->id }});
        }
    }
});
@endguest
</script>
