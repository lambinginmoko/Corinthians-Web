/**
 * CRS Assistant - JavaScript Chatbot Widget
 * Replaces BotMan with a custom JavaScript implementation
 */

console.log('CRS Chatbot script loaded');

class CRSChatbot {
    constructor() {
        this.isOpen = false;
        this.currentTab = 'faqs';
        this.selectedProperty = null;
        this.chatHistory = [];
        this.isInitialized = false;
        
        this.init();
    }

    init() {
        this.createWidget();
        this.loadChatHistory();
        this.bindEvents();
        this.isInitialized = true;
    }

    createWidget() {
        // Create chatbot container (no bubble, only window)
        const chatbotHTML = `
            <div id="crs-chatbot-widget" class="crs-chatbot-widget">
                <!-- Chatbot Window -->
                <div id="crs-chatbot-window" class="crs-chatbot-window">
                    <!-- Header -->
                    <div class="crs-chatbot-header">
                        <div class="crs-chatbot-title">
                            <h3>CRS Assistant</h3>
                            <span class="crs-chatbot-subtitle">Property Bot</span>
                        </div>
                        <button id="crs-chatbot-close" class="crs-chatbot-close">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 5L5 15M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Chat Messages -->
                    <div id="crs-chatbot-messages" class="crs-chatbot-messages">
                        <!-- Messages will be dynamically added here -->
                    </div>

                    <!-- Input Area -->
                    <div class="crs-chatbot-input-area">
                        <div id="crs-chatbot-tabs" class="crs-chatbot-tabs">
                            <button class="crs-chatbot-tab active" data-tab="faqs">❓ FAQs</button>
                            <button class="crs-chatbot-tab" data-tab="financing">💰 Financing</button>
                        </div>
                        <div id="crs-chatbot-input" class="crs-chatbot-input">
                            <input type="text" id="crs-chatbot-text-input" placeholder="Type your message..." disabled>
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

        // Add to body
        document.body.insertAdjacentHTML('beforeend', chatbotHTML);

        // Add CSS
        this.addStyles();
    }

    addStyles() {
        const styles = `
            <style>
                .crs-chatbot-widget {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    z-index: 9999;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                    display: none;
                    align-items: center;
                    justify-content: center;
                    background: rgba(0, 0, 0, 0.5);
                    backdrop-filter: blur(4px);
                }

                .crs-chatbot-widget.open {
                    display: flex;
                }

                .crs-chatbot-window {
                    width: 90%;
                    max-width: 500px;
                    height: 80%;
                    max-height: 600px;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                    animation: chatbotSlideIn 0.3s ease-out;
                }

                @keyframes chatbotSlideIn {
                    from {
                        opacity: 0;
                        transform: scale(0.9) translateY(-20px);
                    }
                    to {
                        opacity: 1;
                        transform: scale(1) translateY(0);
                    }
                }


                .crs-chatbot-header {
                    background: #084F15;
                    color: white;
                    padding: 16px 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                .crs-chatbot-title h3 {
                    margin: 0;
                    font-size: 18px;
                    font-weight: 600;
                }

                .crs-chatbot-subtitle {
                    font-size: 12px;
                    opacity: 0.8;
                }

                .crs-chatbot-close {
                    background: none;
                    border: none;
                    color: white;
                    cursor: pointer;
                    padding: 4px;
                    border-radius: 4px;
                    transition: background-color 0.2s;
                }

                .crs-chatbot-close:hover {
                    background: rgba(255, 255, 255, 0.1);
                }

                .crs-chatbot-messages {
                    flex: 1;
                    padding: 20px;
                    overflow-y: auto;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                }

                .crs-chatbot-message {
                    max-width: 80%;
                    padding: 12px 16px;
                    border-radius: 18px;
                    font-size: 14px;
                    line-height: 1.4;
                }

                .crs-chatbot-message.bot {
                    background: #f1f3f4;
                    color: #333;
                    align-self: flex-start;
                    border-bottom-left-radius: 4px;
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
                    font-size: 12px;
                    padding: 8px 12px;
                    border-radius: 12px;
                }

                .crs-chatbot-buttons {
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                    margin-top: 8px;
                }

                .crs-chatbot-button {
                    background: white;
                    border: 2px solid #084F15;
                    color: #084F15;
                    padding: 10px 16px;
                    border-radius: 8px;
                    cursor: pointer;
                    font-size: 14px;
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
                    background: #f8f9fa;
                    border-bottom: 1px solid #e9ecef;
                }

                .crs-chatbot-tab {
                    flex: 1;
                    padding: 12px 8px;
                    background: none;
                    border: none;
                    cursor: pointer;
                    font-size: 12px;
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
                    padding: 16px;
                    gap: 8px;
                }

                .crs-chatbot-input input {
                    flex: 1;
                    padding: 12px 16px;
                    border: 1px solid #e9ecef;
                    border-radius: 24px;
                    font-size: 14px;
                    outline: none;
                    transition: border-color 0.2s;
                }

                .crs-chatbot-input input:focus {
                    border-color: #084F15;
                }

                .crs-chatbot-input input:disabled {
                    background: #f8f9fa;
                    color: #6c757d;
                }

                .crs-chatbot-input button {
                    width: 44px;
                    height: 44px;
                    background: #084F15;
                    border: none;
                    border-radius: 50%;
                    color: white;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.2s;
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
                    border-radius: 8px;
                    padding: 12px;
                    margin: 4px 0;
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
                    font-size: 14px;
                }

                .crs-chatbot-property-location {
                    font-size: 12px;
                    color: #6c757d;
                    margin-top: 2px;
                }

                .crs-chatbot-faq-item {
                    background: white;
                    border: 1px solid #e9ecef;
                    border-radius: 8px;
                    padding: 12px;
                    margin: 4px 0;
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
                    font-size: 14px;
                }

                .crs-chatbot-financing-details {
                    background: #f8fff9;
                    border: 1px solid #084F15;
                    border-radius: 8px;
                    padding: 16px;
                    margin: 8px 0;
                }

                .crs-chatbot-financing-title {
                    font-weight: 600;
                    color: #084F15;
                    font-size: 16px;
                    margin-bottom: 12px;
                }

                .crs-chatbot-financing-item {
                    display: flex;
                    justify-content: space-between;
                    margin: 6px 0;
                    font-size: 14px;
                }

                .crs-chatbot-financing-label {
                    color: #6c757d;
                }

                .crs-chatbot-financing-value {
                    font-weight: 500;
                    color: #084F15;
                }

                .crs-chatbot-actions {
                    display: flex;
                    gap: 8px;
                    margin-top: 12px;
                }

                .crs-chatbot-action-btn {
                    flex: 1;
                    padding: 10px 16px;
                    border: none;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 500;
                    cursor: pointer;
                    transition: all 0.2s;
                }

                .crs-chatbot-action-btn.primary {
                    background: #084F15;
                    color: white;
                }

                .crs-chatbot-action-btn.primary:hover {
                    background: #065a0f;
                }

                .crs-chatbot-action-btn.secondary {
                    background: #6c757d;
                    color: white;
                }

                .crs-chatbot-action-btn.secondary:hover {
                    background: #5a6268;
                }

                @media (max-width: 768px) {
                    .crs-chatbot-window {
                        width: 95%;
                        height: 90%;
                        max-height: none;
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

        // Tab switching
        document.querySelectorAll('.crs-chatbot-tab').forEach(tab => {
            tab.addEventListener('click', (e) => {
                const tabName = e.target.dataset.tab;
                this.switchTab(tabName);
            });
        });

        // Send button and Enter key
        const sendBtn = document.getElementById('crs-chatbot-send');
        const textInput = document.getElementById('crs-chatbot-text-input');

        sendBtn.addEventListener('click', () => {
            this.sendMessage();
        });

        textInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });

        // Click outside to close
        document.addEventListener('click', (e) => {
            const widget = document.getElementById('crs-chatbot-widget');
            const window = document.getElementById('crs-chatbot-window');
            if (widget && window && !window.contains(e.target) && this.isOpen) {
                this.close();
            }
        });
    }

    open() {
        const widget = document.getElementById('crs-chatbot-widget');
        
        if (!widget) {
            console.error('Chatbot widget element not found!');
            return;
        }
        
        widget.classList.add('open');
        this.isOpen = true;

        // Focus input
        setTimeout(() => {
            const input = document.getElementById('crs-chatbot-text-input');
            if (input) {
                input.focus();
            }
        }, 100);

        // Show FAQs by default
        this.switchTab('faqs');
    }

    close() {
        const widget = document.getElementById('crs-chatbot-widget');
        widget.classList.remove('open');
        this.isOpen = false;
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

        switch (tabName) {
            case 'faqs':
                this.loadFAQs();
                break;
            case 'financing':
                this.loadFinancingOptions();
                break;
        }
    }

    async loadFAQs() {
        this.addMessage('bot', '❓ **Frequently Asked Questions**\n\nSelect a question to see the answer:');
        
        try {
            const response = await fetch('/api/chatbot/faqs');
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(faq => {
                    this.addFAQItem(faq);
                });
            } else {
                this.addMessage('bot', 'No FAQs are currently available.');
            }
        } catch (error) {
            this.addMessage('bot', 'Sorry, I couldn\'t load the FAQs. Please try again.');
        }
    }

