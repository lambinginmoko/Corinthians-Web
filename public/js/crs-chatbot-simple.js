/**
 * CRS Assistant - Simple JavaScript Chatbot Widget
 * Test version without API calls
 */

console.log('CRS Chatbot Simple script loaded');

class CRSChatbotSimple {
    constructor() {
        this.isOpen = false;
        this.currentTab = 'faqs';
        this.isInitialized = false;
        
        this.init();
    }

    init() {
        this.createWidget();
        this.bindEvents();
        this.isInitialized = true;
        console.log('CRSChatbotSimple initialized');
    }

    createWidget() {
        // Wait for document.body to be available
        if (!document.body) {
            console.log('Document body not ready, waiting...');
            setTimeout(() => this.createWidget(), 100);
            return;
        }

        const chatbotHTML = `
            <div id="crs-chatbot-widget" class="crs-chatbot-widget">
                <div id="crs-chatbot-window" class="crs-chatbot-window">
                    <div class="crs-chatbot-header">
                        <div class="crs-chatbot-title">
                            <h3>CRS Assistant</h3>
                            <span class="crs-chatbot-subtitle">Property Bot</span>
                        </div>
                        <button id="crs-chatbot-close" class="crs-chatbot-close">×</button>
                    </div>
                    <div id="crs-chatbot-messages" class="crs-chatbot-messages"></div>
                    <div class="crs-chatbot-input-area">
                        <div id="crs-chatbot-tabs" class="crs-chatbot-tabs">
                            <button class="crs-chatbot-tab active" data-tab="faqs">❓ FAQs</button>
                            <button class="crs-chatbot-tab" data-tab="financing">💰 Financing</button>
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
                .crs-chatbot-widget {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    z-index: 9999;
                    font-family: Arial, sans-serif;
                    display: none;
                    align-items: center;
                    justify-content: center;
                    background: rgba(0, 0, 0, 0.5);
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
                    font-size: 20px;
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
            </style>
        `;
        document.head.insertAdjacentHTML('beforeend', styles);
    }

    bindEvents() {
        document.getElementById('crs-chatbot-close').addEventListener('click', () => {
            this.close();
        });

        document.querySelectorAll('.crs-chatbot-tab').forEach(tab => {
            tab.addEventListener('click', (e) => {
                const tabName = e.target.dataset.tab;
                this.switchTab(tabName);
            });
        });
    }

    open() {
        console.log('Opening chatbot...');
        const widget = document.getElementById('crs-chatbot-widget');
        if (!widget) {
            console.error('Widget not found!');
            return;
        }
        widget.classList.add('open');
        this.isOpen = true;
        this.switchTab('faqs');
    }

    close() {
        const widget = document.getElementById('crs-chatbot-widget');
        widget.classList.remove('open');
        this.isOpen = false;
    }

    switchTab(tabName) {
        document.querySelectorAll('.crs-chatbot-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
        this.currentTab = tabName;
        this.clearMessages();

        if (tabName === 'faqs') {
            this.addMessage('bot', '❓ **Frequently Asked Questions**\n\nThis is a test message. The chatbot is working!');
        } else if (tabName === 'financing') {
            this.addMessage('bot', '💰 **Financing Options**\n\nThis is a test message. The chatbot is working!');
        }
    }

    addMessage(type, content) {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        const messageElement = document.createElement('div');
        messageElement.className = `crs-chatbot-message ${type}`;
        messageElement.textContent = content;
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    clearMessages() {
        const messagesContainer = document.getElementById('crs-chatbot-messages');
        messagesContainer.innerHTML = '';
    }
}

// Initialize when DOM is ready
function initializeChatbot() {
    console.log('Initializing CRSChatbotSimple...');
    try {
        window.CRSChatbot = new CRSChatbotSimple();
        console.log('CRSChatbotSimple initialized successfully');
    } catch (error) {
        console.error('Error initializing CRSChatbotSimple:', error);
    }
}

// Try immediate initialization
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeChatbot);
} else {
    initializeChatbot();
}
