<div id="financing-tab" class="chatbot-tab-content fixed bottom-4 right-4 z-50 w-80 max-w-full transform translate-x-full transition-transform duration-300 shadow-lg rounded-lg bg-white border border-gray-200">
    
    <!-- Header with close button -->
    <div class="flex justify-between items-center px-4 py-2 bg-green-600 text-white rounded-t-lg">
        <h4 class="font-semibold text-sm">Financing Options</h4>
        <button onclick="closeFinancingChatbot()" class="text-white hover:text-gray-200">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Default message -->
    <div class="p-4" id="financing-default">
        <p class="text-gray-700 text-sm">Please select a property to view financing options.</p>
    </div>

    <!-- Property financing details -->
    <div class="p-4 hidden" id="financing-details">
        <h5 class="font-semibold mb-2 text-gray-800" id="property-title"></h5>
        <div class="grid grid-cols-2 gap-2 mb-3 text-gray-700 text-sm">
            <div>Total Contract Price:</div><div class="font-medium" id="tcp-value"></div>
            <div>Reservation Fee:</div><div class="font-medium" id="reservation-fee"></div>
            <div>Net Downpayment:</div><div class="font-medium" id="net-downpayment"></div>
            <div>Loan Amount:</div><div class="font-medium" id="loan-amount"></div>
            <div>Monthly Amortization:</div><div class="font-medium" id="monthly-amortization"></div>
            <div>Required Income:</div><div class="font-medium" id="required-income"></div>
        </div>

        <div class="downpayment-terms mb-3 hidden" id="downpayment-terms-section">
            <h6 class="font-semibold text-sm mb-1">Downpayment Terms:</h6>
            <div id="downpayment-terms-list" class="text-gray-700 text-sm"></div>
        </div>

        <div class="flex space-x-2 mt-2">
            <button onclick="openNegotiationChatbot()" class="negotiate-btn bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">🤝 Negotiate</button>
            <button onclick="openInquiryChatbot()" class="inquire-btn bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">📩 Inquire</button>
        </div>
    </div>
</div>

<script>
    function openFinancingChatbot(propertyId, propertyName) {
        const tab = document.getElementById('financing-tab');
        tab.classList.remove('translate-x-full'); // slide in

        const details = document.getElementById('financing-details');
        const defaultMsg = document.getElementById('financing-default');

        if(details && defaultMsg){
            defaultMsg.classList.add('hidden');
            details.classList.remove('hidden');
            document.getElementById('property-title').textContent = propertyName;

            fetch(`/api/chatbot/properties/${propertyId}/financing`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const d = data.data;
                        document.getElementById("tcp-value").textContent = `₱${Number(d.total_contract_price).toLocaleString()}`;
                        document.getElementById("reservation-fee").textContent = `₱${Number(d.reservation_fee).toLocaleString()}`;
                        document.getElementById("net-downpayment").textContent = `₱${Number(d.net_downpayment).toLocaleString()}`;
                        document.getElementById("loan-amount").textContent = `₱${Number(d.loan_amount).toLocaleString()}`;
                        document.getElementById("monthly-amortization").textContent = `₱${Number(d.monthly_amortization).toLocaleString()}`;
                        document.getElementById("required-income").textContent = `₱${Number(d.required_income).toLocaleString()}`;

                        const termsSection = document.getElementById("downpayment-terms-section");
                        const termsList = document.getElementById("downpayment-terms-list");
                        if(d.downpayment_terms && d.downpayment_terms.length > 0){
                            termsSection.classList.remove("hidden");
                            termsList.innerHTML = "";
                            d.downpayment_terms.forEach(term=>{
                                const div = document.createElement("div");
                                div.textContent = `${term.months} months: ₱${Number(term.amount).toLocaleString()}`;
                                termsList.appendChild(div);
                            });
                        } else {
                            termsSection.classList.add("hidden");
                        }
                    } else {
                        console.error('Failed to load financing data:', data.message);
                    }
                })
                .catch(err=>console.error(err));
        }
    }

    function closeFinancingChatbot(){
        const tab = document.getElementById('financing-tab');
        tab.classList.add('translate-x-full'); // slide out
    }

    function openNegotiationChatbot() {
        // Get current property ID from the financing details
        const propertyTitle = document.getElementById('property-title').textContent;
        // Find property ID from the current context or use a global variable
        if (window.currentPropertyId && window.currentPropertyName) {
            // Open the main chatbot with negotiation
            if (window.CRSChatbot) {
                window.CRSChatbot.open();
                window.CRSChatbot.switchTab('financing');
                // Find and click the property, then negotiate
                setTimeout(() => {
                    const propertyElements = document.querySelectorAll('.crs-chatbot-property-item');
                    propertyElements.forEach(element => {
                        if (element.textContent.includes(window.currentPropertyName)) {
                            element.click();
                            setTimeout(() => {
                                // Trigger negotiate action
                                const negotiateBtn = document.querySelector('[data-action="negotiate_property"]');
                                if (negotiateBtn) negotiateBtn.click();
                            }, 500);
                        }
                    });
                }, 500);
            }
        }
    }

    function openInquiryChatbot() {
        // Get current property ID from the financing details
        if (window.currentPropertyId && window.currentPropertyName) {
            // Open the main chatbot with inquiry
            if (window.CRSChatbot) {
                window.CRSChatbot.open();
                window.CRSChatbot.switchTab('financing');
                // Find and click the property, then inquire
                setTimeout(() => {
                    const propertyElements = document.querySelectorAll('.crs-chatbot-property-item');
                    propertyElements.forEach(element => {
                        if (element.textContent.includes(window.currentPropertyName)) {
                            element.click();
                            setTimeout(() => {
                                // Trigger inquire action
                                const inquireBtn = document.querySelector('[data-action="inquire_property"]');
                                if (inquireBtn) inquireBtn.click();
                            }, 500);
                        }
                    });
                }, 500);
            }
        }
    }
</script>