    async loadFinancingOptions() {
        this.addMessage('bot', '💰 **Financing Options**\n\nSelect a property to view detailed financing information:');
        
        try {
            const response = await fetch('/api/chatbot/properties/financing');
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(property => {
                    this.addPropertyItem(property);
                });
            } else {
                this.addMessage('bot', 'No properties with financing options are currently available.');
            }
        } catch (error) {
            this.addMessage('bot', 'Sorry, I couldn\'t load the financing options. Please try again.');
        }
    }

    addFAQItem(faq) {
        const faqElement = document.createElement('div');
        faqElement.className = 'crs-chatbot-faq-item';
        faqElement.innerHTML = `
            <div class="crs-chatbot-faq-question">${faq.question}</div>
        `;
        
        faqElement.addEventListener('click', () => {
            this.showFAQAnswer(faq);
        });

        document.getElementById('crs-chatbot-messages').appendChild(faqElement);
    }

    addPropertyItem(property) {
        const propertyElement = document.createElement('div');
        propertyElement.className = 'crs-chatbot-property-item';
        propertyElement.innerHTML = `
            <div class="crs-chatbot-property-name">${property.house_model_name}</div>
            <div class="crs-chatbot-property-location">${property.subdivision_name}</div>
        `;
        
        propertyElement.addEventListener('click', () => {
            this.showPropertyFinancing(property);
        });

        document.getElementById('crs-chatbot-messages').appendChild(propertyElement);
    }

    showFAQAnswer(faq) {
        this.clearMessages();
        this.addMessage('bot', faq.answer);
        this.addButtons([
            { text: '📋 Back to FAQs', action: 'switch_to_faqs' },
            { text: 'Cost Breakdown', action: 'switch_to_financing' }
        ]);
    }

    async showPropertyFinancing(property) {
        this.selectedProperty = property;
        this.clearMessages();
        
        try {
            const response = await fetch(`/api/chatbot/properties/${property.id}/financing`);
            const data = await response.json();
            
            if (data.success) {
                this.displayFinancingDetails(data.data);
            } else {
                this.addMessage('bot', 'Sorry, I couldn\'t load the cost breakdown. Please try again.');
            }
        } catch (error) {
            this.addMessage('bot', 'Sorry, I couldn\'t load the cost breakdown. Please try again.');
        }
    }

    displayFinancingDetails(property) {
        let message = `💰 **Cost Breakdown for ${property.house_model_name}**\n\n`;
        
        if (property.total_contract_price) {
            message += `• Total Contract Price: ${this.formatCurrency(property.total_contract_price)}\n`;
        }
        if (property.reservation_fee) {
            message += `• Reservation Fee: ${this.formatCurrency(property.reservation_fee)}\n`;
        }
        if (property.net_downpayment) {
            message += `• Net Downpayment: ${this.formatCurrency(property.net_downpayment)}\n`;
        }
        // downpayment_terms removed
        if (property.loan_amount) {
            message += `• Loan Amount: ${this.formatCurrency(property.loan_amount)}\n`;
        }
        if (property.monthly_amortization) {
            message += `• Monthly Amortization: ${this.formatCurrency(property.monthly_amortization)}\n`;
        }
        if (property.required_income) {
            message += `• Required Income: ${this.formatCurrency(property.required_income)}\n`;
        }

        this.addMessage('bot', message);
        this.addButtons([
            { text: '🤝 Negotiate', action: 'negotiate_property' },
            { text: '📩 Inquire', action: 'inquire_property' },
            { text: '⬅️ Back to Properties', action: 'switch_to_financing' },
            { text: '❓ FAQs', action: 'switch_to_faqs' }
        ]);
    }

    async handleAction(action) {
        switch (action) {
            case 'switch_to_financing':
                this.switchTab('financing');
                break;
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
            case 'inquire_property':
                if (this.selectedProperty) {
                    await this.handleInquiry();
                } else {
                    this.addMessage('bot', 'Please select a property first.');
                }
                break;
        }
    }

    startNegotiation() {
        this.clearMessages();
        this.addMessage('bot', '🤝 **Negotiation Request**\n\nPlease describe your negotiation proposal (price, terms, etc.):');
        
        // Enable input for negotiation
        const textInput = document.getElementById('crs-chatbot-text-input');
        const sendBtn = document.getElementById('crs-chatbot-send');
        
        textInput.disabled = false;
        sendBtn.disabled = false;
        textInput.placeholder = 'Type your negotiation proposal...';
        textInput.focus();

        // Store that we're in negotiation mode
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
                this.addMessage('bot', `📩 **Inquiry for ${this.selectedProperty.house_model_name}**\n\nTo complete your inquiry:\n• Click 'View Details' for ${this.selectedProperty.house_model_name} on the properties list\n• Or refresh this page if you're already on the property page\n• The inquiry form will be highlighted and ready`);
                
                // Redirect to property page
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 2000);
            } else {
                this.addMessage('bot', 'Sorry, I couldn\'t process your inquiry. Please try again.');
            }
        } catch (error) {
            this.addMessage('bot', 'Sorry, I couldn\'t process your inquiry. Please try again.');
        }
    }

    async sendMessage() {
        const textInput = document.getElementById('crs-chatbot-text-input');
        const message = textInput.value.trim();
        
        if (!message) return;

        // Add user message
        this.addMessage('user', message);
        textInput.value = '';

        // Handle negotiation mode
        if (this.negotiationMode) {
            await this.handleNegotiation(message);
            return;
        }

        // Handle other messages
        this.addMessage('bot', 'I didn\'t understand that. Please use the buttons above to navigate.');
    }

    async handleNegotiation(message) {
        if (!this.selectedProperty) return;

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
                this.addMessage('bot', `🤝 **Negotiation Ready**\n\nYour negotiation proposal: "${message}"\n\nTo complete your negotiation:\n• Click 'View Details' for ${this.selectedProperty.house_model_name} on the properties list\n• Or refresh this page if you're already on the property page\n• Your negotiation message will be pre-filled in the form`);
                
                // Reset negotiation mode
                this.negotiationMode = false;
                this.disableInput();
                
                // Redirect to property page
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 3000);
            } else {
                this.addMessage('bot', 'Sorry, I couldn\'t process your negotiation. Please try again.');
            }
        } catch (error) {
            this.addMessage('bot', 'Sorry, I couldn\'t process your negotiation. Please try again.');
        }
    }

    addMessage(type, content) {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        const messageElement = document.createElement('div');
        messageElement.className = `crs-chatbot-message ${type}`;
        messageElement.textContent = content;
        
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Save to chat history
        this.chatHistory.push({ type, content, timestamp: Date.now() });
        this.saveChatHistory();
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

    loadChatHistory() {
        try {
            const saved = sessionStorage.getItem('crs_chatbot_history');
            if (saved) {
                this.chatHistory = JSON.parse(saved);
            }
        } catch (error) {
            console.warn('Could not load chat history:', error);
        }
    }

    saveChatHistory() {
        try {
            sessionStorage.setItem('crs_chatbot_history', JSON.stringify(this.chatHistory));
        } catch (error) {
            console.warn('Could not save chat history:', error);
        }
    }

    // Public methods for external access
    openWithFinancing(propertyId, propertyName) {
        this.open();
        this.switchTab('financing');
        // Find and click the property
        setTimeout(() => {
            const propertyElements = document.querySelectorAll('.crs-chatbot-property-item');
            propertyElements.forEach(element => {
                if (element.textContent.includes(propertyName)) {
                    element.click();
                }
            });
        }, 500);
    }

    openWithFAQ() {
        this.open();
        this.switchTab('faqs');
    }

    open() {
        const widget = document.getElementById('crs-chatbot-widget');

        if (!widget) {
            console.error('Chatbot widget element not found!');
            return;
        }

        widget.classList.add('open');
        this.isOpen = true;

        // Focus input
        setTimeout(() => {
            const input = document.getElementById('crs-chatbot-text-input');
            if (input) {
                input.focus();
            }
        }, 100);

        // Show FAQs by default
        this.switchTab('faqs');
    }

    clearHistory() {
        this.chatHistory = [];
        sessionStorage.removeItem('crs_chatbot_history');
        this.clearMessages();
        this.switchTab('faqs');
    }
}

// Initialize chatbot immediately
console.log('Initializing CRS Chatbot immediately...');
try {
    window.CRSChatbot = new CRSChatbot();
    console.log('CRSChatbot initialized successfully');
} catch (error) {
    console.error('Error initializing CRS Chatbot:', error);
}

// Also try when DOM is ready as backup
document.addEventListener('DOMContentLoaded', function() {
    if (!window.CRSChatbot) {
        console.log('DOM loaded, initializing chatbot as backup...');
        try {
            window.CRSChatbot = new CRSChatbot();
            console.log('CRSChatbot initialized successfully (backup)');
        } catch (error) {
            console.error('Error initializing CRS Chatbot (backup):', error);
        }
    }
});

// Global functions for backward compatibility
window.selectPropertyForFinancing = function(propertyId, propertyTitle) {
    if (window.CRSChatbot) {
        window.CRSChatbot.openWithFinancing(propertyId, propertyTitle);
    }
};

window.openFinancingChatbot = function(propertyId, propertyTitle) {
    window.selectPropertyForFinancing(propertyId, propertyTitle);
};
