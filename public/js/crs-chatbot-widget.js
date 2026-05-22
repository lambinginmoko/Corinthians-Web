    // Moved into class


/**
 * CRS Assistant - Full Featured JavaScript Chatbot Widget
 * Bottom-right widget with all BotMan functionality
 */

console.log('CRS Chatbot Widget script loaded');

class CRSChatbotWidget {
    constructor() {
        this.isOpen = false;
        this.currentTab = null;
        this.selectedProperty = null;
        this.chatHistory = [];
        this.isInitialized = false;
        this.negotiationMode = false;
        this.pendingPropertyFinancing = null;
        this.lastNegotiationMessage = '';
        this.MAX_MESSAGE_LENGTH = 5000;
        this.dialogflowConfig = this.getDialogflowConfig();
        this.dialogflowSessionId = this.getOrCreateDialogflowSessionId();
        this.isLoading = false;
        this.pendingSchedulePayload = null;
        this.lastBotMessageWasHtmlCards = false;
        
        this.init();
    }

    init() {
        this.createWidget();
        this.bindEvents();
        this.loadChatHistory();
        this.renderChatHistory();
        // IMPORTANT: apply any pending schedule even if user never opens chatbot
        this.checkAndApplyPendingSchedule();
        this.restorePendingChatContext();
        this.isInitialized = true;
        console.log('CRSChatbotWidget initialized');
    }

    createWidget() {
        // Wait for document.body to be available
        if (!document.body) {
            console.log('Document body not ready, waiting...');
            setTimeout(() => this.createWidget(), 100);
            return;
        }

        const chatbotHTML = `
            <!-- Chatbot Backdrop -->
            <div id="crs-chatbot-backdrop" class="crs-chatbot-backdrop"></div>
            
            <!-- Chatbot Widget -->
            <div id="crs-chatbot-widget" class="crs-chatbot-widget">
                <div id="crs-chatbot-window" class="crs-chatbot-window">
                    <!-- Header -->
                    <div class="crs-chatbot-header">
                        <div class="crs-chatbot-title">
                            <h3>CRS Assistant</h3>
                            <span class="crs-chatbot-subtitle">Property Bot</span>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <button id="crs-chatbot-clear" class="crs-chatbot-close" title="Clear chat" style="font-size:12px;width:auto;padding:4px 10px;">Clear</button>
                            <button id="crs-chatbot-close" class="crs-chatbot-close" title="Close">×</button>
                        </div>
                    </div>

                    <!-- Chat Messages -->
                    <div id="crs-chatbot-messages" class="crs-chatbot-messages"></div>

                    <!-- Input Area -->
                    <div class="crs-chatbot-input-area">
                        <div id="crs-chatbot-tabs" class="crs-chatbot-tabs">
                            <button class="crs-chatbot-tab active" data-tab="faqs">❓ FAQs</button>
                            <button class="crs-chatbot-tab" data-tab="properties">🏠 Properties</button>
                        </div>
                        <div id="crs-chatbot-input" class="crs-chatbot-input">
                            <textarea id="crs-chatbot-text-input" 
                                      placeholder="Type your message..." 
                                      disabled 
                                      rows="1"
                                      style="resize: none; overflow-y: hidden; min-height: 36px; max-height: 72px; padding: 8px 12px; line-height: 1.4;"></textarea>
                            <button id="crs-chatbot-send" disabled>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 2L9 11L18 2ZM9 11L2 9L18 2L9 11ZM18 2L9 11L18 18L9 11Z" fill="currentColor"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', chatbotHTML);
        this.addStyles();
    }

    addStyles() {
        const styles = `
            <style>
                /* Backdrop */
                .crs-chatbot-backdrop {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100vw;
                    height: 100vh;
                    background: rgba(0, 0, 0, 0.5);
                    backdrop-filter: blur(4px);
                    z-index: 9998;
                    display: none;
                }

                .crs-chatbot-backdrop.open {
                    display: block;
                }

                /* Widget */
                .crs-chatbot-widget {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    width: 90%;
                    max-width: 500px;
                    height: 80%;
                    max-height: 600px;
                    z-index: 9999;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                    display: none;
                    animation: chatbotSlideIn 0.3s ease-out;
                }

                .crs-chatbot-widget.open {
                    display: block;
                }

                @keyframes chatbotSlideIn {
                    from {
                        opacity: 0;
                        transform: translate(-50%, -50%) scale(0.9);
                    }
                    to {
                        opacity: 1;
                        transform: translate(-50%, -50%) scale(1);
                    }
                }

                .crs-chatbot-window {
                    width: 100%;
                    height: 100%;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                    border: 1px solid #e5e7eb;
                }

                .crs-chatbot-header {
                    background: #084F15;
                    color: white;
                    padding: 16px 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-shrink: 0;
                }

                .crs-chatbot-title h3 {
                    margin: 0;
                    font-size: 16px;
                    font-weight: 600;
                }

                .crs-chatbot-subtitle {
                    font-size: 11px;
                    opacity: 0.8;
                }

                .crs-chatbot-close {
                    background: none;
                    border: none;
                    color: white;
                    cursor: pointer;
                    padding: 4px;
                    border-radius: 4px;
                    font-size: 18px;
                    width: 28px;
                    height: 28px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: background-color 0.2s;
                }

                .crs-chatbot-close:hover {
                    background: rgba(255, 255, 255, 0.1);
                }

                .crs-chatbot-messages {
                    flex: 1;
                    padding: 16px;
                    overflow-y: auto;
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                    background: #f8f9fa;
                }

                .crs-chatbot-message {
                    max-width: 85%;
                    padding: 10px 14px;
                    border-radius: 16px;
                    font-size: 13px;
                    line-height: 1.4;
                    word-wrap: break-word;
                }

                .crs-chatbot-message.bot {
                    background: white;
                    color: #333;
                    align-self: flex-start;
                    border-bottom-left-radius: 4px;
                    border: 1px solid #e5e7eb;
                }

                .crs-chatbot-message.user {
                    background: #084F15;
                    color: white;
                    align-self: flex-end;
                    border-bottom-right-radius: 4px;
                }

                .crs-chatbot-message.system {
                    background: #e3f2fd;
                    color: #1976d2;
                    align-self: center;
                    text-align: center;
                    font-size: 11px;
                    padding: 6px 10px;
                    border-radius: 10px;
                }

                .crs-chatbot-message.loading {
                    background: #f1f3f4;
                    color: #6c757d;
                    align-self: flex-start;
                    border-bottom-left-radius: 4px;
                    border: 1px solid #e5e7eb;
                    font-style: italic;
                }

                .crs-chatbot-buttons {
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                    margin-top: 6px;
                }

                .crs-chatbot-button {
                    background: white;
                    border: 1px solid #084F15;
                    color: #084F15;
                    padding: 8px 12px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-size: 12px;
                    font-weight: 500;
                    transition: all 0.2s;
                    text-align: left;
                }

                .crs-chatbot-button:hover {
                    background: #084F15;
                    color: white;
                }

                .crs-chatbot-tabs {
                    display: flex;
                    background: #f1f3f4;
                    border-bottom: 1px solid #e9ecef;
                    flex-shrink: 0;
                }

                .crs-chatbot-tab {
                    flex: 1;
                    padding: 10px 8px;
                    background: none;
                    border: none;
                    cursor: pointer;
                    font-size: 11px;
                    font-weight: 500;
                    color: #6c757d;
                    transition: all 0.2s;
                }

                .crs-chatbot-tab.active {
                    background: white;
                    color: #084F15;
                    border-bottom: 2px solid #084F15;
                }

                .crs-chatbot-input {
                    display: flex;
                    padding: 12px;
                    gap: 6px;
                    flex-shrink: 0;
                    align-items: flex-end;
                    min-height: 60px;
                }

                .crs-chatbot-input textarea,
                .crs-chatbot-input input {
                    flex: 1;
                    padding: 8px 12px;
                    border: 1px solid #e9ecef;
                    border-radius: 20px;
                    font-size: 12px;
                    outline: none;
                    transition: border-color 0.2s;
                    font-family: inherit;
                    width: 100%;
                    box-sizing: border-box;
                }

                .crs-chatbot-input textarea:focus,
                .crs-chatbot-input input:focus {
                    border-color: #084F15;
                }

                .crs-chatbot-input textarea:disabled,
                .crs-chatbot-input input:disabled {
                    background: #f8f9fa;
                    color: #6c757d;
                }

                .crs-chatbot-input button {
                    width: 36px;
                    height: 36px;
                    background: #084F15;
                    border: none;
                    border-radius: 50%;
                    color: white;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.2s;
                    flex-shrink: 0;
                }

                .crs-chatbot-input button:hover:not(:disabled) {
                    background: #065a0f;
                    transform: scale(1.05);
                }

                .crs-chatbot-input button:disabled {
                    background: #e9ecef;
                    color: #6c757d;
                    cursor: not-allowed;
                }

                .crs-chatbot-property-item {
                    background: white;
                    border: 1px solid #e9ecef;
                    border-radius: 6px;
                    padding: 8px;
                    margin: 3px 0;
                    cursor: pointer;
                    transition: all 0.2s;
                }

                .crs-chatbot-property-item:hover {
                    border-color: #084F15;
                    background: #f8fff9;
                }

                .crs-chatbot-property-name {
                    font-weight: 600;
                    color: #084F15;
                    font-size: 12px;
                }

                .crs-chatbot-property-location {
                    font-size: 10px;
                    color: #6c757d;
                    margin-top: 2px;
                }

                .crs-chatbot-faq-item {
                    background: white;
                    border: 1px solid #e9ecef;
                    border-radius: 6px;
                    padding: 8px;
                    margin: 3px 0;
                    cursor: pointer;
                    transition: all 0.2s;
                }

                .crs-chatbot-faq-item:hover {
                    border-color: #084F15;
                    background: #f8fff9;
                }

                .crs-chatbot-faq-question {
                    font-weight: 500;
                    color: #333;
                    font-size: 12px;
                }

                /* Mobile responsiveness */
                @media (max-width: 768px) {
                    .crs-chatbot-widget {
                        top: 0;
                        left: 0;
                        transform: none;
                        width: 100vw;
                        height: 100dvh;
                        max-width: none;
                        max-height: none;
                        animation: none;
                    }

                    .crs-chatbot-window {
                        border-radius: 0;
                        border: none;
                    }

                    .crs-chatbot-messages {
                        padding: 12px;
                    }

                    .crs-chatbot-input {
                        padding: 10px;
                        padding-bottom: calc(10px + env(safe-area-inset-bottom));
                        min-height: 64px;
                    }
                }
            </style>
        `;
        document.head.insertAdjacentHTML('beforeend', styles);
    }

    bindEvents() {
        // Close button
        document.getElementById('crs-chatbot-close').addEventListener('click', () => {
            this.close();
        });

        // Clear chat button
        const clearBtn = document.getElementById('crs-chatbot-clear');
        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.clearHistory();
            });
        }

        // Tab switching (FAQs + Properties)
        document.querySelectorAll('.crs-chatbot-tab').forEach(tab => {
            tab.addEventListener('click', (e) => {
                const tabName = e.target.dataset.tab;
                if (tabName === 'faqs' || tabName === 'properties') {
                    this.switchTab(tabName);
                }
            });
        });

        // Send button and Enter key
        const sendBtn = document.getElementById('crs-chatbot-send');
        const textInput = document.getElementById('crs-chatbot-text-input');

        sendBtn.addEventListener('click', () => {
            this.sendMessage();
        });

        // Auto-resize up to 3 lines, then scroll
        const autoResize = (ta) => {
            ta.style.height = 'auto';
            const max = 72; // 3 lines * 24px approx
            const h = Math.min(ta.scrollHeight, max);
            ta.style.height = h + 'px';
            ta.style.overflowY = ta.scrollHeight > max ? 'auto' : 'hidden';
        };
        textInput.addEventListener('input', () => {
            autoResize(textInput);
            if (!this.negotiationMode) {
                const val = textInput.value.trim();
                // live search debounce
                clearTimeout(this._debounceTimer);
                this._debounceTimer = setTimeout(() => {
                    if (this.currentTab === 'faqs') {
                        this.performFaqSearch(val);
                    }
                }, 300);
            }
        });
        textInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });

        // Click outside to close
        document.addEventListener('click', (e) => {
            const backdrop = document.getElementById('crs-chatbot-backdrop');
            if (backdrop && backdrop.contains(e.target) && this.isOpen) {
                this.close();
            }
        });
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    open() {
        console.log('Opening chatbot...');
        const widget = document.getElementById('crs-chatbot-widget');
        const backdrop = document.getElementById('crs-chatbot-backdrop');
        
        if (!widget || !backdrop) {
            console.error('Widget or backdrop not found!');
            return;
        }
        
        backdrop.classList.add('open');
        widget.classList.add('open');
        this.isOpen = true;

        // Focus input
        setTimeout(() => {
            const input = document.getElementById('crs-chatbot-text-input');
            if (input) {
                input.focus();
            }
        }, 100);

        this.checkAndApplyPendingSchedule();

		// Show financing immediately when launched from property button; otherwise default to FAQs
        if (this.pendingPropertyFinancing && this.pendingPropertyFinancing.id) {
            // Hide tabs to avoid flash
            const tabs = document.getElementById('crs-chatbot-tabs');
            if (tabs) tabs.style.display = 'none';
            // Do not load FAQs; financing will be rendered by caller
		} else {
			this.currentTab = 'faqs';
			this.switchTab('faqs');
		}

		// Set placeholder per tab when opening
		this.updateInputStateForTab();

		// Clean up any negotiation message lingering from other properties
		this.cleanupNegotiationMessageWrapper();
    }

    close() {
        const widget = document.getElementById('crs-chatbot-widget');
        const backdrop = document.getElementById('crs-chatbot-backdrop');
        
        if (widget) widget.classList.remove('open');
        if (backdrop) backdrop.classList.remove('open');
        this.isOpen = false;

        // Clear any injected negotiation UI and reset form state on the current page
        try {
            const inquireForm = document.getElementById('inquire-form');
            if (inquireForm) {
                // Remove injected negotiation wrapper if it exists
                const wrapper = document.getElementById('crs-negotiation-message-wrapper');
                if (wrapper && wrapper.parentNode) {
                    wrapper.parentNode.removeChild(wrapper);
                }
                // Reset type to inquiry
                const typeInput = inquireForm.querySelector('input[name="type"]');
                if (typeInput) typeInput.value = 'inquiry';
                // Remove hidden negotiation_message field
                const hiddenNegotiation = inquireForm.querySelector('input[name="negotiation_message"]');
                if (hiddenNegotiation && hiddenNegotiation.parentNode) {
                    hiddenNegotiation.parentNode.removeChild(hiddenNegotiation);
                }
                // Clear message textarea if still present
                const messageField = document.getElementById('message');
                if (messageField) {
                    messageField.value = '';
                }
            }
        } catch (e) {}

        // Notify backend to clear generic redirect (safe no-op if none)
        try {
            fetch('/api/chatbot/clear-redirect', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            // Also clear local negotiation cache
            try { localStorage.removeItem('crs_negotiation'); } catch (e) {}
        } catch (e) {}
    }

    switchTab(tabName) {
        // Update tab UI
        document.querySelectorAll('.crs-chatbot-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

        this.currentTab = tabName;

		// Clear messages and show tab content
        this.clearMessages();
		this.updateInputStateForTab();

        if (tabName === 'faqs') {
            this.loadFAQs();
        } else if (tabName === 'properties') {
            this.startPropertiesChat();
        }
    }

    async loadFAQs() {
        this.selectedProperty = null;
        
        this.addMessage('bot', '<div><strong>❓ Frequently Asked Questions</strong></div><div style="margin-top:6px">Select a question to see the answer:</div>', { html: true });

        try {
            const q = this.getCurrentQuery();
            const url = q ? `/api/chatbot/faqs?q=${encodeURIComponent(q)}` : '/api/chatbot/faqs';
            const response = await fetch(url);
            const data = await response.json();

            if (data.success && data.data.length > 0) {
                data.data.forEach(faq => {
                    this.addFAQItem(faq);
                });
            } else {
                this.addMessage('bot', 'No FAQs are currently available.');
            }
        } catch (error) {
            console.error('Error loading FAQs:', error);
            this.addMessage('bot', 'Sorry, I couldn\'t load the FAQs. Please try again.');
        }
    }

    async loadPropertiesList() {
        this.clearMessages();
		this.addMessage('bot', '🏠 **Properties**');
        try {
            const q = this.getCurrentQuery();
            const url = q ? `/api/chatbot/properties/financing?q=${encodeURIComponent(q)}` : '/api/chatbot/properties/financing';
            const response = await fetch(url);
            const data = await response.json();
            if (data.success && Array.isArray(data.data) && data.data.length > 0) {
                data.data.forEach(p => this.addPropertyItem(p));
            } else {
                this.addMessage('bot', q ? 'No matching properties found.' : 'No properties are currently available.');
            }
        } catch (err) {
            console.error('Error loading properties:', err);
            this.addMessage('error', 'Sorry, I couldn\'t load the properties. Please try again.');
        }
    }

    startPropertiesChat() {
        this.selectedProperty = null;
        this.clearMessages();
        this.addMessage('bot', 'Hi! I can help you find properties or schedule a visit. Tell me what you are looking for.');
    }

    async loadFinancingOptions() {
        if (this.pendingPropertyFinancing && this.pendingPropertyFinancing.id) {
            try {
                const response = await fetch(`/api/chatbot/properties/${this.pendingPropertyFinancing.id}/financing`);
                const data = await response.json();
                this.clearMessages();
                if (data.success && data.data) {
                    this.selectedProperty = data.data;
                    this.displayFinancingDetails(data.data);
                    // Hide tabs and show prompt for negotiation immediately
                    const tabs = document.getElementById('crs-chatbot-tabs');
                    if (tabs) tabs.style.display = 'none';
                    this.startNegotiationInline();
                } else {
                    if (!this.selectedProperty) {
                        this.selectedProperty = { id: this.pendingPropertyFinancing.id };
                    }
                    this.displayFinancingDetails({});
                }
            } catch (error) {
                console.error('Error loading financing options (direct):', error);
                if (!this.selectedProperty) {
                    this.selectedProperty = { id: this.pendingPropertyFinancing.id };
                }
                this.displayFinancingDetails({});
            } finally {
                this.pendingPropertyFinancing = null;
            }
            return;
        }

        if (this.selectedProperty) {
            try {
                const response = await fetch(`/api/chatbot/properties/${this.selectedProperty.id}/financing`);
                const data = await response.json();
                if (data.success && data.data) {
                    this.selectedProperty = data.data;
                    this.displayFinancingDetails(data.data);
        } else {
                    this.displayFinancingDetails({});
                }
            } catch (error) {
                console.error('Error loading financing details for selected property:', error);
                this.displayFinancingDetails({});
            }
        } else {
            // If no selected/pending property, delegate to properties list tab
            this.loadPropertiesList();
        }
    }

    addFAQItem(faq) {
        const faqElement = document.createElement('div');
        faqElement.className = 'crs-chatbot-faq-item';
        faqElement.innerHTML = `
            <div class="crs-chatbot-faq-question">${faq.question}</div>
        `;

        faqElement.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.showFAQAnswer(faq);
        });

        document.getElementById('crs-chatbot-messages').appendChild(faqElement);
    }

    addPropertyItem(property) {
        const propertyElement = document.createElement('div');
        propertyElement.className = 'crs-chatbot-property-item';
        const computedLocation = (property.subdivision_name && String(property.subdivision_name).trim())
            || [property.location_barangay, property.location_city].filter(Boolean).join(', ')
            || (property.address && String(property.address).trim())
            || 'Location Not Available';

        propertyElement.innerHTML = `
            <div class="crs-chatbot-property-name">${property.house_model_name || 'Property Name Not Available'}</div>
            <div class="crs-chatbot-property-location">${computedLocation}</div>
        `;

        propertyElement.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            // Immediately redirect to property page
            try {
                window.location.href = `/properties/${property.id}`;
            } catch (err) {
                this.addMessage('error', 'Could not open the property page.');
            }
        });

        document.getElementById('crs-chatbot-messages').appendChild(propertyElement);
    }

    showFAQAnswer(faq) {
        this.clearMessages();
        const q = (faq.question ?? '').toString();
        const a = (faq.answer ?? '').toString();
        const html = `
            <div><strong>Q.</strong> ${this.escapeHTML(q)}</div>
            <div style="margin-top:6px"><strong>A.</strong> ${this.escapeHTML(a)}</div>
        `;
        this.addMessage('bot', html, { html: true });
        // Remove financing options button from FAQ answers
        this.addButtons([
            { text: '❓ Back to FAQs', action: 'switch_to_faqs' }
        ]);
    }

    async showPropertyFinancing(property) {
        this.selectedProperty = property;
        this.clearMessages();

        try {
            const response = await fetch(`/api/chatbot/properties/${property.id}/financing`);
            const data = await response.json();

            if (data.success && data.data) {
                this.displayFinancingDetails(data.data);
            } else {
                this.displayFinancingDetails({});
            }
        } catch (error) {
            console.error('Error loading financing details:', error);
            this.addMessage('bot', 'Sorry, I couldn\'t load the cost breakdown. Please try again.');
        }
    }

    displayFinancingDetails(property) {
        if (!property || Object.keys(property).length === 0 || (
            !property.total_contract_price &&
            !property.reservation_fee &&
            !property.net_downpayment &&
            !property.loan_amount &&
            !property.monthly_amortization &&
            !property.required_income
        )) {
            this.addMessage('bot', 'No financing options available.');
            // Do not render navigation buttons when no financing options are available
            return;
        }

        const lines = [];
        lines.push(`<div><strong>Cost Breakdown for ${this.escapeHTML(property.house_model_name || 'Property')}</strong></div>`);
        if (property.total_contract_price) {
            lines.push(`<div>Total Contract Price: ${this.formatCurrency(property.total_contract_price)}</div>`);
        }
        if (property.reservation_fee) {
            lines.push(`<div>Reservation Fee: ${this.formatCurrency(property.reservation_fee)}</div>`);
        }
        if (property.net_downpayment) {
            lines.push(`<div>Net Downpayment: ${this.formatCurrency(property.net_downpayment)}</div>`);
        }
        // downpayment_terms removed
        if (property.loan_amount) {
            lines.push(`<div>Loan Amount: ${this.formatCurrency(property.loan_amount)}</div>`);
        }
        if (property.monthly_amortization) {
            lines.push(`<div>Monthly Amortization: ${this.formatCurrency(property.monthly_amortization)}</div>`);
        }
        if (property.required_income) {
            lines.push(`<div>Required Income: ${this.formatCurrency(property.required_income)}</div>`);
        }

        const html = lines.join('');
        this.addMessage('bot', html, { html: true });
        // When launched from property page (pendingPropertyFinancing previously set), hide FAQs/back buttons; negotiation starts inline
        if (!this.pendingPropertyFinancing) {
            this.addButtons([
                { text: '📝 Inquire / 🤝 Negotiate', action: 'negotiate_property' },
                { text: '❓ FAQs', action: 'switch_to_faqs' }
            ]);
        }
    }

    async handleAction(action) {
        switch (action) {
            case 'switch_to_faqs':
                this.switchTab('faqs');
                break;
            case 'negotiate_property':
                if (this.selectedProperty) {
                    this.startNegotiation();
                } else {
                    this.addMessage('bot', 'Please select a property first.');
                }
                break;
            case 'confirm_schedule_booking':
                this.confirmScheduleBooking();
                break;
        }
    }

    startNegotiation() {
        this.clearMessages();
        // Show negotiation prompts when financing options are available
        this.addMessage('bot', '📝 **Inquire / 🤝 Negotiate**\n\nPlease describe your message or negotiation proposal (price, terms, etc.). Max 5,000 characters.');

        const textInput = document.getElementById('crs-chatbot-text-input');
        const sendBtn = document.getElementById('crs-chatbot-send');
        
        textInput.disabled = false;
        sendBtn.disabled = false;
        // Keep concise placeholder to avoid repetition
        textInput.placeholder = 'Type your message... (max 5,000 characters)';
        textInput.focus();

        this.negotiationMode = true;
    }

    startNegotiationInline() {
        const textInput = document.getElementById('crs-chatbot-text-input');
        const sendBtn = document.getElementById('crs-chatbot-send');
        // Show inline prompts when financing options are available
        this.addMessage('bot', 'Would you like to adjust terms?');
        this.addMessage('bot', '📝 **Inquire / 🤝 Negotiate**\n\nPlease describe your message or negotiation proposal (price, terms, etc.). Max 5,000 characters.');
        if (textInput && sendBtn) {
            textInput.disabled = false;
            sendBtn.disabled = false;
            // Keep concise placeholder to avoid repetition
            textInput.placeholder = 'Type your message... (max 5,000 characters)';
            textInput.focus();
        }
        this.negotiationMode = true;
    }

    async handleInquiry() {
        if (!this.selectedProperty) return;

        try {
            const response = await fetch(`/api/chatbot/inquire/${this.selectedProperty.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success) {
                const currentUrl = window.location.href;
                const targetUrl = data.redirect_url;
                const isOnSamePropertyPage = currentUrl.includes(`/properties/${this.selectedProperty.id}`) || 
                                           (targetUrl && currentUrl === targetUrl.split('?')[0]);

                if (isOnSamePropertyPage) {
                    this.addMessage('bot', `📝 **Inquiry for ${this.selectedProperty.house_model_name}**\n\nYour inquiry form is being prepared...`);
                    this.close();
                    
                    setTimeout(() => {
                        this.triggerInquiryAutofill();
                    }, 300);
                } else {
                    this.addMessage('bot', `📝 **Inquiry for ${this.selectedProperty.house_model_name}**\n\nTo complete your inquiry:\n• Click 'View Details' for ${this.selectedProperty.house_model_name} on the properties list\n• Or refresh this page if you're already on the property page\n• The inquiry form will be highlighted and ready`);
                    this.close();
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                    }, 300);
                }
            } else {
                this.addMessage('bot', 'Sorry, I couldn\'t process your inquiry. Please try again.');
            }
        } catch (error) {
            console.error('Error handling inquiry:', error);
            this.addMessage('bot', 'Sorry, I couldn\'t process your inquiry. Please try again.');
        }
    }

    triggerInquiryAutofill() {
        try {
            const inquireForm = document.getElementById('inquire-form');
            if (inquireForm) {
                // Only prepare placement if on the same property page as stored negotiation (if any)
                const currentPropertyId = this.getCurrentPropertyId();
                const stored = this.getStoredNegotiation();
                if (stored && currentPropertyId && String(stored.propertyId) !== String(currentPropertyId)) {
                    this.cleanupNegotiationMessageWrapper();
                }
                inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                inquireForm.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');

				// Ensure message field exists and is placed below phone input
				let messageField = document.getElementById('message');
				let wrapper = messageField ? messageField.closest('#crs-negotiation-message-wrapper') : null;
				if (!wrapper) {
					wrapper = document.createElement('div');
					wrapper.id = 'crs-negotiation-message-wrapper';
					wrapper.className = 'mt-3';
                    if (currentPropertyId) wrapper.setAttribute('data-property-id', String(currentPropertyId));
					const label = document.createElement('label');
					label.htmlFor = 'message';
					label.className = 'block text-sm font-semibold';
					label.textContent = 'Message';
					messageField = document.createElement('textarea');
					messageField.name = 'message';
					messageField.id = 'message';
					messageField.rows = 3;
					messageField.className = 'w-full form-input resize-none';
					wrapper.appendChild(label);
					wrapper.appendChild(messageField);
				}

				// Place after phone field
				const phoneInput = this.findPhoneInput(inquireForm);
				const anchorContainer = phoneInput ? this.findFieldContainer(phoneInput) : null;
				if (anchorContainer && anchorContainer.parentNode) {
					if (wrapper.parentNode !== anchorContainer.parentNode || wrapper.previousSibling !== anchorContainer) {
						anchorContainer.parentNode.insertBefore(wrapper, anchorContainer.nextSibling);
					}
				} else if (!wrapper.parentNode) {
					inquireForm.insertBefore(wrapper, inquireForm.firstChild.nextSibling);
				}

				setTimeout(() => {
					inquireForm.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
				}, 3000);
			}
        } catch (error) {
            console.error('Error triggering inquiry autofill:', error);
        }
    }

    async sendMessage() {
        const textInput = document.getElementById('crs-chatbot-text-input');
        const message = textInput.value.trim();

        if (!message) return;

        // In negotiation mode, treat as negotiation; otherwise, treat as search query for current tab
        if (this.negotiationMode) {
            this.addMessage('user', message);
            textInput.value = '';
            await this.handleNegotiation(message);
            return;
        }

        const query = message;
        textInput.value = '';
        if (this.currentTab === 'faqs') {
            await this.performFaqSearch(query);
        } else if (this.currentTab === 'properties') {
            this.addMessage('user', query);
            await this.sendDialogflowMessage(query);
        } else {
            this.addMessage('bot', 'Please choose FAQs or Properties.');
        }
    }

    getCurrentQuery() {
        try {
            const input = document.getElementById('crs-chatbot-text-input');
            return (input && !this.negotiationMode) ? input.getAttribute('data-last-query') || '' : '';
        } catch (e) { return ''; }
    }

    setCurrentQuery(q) {
        const input = document.getElementById('crs-chatbot-text-input');
        if (input) input.setAttribute('data-last-query', q || '');
    }

    async performFaqSearch(q) {
        this.setCurrentQuery(q);
        this.clearMessages();
        this.addMessage('system', q ? `Searching FAQs for: "${this.escapeHTML(q)}"` : 'Showing FAQs');
        await this.loadFAQs();
    }

    async performPropertySearch(q) {
        this.setCurrentQuery(q);
        await this.sendDialogflowMessage(q);
    }

    getDialogflowConfig() {
        const config = window.CRSDialogflowConfig || {};

        return {
            sessionId: config.sessionId || '',
            languageCode: config.languageCode || 'en',
            proxyUrl: config.proxyUrl || '/api/dialogflow/detect-intent',
            app: config.app || {}
        };
    }

    getOrCreateDialogflowSessionId() {
        if (this.dialogflowConfig && this.dialogflowConfig.sessionId) {
            return this.dialogflowConfig.sessionId;
        }

        try {
            const existing = sessionStorage.getItem('crs_dialogflow_session_id');
            if (existing) {
                return existing;
            }

            const generated = `crs-${Date.now()}-${Math.random().toString(36).slice(2, 10)}`;
            sessionStorage.setItem('crs_dialogflow_session_id', generated);
            return generated;
        } catch (error) {
            return `crs-${Date.now()}`;
        }
    }

    getDialogflowDetectIntentUrl() {
        return this.dialogflowConfig.proxyUrl || '/api/dialogflow/detect-intent';
    }

    async sendDialogflowMessage(message) {
        const detectIntentUrl = this.getDialogflowDetectIntentUrl();
        if (!detectIntentUrl) {
            this.addMessage('bot', 'Dialogflow proxy endpoint is not configured.');
            return;
        }

        this.showLoadingIndicator();

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const headers = {
                'Content-Type': 'application/json'
            };
            if (csrf) {
                headers['X-CSRF-TOKEN'] = csrf;
            }

            const response = await fetch(detectIntentUrl, {
                method: 'POST',
                headers,
                body: JSON.stringify({
                    message: message,
                    session_id: this.dialogflowSessionId
                })
            });

            let data = {};
            try {
                data = await response.json();
            } catch (parseError) {
                data = {};
            }

            if (!response.ok) {
                const backendMessage = data?.error?.message || data?.message || `Dialogflow request failed with status ${response.status}`;
                const userMessage = data?.fulfillmentText || 'Could not reach property assistant. Please try again.';
                console.error('Dialogflow proxy error:', backendMessage, data?.error || {});
                this.addMessage('bot', userMessage);
                return;
            }

            console.log('Dialogflow raw response:', JSON.stringify(data));

            const intent = data?.intent || '';
            const fulfillmentText = (data && data.fulfillmentText)
                ? data.fulfillmentText
                : null;
            
            // For property_search, the response comes via payload/webhook action
            if (intent === 'property_search') {
                const payload = Array.isArray(data.payload) ? null : data.payload;
                if (payload && payload.action === 'search') {
                    this.applyDialogflowWebhookAction(data);
                    return; // applySearchFilters handles the rest
                }
                // Webhook didn't return useful payload — show a follow-up prompt
                this.addMessage('bot', fulfillmentText || 'Let me search for properties. What location or budget are you looking for?');
            } else {
                this.addMessage('bot', fulfillmentText || 'I could not understand that. Please try again.');
            }
            
            this.applyDialogflowWebhookAction(data);
        } catch (error) {
            console.error('Dialogflow detectIntent error:', error);
            this.addMessage('bot', 'Sorry, I could not reach the property assistant right now. Please try again.');
        } finally {
            this.hideLoadingIndicator();
        }
    }

    applyDialogflowWebhookAction(data) {
        const payload = this.extractWebhookPayload(data);
        if (!payload || !payload.action) {
            return;
        }

        if (payload.action === 'search') {
            const ids = payload.property_ids;
            if (Array.isArray(ids) && ids.length > 0) {
                const intro = (data && data.fulfillmentText) ? String(data.fulfillmentText) : 'Here are some properties:';
                this.renderPropertyCardsFromIds(ids, intro);
            } else {
                // If webhook didn't return IDs, fall back to text only
                const fallback = (data && data.fulfillmentText) ? String(data.fulfillmentText) : 'Let me know your preferred location or budget.';
                this.addMessage('bot', fallback);
            }
            return;
        }

        if (payload.action === 'redirect') {
            this.handleRedirectAction(payload);
            return;
        }

        // Legacy compatibility (older webhook)
        if (payload.action === 'schedule') {
            this.applyScheduleFields(payload.schedule || {});
        }
    }

    async renderPropertyCardsFromIds(propertyIds, introText) {
        try {
            const ids = (Array.isArray(propertyIds) ? propertyIds : [])
                .map((v) => parseInt(v, 10))
                .filter((v) => Number.isFinite(v) && v > 0);

            if (!ids.length) {
                this.addMessage('bot', introText || 'Here are some properties:');
                return;
            }

            const response = await fetch(`/api/chatbot/properties?ids=${encodeURIComponent(ids.join(','))}`);
            const data = await response.json();
            const items = (data && data.success && Array.isArray(data.data)) ? data.data : [];

            const html = this.buildPropertyCardsHtml(items, introText || 'Here are some properties:');
            this.addMessage('bot', html, { html: true, cards: items, intro: introText || '' });
        } catch (e) {
            console.error('Error rendering property cards:', e);
            this.addMessage('bot', introText || 'Here are some properties:');
        }
    }

    buildPropertyCardsHtml(items, introText) {
        const safeIntro = this.escapeHTML(introText || '');
        const cards = (Array.isArray(items) ? items : []).map((p) => {
            const id = (p && p.id) ? String(p.id) : '';
            const name = this.escapeHTML((p && p.house_model_name) ? String(p.house_model_name) : 'Property');
            const subdivision = this.escapeHTML((p && p.subdivision_name) ? String(p.subdivision_name) : '');
            const location = this.escapeHTML((p && p.location) ? String(p.location) : '');
            const price = (p && p.price !== null && p.price !== undefined && p.price !== '')
                ? this.formatCurrency(p.price)
                : '';
            const imageUrl = (p && p.image_url) ? String(p.image_url) : '';
            const imgTag = imageUrl
                ? `<img src="${this.escapeHTML(imageUrl)}" alt="${name}" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;background:#f3f4f6;" />`
                : `<div style="width:72px;height:72px;border-radius:10px;border:1px solid #e5e7eb;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#6b7280;font-size:11px;">No image</div>`;

            const meta = [subdivision, location].filter(Boolean).join(' • ');

            return `
                <div style="display:flex;gap:10px;padding:10px;border:1px solid #e5e7eb;border-radius:12px;background:#fff;margin-top:8px;">
                    ${imgTag}
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;color:#084F15;font-size:13px;line-height:1.2;">${name}</div>
                        ${meta ? `<div style="color:#6b7280;font-size:11px;margin-top:3px;line-height:1.2;">${meta}</div>` : ''}
                        ${price ? `<div style="color:#111827;font-size:12px;margin-top:6px;font-weight:600;">${this.escapeHTML(price)}</div>` : ''}
                        ${id ? `<div style="margin-top:8px;"><a href="/properties/${encodeURIComponent(id)}" style="display:inline-block;background:#084F15;color:#fff;text-decoration:none;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:600;">View Property</a></div>` : ''}
                    </div>
                </div>
            `;
        }).join('');

        if (!cards) {
            return `<div>${safeIntro}</div><div style="margin-top:6px;color:#6b7280;font-size:12px;">No properties found.</div>`;
        }

        return `<div>${safeIntro}</div>${cards}`;
    }

    handleRedirectAction(payload) {
        try {
            const url = (payload && payload.url) ? String(payload.url) : '';
            const date = (payload && payload.schedule_date) ? String(payload.schedule_date) : '';
            const time = (payload && payload.schedule_time) ? String(payload.schedule_time) : '';

            if (!url) return;

            const target = new URL(url, window.location.origin);
            if (date) target.searchParams.set('schedule_date', date);
            if (time) target.searchParams.set('schedule_time', time);

            // Persist schedule so it can auto-fill on ANY property details page later.
            if (date && time) {
                try {
                    localStorage.setItem('crs_pending_schedule', JSON.stringify({
                        date,
                        time,
                        timestamp: Date.now()
                    }));
                } catch (e) {}
            }

            const isLoggedIn = this.isUserLoggedIn();
            if (!isLoggedIn) {
                const intended = target.pathname + (target.search || '');
                window.location.href = `/login?intended=${encodeURIComponent(intended)}`;
                return;
            }

            window.location.href = target.toString();
        } catch (e) {
            console.error('Redirect action failed:', e);
        }
    }

    checkAndApplyPendingSchedule() {
        try {
            const raw = sessionStorage.getItem('crs_pending_schedule') || localStorage.getItem('crs_pending_schedule');
            if (!raw) return;

            const schedule = JSON.parse(raw);
            if (!schedule || !schedule.date || !schedule.time) return;

            // Only auto-fill on property details pages
            const isPropertyPage = /^\/properties\/\d+/.test(window.location.pathname);
            if (!isPropertyPage) return;

            // Keep it valid for 24 hours
            const age = Date.now() - (schedule.timestamp || 0);
            if (age > 24 * 60 * 60 * 1000) {
                try { sessionStorage.removeItem('crs_pending_schedule'); } catch (e) {}
                try { localStorage.removeItem('crs_pending_schedule'); } catch (e) {}
                return;
            }

            this.autoFillScheduleOnPage(schedule.date, schedule.time);

            // Clear the session copy (localStorage stays so it can apply again on other properties)
            try { sessionStorage.removeItem('crs_pending_schedule'); } catch (e) {}
        } catch (error) {
            console.warn('Could not apply pending schedule:', error);
        }
    }

    isUserLoggedIn() {
        try {
            const meta = document.querySelector('meta[name="auth-user"]');
            const raw = meta ? (meta.getAttribute('content') || '') : '';
            const id = parseInt(String(raw), 10);
            return Number.isFinite(id) && id > 0;
        } catch (e) {
            return false;
        }
    }

    extractWebhookPayload(data) {
        if (!data) {
            return null;
        }

        if (data.payload && typeof data.payload === 'object') {
            return data.payload;
        }

        return null;
    }

    applySearchFilters(filters) {
        const searchForm = document.querySelector('form[action*="properties/search"]');
        if (!searchForm) {
            return;
        }

        const locationInput = document.getElementById('location');
        const minPriceInput = document.getElementById('min_price');
        const maxPriceInput = document.getElementById('max_price');

        if (locationInput && filters.location) {
            locationInput.value = filters.location;
        }
        if (minPriceInput && filters.price_min !== null && filters.price_min !== undefined) {
            minPriceInput.value = String(filters.price_min);
        }
        if (maxPriceInput && filters.price_max !== null && filters.price_max !== undefined) {
            maxPriceInput.value = String(filters.price_max);
        }

        this.applySubdivisionSelection(filters.subdivision);
        searchForm.submit();
    }

    applySubdivisionSelection(subdivisionText) {
        if (!subdivisionText) {
            return;
        }

        const subdivisionInput = document.getElementById('subdivision_id');
        const selectedText = document.getElementById('selected-subdivision-text');
        const options = Array.from(document.querySelectorAll('.cs-option'));
        if (!subdivisionInput || !options.length) {
            return;
        }

        const normalized = String(subdivisionText).trim().toLowerCase();
        const match = options.find((option) => {
            const optionText = (option.textContent || '').trim().toLowerCase();
            return optionText.includes(normalized) || normalized.includes(optionText);
        });

        if (!match) {
            return;
        }

        subdivisionInput.value = match.dataset.value || '';
        options.forEach((option) => {
            option.setAttribute('aria-selected', option === match ? 'true' : 'false');
        });
        if (selectedText) {
            selectedText.textContent = (match.textContent || '').trim();
        }

        const locationInput = document.getElementById('location');
        if (locationInput && match.dataset.location) {
            locationInput.value = match.dataset.location;
        }
    }

    applyScheduleFields(schedule) {
        const date = schedule.date || null;
        const time = schedule.time || null;

        if (!date || !time) {
            return;
        }

        this.pendingSchedulePayload = { date, time, datetime: schedule.datetime || null };

        // Try to auto-fill immediately if on a property page
        const filled = this.autoFillScheduleOnPage(date, time);
        
        if (!filled) {
            // Store for later when user navigates to a property page
            try {
                sessionStorage.setItem('crs_pending_schedule', JSON.stringify({
                    date: date,
                    time: time,
                    timestamp: Date.now()
                }));
            } catch (e) {}
            
            this.addMessage('bot', '✅ Your preferred schedule has been saved. When you view a property, the date and time will be filled in automatically.');
        }
    }
    autoFillScheduleOnPage(date, time) {
        try {
            const dateInput = document.getElementById('viewing_date');
            const timeInput = document.getElementById('viewing_time');
            
            if (!dateInput || !timeInput) {
                return false;
            }
            
            // Fill in the date
            dateInput.value = date;
            dateInput.dispatchEvent(new Event('change', { bubbles: true }));
            dateInput.dispatchEvent(new Event('input', { bubbles: true }));
            
            // Fill in the time
            timeInput.value = time.slice(0, 5);
            timeInput.dispatchEvent(new Event('change', { bubbles: true }));
            timeInput.dispatchEvent(new Event('input', { bubbles: true }));
            
            // Open schedule dropdown
            const scheduleDropdown = document.getElementById('schedule-dropdown');
            if (scheduleDropdown && scheduleDropdown.classList.contains('hidden')) {
                scheduleDropdown.classList.remove('hidden');
            }
            
            const scheduleIcon = document.getElementById('schedule-toggle-icon');
            if (scheduleIcon) {
                scheduleIcon.classList.add('rotate-180');
            }
            
            // Find the schedule section and scroll to it
            const scheduleSection = dateInput.closest('div');
            if (scheduleSection) {
                scheduleSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Add highlight effect
                scheduleSection.style.transition = 'all 0.3s ease';
                scheduleSection.style.boxShadow = '0 0 0 3px rgba(8, 79, 21, 0.3)';
                scheduleSection.style.borderRadius = '8px';
                
                setTimeout(() => {
                    scheduleSection.style.boxShadow = '';
                }, 3000);
            }
            
            // Show notification
            const formattedDate = new Date(date + 'T00:00:00').toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            const formattedTime = new Date('2000-01-01T' + time).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            
            // Add a floating notification
            const notif = document.createElement('div');
            notif.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: #084F15;
                color: white;
                padding: 12px 20px;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                z-index: 10000;
                font-size: 14px;
                animation: slideUp 0.3s ease-out;
                max-width: 320px;
            `;
            notif.innerHTML = `
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="font-size:20px;">📅</span>
                    <div>
                        <div style="font-weight:600;">Schedule Pre-filled!</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:2px;">
                            ${formattedDate} at ${formattedTime}
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(notif);
            
            setTimeout(() => {
                notif.style.animation = 'slideDown 0.3s ease-in';
                setTimeout(() => notif.remove(), 300);
            }, 5000);
            
            // Add animation styles if not already present
            if (!document.getElementById('crs-notif-styles')) {
                const style = document.createElement('style');
                style.id = 'crs-notif-styles';
                style.textContent = `
                    @keyframes slideUp {
                        from { opacity: 0; transform: translateY(20px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    @keyframes slideDown {
                        from { opacity: 1; transform: translateY(0); }
                        to { opacity: 0; transform: translateY(20px); }
                    }
                `;
                document.head.appendChild(style);
            }
            
            return true;
        } catch (error) {
            console.warn('Could not auto-fill schedule:', error);
            return false;
        }
    }

    openScheduleDropdown() {
        const scheduleDropdown = document.getElementById('schedule-dropdown');
        const scheduleIcon = document.getElementById('schedule-toggle-icon');
        if (scheduleDropdown && scheduleDropdown.classList.contains('hidden')) {
            scheduleDropdown.classList.remove('hidden');
        }
        if (scheduleIcon) {
            scheduleIcon.classList.add('rotate-180');
        }
    }

    confirmScheduleBooking() {
        const appContext = (this.dialogflowConfig && this.dialogflowConfig.app) || {};
        const isAuthenticated = !!appContext.isAuthenticated;
        const loginUrl = appContext.loginUrl || '/login';

        if (!isAuthenticated) {
            this.persistPendingChatContext();
            const redirectUrl = encodeURIComponent(window.location.href);
            window.location.href = `${loginUrl}?redirect=${redirectUrl}`;
            return;
        }

        const inquiryForm = document.getElementById('property-inquiry-form');
        if (!inquiryForm) {
            this.addMessage('bot', 'Please open a property details page to complete the booking form.');
            return;
        }

        inquiryForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        inquiryForm.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
        setTimeout(() => inquiryForm.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50'), 2000);
        this.addMessage('bot', 'Your schedule was filled in. Please complete the remaining required fields, then submit your inquiry.');
        this.clearPendingChatContext();
    }

    persistPendingChatContext() {
        try {
            if (!this.pendingSchedulePayload) return;
            sessionStorage.setItem('chatbot_schedule', JSON.stringify({
                date: this.pendingSchedulePayload.date,
                time: this.pendingSchedulePayload.time,
                datetime: this.pendingSchedulePayload.datetime || null,
                sessionId: this.dialogflowSessionId,
                savedAt: Date.now()
            }));
        } catch (error) {
            console.warn('Could not persist pending chatbot context:', error);
        }
    }

    restorePendingChatContext() {
        this.checkAndApplyPendingSchedule();
        try {
            const raw = sessionStorage.getItem('chatbot_schedule');
            if (!raw) {
                return;
            }
            const context = JSON.parse(raw);
            if (!context || !context.date || !context.time) {
                return;
            }

            this.pendingSchedulePayload = {
                date: context.date,
                time: context.time,
                datetime: context.datetime || null
            };
            this.applyScheduleFields(this.pendingSchedulePayload);
            this.clearPendingChatContext();

            const inquiryForm = document.getElementById('property-inquiry-form');
            if (inquiryForm) {
                inquiryForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } catch (error) {
            console.warn('Could not restore pending chatbot context:', error);
        }
    }

    clearPendingChatContext() {
        try {
            sessionStorage.removeItem('chatbot_schedule');
        } catch (error) {
            console.warn('Could not clear pending chatbot context:', error);
        }
    }

    showLoadingIndicator() {
        if (this.isLoading) {
            return;
        }

        this.isLoading = true;
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        if (!messagesContainer) {
            return;
        }

        const loadingElement = document.createElement('div');
        loadingElement.id = 'crs-chatbot-loading';
        loadingElement.className = 'crs-chatbot-message loading';
        loadingElement.textContent = 'Typing...';
        messagesContainer.appendChild(loadingElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    hideLoadingIndicator() {
        this.isLoading = false;
        const loadingElement = document.getElementById('crs-chatbot-loading');
        if (loadingElement && loadingElement.parentNode) {
            loadingElement.parentNode.removeChild(loadingElement);
        }
    }

    updateInputStateForTab() {
        const textInput = document.getElementById('crs-chatbot-text-input');
        const sendBtn = document.getElementById('crs-chatbot-send');
        if (!textInput || !sendBtn) return;

        if (this.pendingPropertyFinancing && this.pendingPropertyFinancing.id) {
            // Financing view: keep original placeholder during negotiation flow
            textInput.disabled = false;
            sendBtn.disabled = false;
            textInput.placeholder = 'Type your message... (max 5000 characters)';
            return;
        }

        if (this.currentTab === 'faqs') {
            textInput.disabled = false;
            sendBtn.disabled = false;
            textInput.placeholder = 'Search about FAQs';
        } else if (this.currentTab === 'properties') {
            textInput.disabled = false;
            sendBtn.disabled = false;
            textInput.placeholder = 'Ask about properties or schedule a visit';
        } else {
            textInput.disabled = true;
            sendBtn.disabled = true;
            textInput.placeholder = 'Type your message...';
        }
    }

    async handleNegotiation(message) {
        if (!this.selectedProperty) return;

        // Client-side length validation
        if (!message || message.trim() === '') {
            this.addMessage('error', 'Please enter a negotiation message.');
            return;
        }
        if (message.length > this.MAX_MESSAGE_LENGTH) {
            this.addMessage('error', `Message is too long. Please limit to ${this.MAX_MESSAGE_LENGTH.toLocaleString()} characters or less.`);
            return;
        }

        try {
            const response = await fetch(`/api/chatbot/negotiate/${this.selectedProperty.id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();

            if (data.success) {
                const currentUrl = window.location.href;
                const targetUrl = data.redirect_url;
                const isOnSamePropertyPage = currentUrl.includes(`/properties/${this.selectedProperty.id}`) || 
                                           (targetUrl && currentUrl === targetUrl.split('?')[0]);

                if (isOnSamePropertyPage) {
                    this.addMessage('bot', `🤝 **Negotiation Ready**\n\nYour negotiation proposal: "${message}"\n\nYour negotiation message is being prepared in the form...`);
                this.negotiationMode = false;
                this.disableInput();
                    this.close();
                    
                    // Directly trigger autofill without navigation
                setTimeout(() => {
                        this.triggerNegotiationAutofill(message);
                    }, 300);
                } else {
                    this.addMessage('bot', `🤝 **Negotiation Ready**\n\nYour negotiation proposal: "${message}"\n\nTo complete your negotiation:\n• Click 'View Details' for ${this.selectedProperty.house_model_name} on the properties list\n• Or refresh this page if you're already on the property page\n• Your negotiation message will be pre-filled in the form`);
                    this.negotiationMode = false;
                    this.disableInput();
                    this.close();
                    
                    // Store message only when navigating to a different page
                    try {
                        localStorage.setItem('crs_negotiation', JSON.stringify({
                            propertyId: this.selectedProperty.id,
                            message: message,
                            ts: Date.now()
                        }));
                    } catch (e) {}
                    
                    setTimeout(() => {
                        const beforeUrl = window.location.href;
                        // Build a reliable target URL for the same property
                        let base = data.redirect_url;
                        if (!base || typeof base !== 'string' || base.trim() === '') {
                            // Fallback to canonical property path
                            base = `/properties/${this.selectedProperty.id}`;
                        }
                        // If negotiation flag is not already present, add it to ensure property page injects from localStorage
                        const hasNegotiationFlag = /[?&]negotiation(=|&|$)/.test(base);
                        const target = base + (hasNegotiationFlag ? '' : (base.includes('?') ? '&' : '?') + 'negotiation=1') + '&ts=' + Date.now();
                        window.location.href = target;
                    }, 300);
                }
            } else {
                const msg = (data && data.message) ? data.message : 'Sorry, I couldn\'t process your negotiation. Please try again.';
                this.addMessage('error', msg);
            }
        } catch (error) {
            console.error('Error handling negotiation:', error);
            this.addMessage('bot', 'Sorry, I couldn\'t process your negotiation. Please try again.');
        }
    }

    triggerNegotiationAutofill(message) {
        try {
            const inquireForm = document.getElementById('inquire-form');
            if (inquireForm) {
				// If this negotiation does not belong to the current property, do not inject
				const currentPropertyId = this.getCurrentPropertyId();
				const stored = this.getStoredNegotiation();
				if (stored && currentPropertyId && String(stored.propertyId) !== String(currentPropertyId)) {
					this.cleanupNegotiationMessageWrapper();
					return;
				}

				inquireForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
				inquireForm.classList.add('ring-4', 'ring-blue-500', 'ring-opacity-50', 'transition-all', 'duration-1000');

				// Ensure hidden type is set to negotiation
				let typeInput = inquireForm.querySelector('input[name="type"]');
				if (!typeInput) {
					typeInput = document.createElement('input');
					typeInput.type = 'hidden';
					typeInput.name = 'type';
					inquireForm.appendChild(typeInput);
				}
				typeInput.value = 'negotiation';

				// Find the phone field to position the message directly below it
				const phoneInput = this.findPhoneInput(inquireForm);
				let messageField = document.getElementById('message');
				let wrapper = messageField ? messageField.closest('#crs-negotiation-message-wrapper') : null;
				if (!wrapper) {
					wrapper = document.createElement('div');
					wrapper.id = 'crs-negotiation-message-wrapper';
					wrapper.className = 'mt-3';
					if (currentPropertyId) wrapper.setAttribute('data-property-id', String(currentPropertyId));
					const label = document.createElement('label');
					label.htmlFor = 'message';
					label.className = 'block text-sm font-semibold';
					label.textContent = 'Message';
					messageField = document.createElement('textarea');
					messageField.name = 'message';
					messageField.id = 'message';
					messageField.rows = 3;
					messageField.className = 'w-full form-input resize-none';
					wrapper.appendChild(label);
					wrapper.appendChild(messageField);
				}

				// Insert or move below the phone field (or at the top if not found)
				const anchorContainer = phoneInput ? this.findFieldContainer(phoneInput) : null;
				if (anchorContainer && anchorContainer.parentNode) {
					if (wrapper.parentNode !== anchorContainer.parentNode || wrapper.previousSibling !== anchorContainer) {
						anchorContainer.parentNode.insertBefore(wrapper, anchorContainer.nextSibling);
					}
				} else if (!wrapper.parentNode) {
					inquireForm.insertBefore(wrapper, inquireForm.firstChild.nextSibling);
				}

				if (messageField) {
					messageField.value = message;
				}

				// Also set hidden negotiation_message if present
				let hiddenNegotiation = inquireForm.querySelector('input[name="negotiation_message"]');
				if (!hiddenNegotiation) {
					hiddenNegotiation = document.createElement('input');
					hiddenNegotiation.type = 'hidden';
					hiddenNegotiation.name = 'negotiation_message';
					inquireForm.appendChild(hiddenNegotiation);
				}
				hiddenNegotiation.value = message;

				setTimeout(() => {
					inquireForm.classList.remove('ring-4', 'ring-blue-500', 'ring-opacity-50');
				}, 3000);
			}
        } catch (error) {
            console.error('Error triggering negotiation autofill:', error);
        }
    }

	findPhoneInput(inquireForm) {
		const selectors = [
			'input[name="phone"]',
			'input[id="phone"]',
			'input[type="tel"]',
			'input[name*="phone" i]',
			'input[id*="phone" i]'
		];
		for (const sel of selectors) {
			const el = inquireForm.querySelector(sel);
			if (el) return el;
		}
		return null;
	}

	findFieldContainer(inputEl) {
		if (!inputEl) return null;
		let node = inputEl;
		while (node && node !== inputEl.form) {
			if (node.classList && (/(^|\s)(form-group|mt-\d+|mb-\d+|space-y-\d+)(\s|$)/.test(node.className) || node.classList.contains('border') || node.tagName === 'DIV')) {
				// Prefer the immediate parent container one level up for spacing consistency
				return node;
			}
			node = node.parentElement;
		}
		return inputEl;
	}

    addMessage(type, content, options = {}) {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        const messageElement = document.createElement('div');
        messageElement.className = `crs-chatbot-message ${type}`;
        if (options.html) {
            messageElement.innerHTML = content;
        } else {
            messageElement.textContent = content;
        }
        
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        if (!options.skipPersist) {
            const role = type === 'user' ? 'user' : (type === 'bot' ? 'bot' : 'system');
            const entry = {
                role,
                message: (typeof content === 'string') ? content : String(content ?? ''),
                timestamp: new Date().toISOString(),
            };
            if (options.cards && Array.isArray(options.cards)) {
                entry.cards = options.cards;
                entry.intro = options.intro || '';
            }
            this.chatHistory.push(entry);
            // Cap to 50 messages
            if (this.chatHistory.length > 50) {
                this.chatHistory = this.chatHistory.slice(this.chatHistory.length - 50);
            }
            this.saveChatHistory();
        }
    }

	getStoredNegotiation() {
		try {
			const raw = localStorage.getItem('crs_negotiation');
			if (!raw) return null;
			return JSON.parse(raw);
		} catch (e) { return null; }
	}

	getCurrentPropertyId() {
		try {
			// Try to extract from URL like /properties/{id}
			const match = window.location.pathname.match(/\/properties\/(\d+)/);
			if (match) return match[1];
			// Fallback to a meta tag if provided
			const meta = document.querySelector('meta[name="property-id"]');
			if (meta && meta.content) return meta.content;
			return null;
		} catch (e) { return null; }
	}

	cleanupNegotiationMessageWrapper() {
		try {
			const wrapper = document.getElementById('crs-negotiation-message-wrapper');
			if (wrapper) {
				const stored = this.getStoredNegotiation();
				const currentPropertyId = this.getCurrentPropertyId();
				const wrapperProp = wrapper.getAttribute('data-property-id');
				if (!stored || !currentPropertyId || (wrapperProp && String(wrapperProp) !== String(currentPropertyId))) {
					wrapper.remove();
				}
			}
		} catch (e) {}
	}

    addButtons(buttons) {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        const buttonsContainer = document.createElement('div');
        buttonsContainer.className = 'crs-chatbot-buttons';

        buttons.forEach(button => {
            const buttonElement = document.createElement('button');
            buttonElement.className = 'crs-chatbot-button';
            buttonElement.textContent = button.text;
            buttonElement.setAttribute('data-action', button.action);
            buttonElement.addEventListener('click', () => {
                this.handleAction(button.action);
            });
            buttonsContainer.appendChild(buttonElement);
        });

        messagesContainer.appendChild(buttonsContainer);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    clearMessages() {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        messagesContainer.innerHTML = '';
    }

    disableInput() {
        const textInput = document.getElementById('crs-chatbot-text-input');
        const sendBtn = document.getElementById('crs-chatbot-send');

        textInput.disabled = true;
        sendBtn.disabled = true;
        textInput.placeholder = 'Type your message...';
    }

    formatCurrency(amount) {
        return '₱' + parseFloat(amount).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    escapeHTML(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    loadChatHistory() {
        try {
            const saved = localStorage.getItem('crs_chatbot_history');
            if (saved) {
                this.chatHistory = JSON.parse(saved);
            }
        } catch (error) {
            console.warn('Could not load chat history:', error);
        }
    }

    saveChatHistory() {
        try {
            localStorage.setItem('crs_chatbot_history', JSON.stringify(this.chatHistory));
        } catch (error) {
            console.warn('Could not save chat history:', error);
        }
    }

    renderChatHistory() {
        try {
            if (!Array.isArray(this.chatHistory) || this.chatHistory.length === 0) {
                return;
            }
            // Render history into the messages container (do not persist again)
            const messagesContainer = document.getElementById('crs-chatbot-messages');
            if (!messagesContainer) return;
            messagesContainer.innerHTML = '';

            this.chatHistory.forEach((entry) => {
                const role = entry?.role;
                if (role === 'user') {
                    this.addMessage('user', entry.message || '', { skipPersist: true });
                } else if (role === 'bot') {
                    if (Array.isArray(entry.cards) && entry.cards.length > 0) {
                        const html = this.buildPropertyCardsHtml(entry.cards, entry.intro || '');
                        this.addMessage('bot', html, { html: true, skipPersist: true });
                    } else {
                        // If message was saved as HTML, re-render as HTML; otherwise text.
                        const msg = entry.message || '';
                        const isHtml = /<\/?[a-z][\s\S]*>/i.test(msg);
                        this.addMessage('bot', msg, { html: isHtml, skipPersist: true });
                    }
                } else {
                    this.addMessage('system', entry.message || '', { skipPersist: true });
                }
            });
        } catch (e) {
            console.warn('Could not render chat history:', e);
        }
    }

    openWithFinancing(propertyId, propertyName) {
        this.selectedProperty = { id: propertyId, house_model_name: propertyName };
        this.pendingPropertyFinancing = { id: propertyId };
        this.open();
        // Directly render financing details for this property (no tab UI)
        this.clearMessages();
        this.loadFinancingOptions();
    }

    openWithFAQ() {
        this.open();
        this.switchTab('faqs');
    }

    openWithProperty(propertyId, propertyName, subdivisionName, price) {
        this.selectedProperty = {
            id: propertyId,
            house_model_name: propertyName,
            subdivision_name: subdivisionName,
            price: price
        };
        this.pendingPropertyFinancing = { id: propertyId };
        this.open();
        // Directly render financing details for this property (no tab UI)
        this.clearMessages();
        this.loadFinancingOptions();
    }

    clearHistory() {
        this.chatHistory = [];
        try { localStorage.removeItem('crs_chatbot_history'); } catch (e) {}
        this.clearMessages();
        this.switchTab('faqs');
    }
}

function initializeChatbot() {
    console.log('Initializing CRSChatbotWidget...');
    try {
        window.CRSChatbot = new CRSChatbotWidget();
        console.log('CRSChatbotWidget initialized successfully');
    } catch (error) {
        console.error('Error initializing CRSChatbotWidget:', error);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeChatbot);
} else {
    initializeChatbot();
}

window.selectPropertyForFinancing = function(propertyId, propertyTitle) {
    if (window.CRSChatbot) {
        window.CRSChatbot.openWithFinancing(propertyId, propertyTitle);
    }
};

window.openFinancingChatbot = function(propertyId, propertyTitle) {
    window.selectPropertyForFinancing(propertyId, propertyTitle);
};