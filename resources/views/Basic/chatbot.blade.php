<!-- ==============================================
     JobPortal AI Chatbot Widget (Landing Page)
     ============================================== -->
<div id="jp-chatbot-wrapper">
    <!-- Chatbot Floating Toggle Button -->
    <div id="jp-chatbot-launcher" title="Chat with JobPortal AI">
        
        <button id="jp-chatbot-toggle-btn" aria-label="Open AI Chat Assistant">
            <i class="fa-solid fa-comments jp-icon-open"></i>
            <i class="fa-solid fa-xmark jp-icon-close" style="display: none;"></i>
        </button>
        <div class="jp-launcher-tooltip">
            <span>✨ Need help? Chat with AI</span>
        </div>
    </div>

    <!-- Chatbot Main Window -->
    <div id="jp-chatbot-window" class="jp-chat-hidden" role="dialog" aria-modal="true" aria-labelledby="jp-chatbot-title">
        <!-- Header -->
        <div class="jp-chat-header">
            <div class="jp-chat-header-info">
                <div class="jp-avatar-box">
                    <i class="fa-solid fa-robot"></i>
                    <span class="jp-online-dot" title="Online"></span>
                </div>
                <div>
                    <h5 id="jp-chatbot-title" class="jp-chat-title">JobPortal AI</h5>
                    <p class="jp-chat-subtitle">Smart Career & Portal Assistant</p>
                </div>
            </div>
            <div class="jp-chat-header-actions">
                <button id="jp-chat-reset-btn" class="jp-header-btn" title="Clear Conversation" aria-label="Clear Conversation">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
                <button id="jp-chat-close-btn" class="jp-header-btn" title="Close Chat" aria-label="Close Chat">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Chat Messages Container -->
        <div id="jp-chat-messages" class="jp-chat-messages">
            <!-- Welcome Message -->
            <div class="jp-msg-row jp-msg-bot">
                <div class="jp-msg-avatar">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="jp-msg-bubble">
                    <div class="jp-msg-text">
                        👋 <strong>Welcome to JobPortal!</strong> I'm your AI Assistant.
                        <br><br>
                        Tell me your <strong>skills</strong> and I'll find matching job openings for you, or ask me anything about registration and our portal!
                    </div>
                    <span class="jp-msg-time">Just now</span>
                </div>
            </div>

            <!-- Quick Suggestions -->
            <div id="jp-chat-suggestions" class="jp-suggestions-container">
                <span class="jp-suggestion-title">Suggested questions:</span>
                <div class="jp-suggestion-chips">
                    <button class="jp-chip" data-prompt="Can you recommend a job matching my skills: PHP, MySQL, JavaScript?">🎯 Jobs for PHP & MySQL</button>
                    <button class="jp-chip" data-prompt="What jobs are currently open?">🔍 What jobs are open?</button>
                    <button class="jp-chip" data-prompt="How do I register as a job seeker?">📝 How to register?</button>
                    <button class="jp-chip" data-prompt="How can an employer post a job?">🏢 How to post a job?</button>
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="jp-chat-typing" class="jp-typing-indicator" style="display: none;">
            <div class="jp-msg-avatar">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div class="jp-typing-bubble">
                <span class="jp-dot"></span>
                <span class="jp-dot"></span>
                <span class="jp-dot"></span>
                <span class="jp-typing-label">AI is thinking...</span>
            </div>
        </div>

        <!-- Input Area -->
        <div class="jp-chat-footer">
            <form id="jp-chat-form" onsubmit="return false;">
                <div class="jp-input-group">
                    <input type="text"
                           id="jp-chat-input"
                           class="jp-chat-input"
                           placeholder="Ask me anything about jobs, portal..."
                           autocomplete="off"
                           maxlength="500" />
                    <button type="submit" id="jp-chat-send-btn" class="jp-send-btn" aria-label="Send message">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </form>
            <div class="jp-chat-branding">
                Powered by <strong>JobPortal AI Assistant</strong>
            </div>
        </div>
    </div>
</div>

<!-- ==============================================
     Chatbot Styles
     ============================================== -->
<style>
    /* Wrapper & Launcher */
    #jp-chatbot-wrapper {
        position: relative;
        z-index: 99990;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    #jp-chatbot-launcher {
        position: fixed;
        bottom: 85px;
        right: 25px;
        z-index: 99995;
    }

    #jp-chatbot-toggle-btn {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2042e3 0%, #122ec0 100%);
        border: none;
        outline: none;
        color: #ffffff;
        font-size: 22px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(32, 66, 227, 0.4);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    #jp-chatbot-toggle-btn:hover {
        transform: scale(1.08) translateY(-2px);
        box-shadow: 0 14px 30px rgba(32, 66, 227, 0.5);
    }

    .jp-launcher-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #10b981;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 10px;
        letter-spacing: 0.5px;
        border: 2px solid #ffffff;
        pointer-events: none;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* Tooltip */
    .jp-launcher-tooltip {
        position: absolute;
        right: 70px;
        top: 50%;
        transform: translateY(-50%);
        background: #0f172a;
        color: #ffffff;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0.95;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        animation: jp-fade-slide 0.4s ease-out;
    }

    .jp-launcher-tooltip::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -6px;
        transform: translateY(-50%);
        border-width: 6px 0 6px 6px;
        border-style: solid;
        border-color: transparent transparent transparent #0f172a;
    }

    @keyframes jp-fade-slide {
        from { opacity: 0; transform: translateY(-50%) translateX(8px); }
        to { opacity: 0.95; transform: translateY(-50%) translateX(0); }
    }

    /* Chat Window */
    #jp-chatbot-window {
        position: fixed;
        bottom: 155px;
        right: 25px;
        width: 380px;
        max-width: calc(100vw - 40px);
        height: 540px;
        max-height: calc(100vh - 180px);
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.22);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 99999;
        border: 1px solid rgba(226, 232, 240, 0.8);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
        transform-origin: bottom right;
    }

    #jp-chatbot-window.jp-chat-hidden {
        display: none !important;
        opacity: 0;
        transform: scale(0.85) translateY(20px);
        pointer-events: none;
    }

    #jp-chatbot-window.jp-chat-visible {
        display: flex !important;
        opacity: 1;
        transform: scale(1) translateY(0);
    }

    /* Header */
    .jp-chat-header {
        background: linear-gradient(135deg, #2042e3 0%, #1532be 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }

    .jp-chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .jp-avatar-box {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #ffffff;
        backdrop-filter: blur(4px);
    }

    .jp-online-dot {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #10b981;
        border: 2px solid #2042e3;
    }

    .jp-chat-title {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
        color: #ffffff !important;
    }

    .jp-chat-subtitle {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.85);
        margin: 2px 0 0 0;
        line-height: 1.2;
    }

    .jp-chat-header-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .jp-header-btn {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        outline: none;
        color: #ffffff;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 13px;
        transition: background 0.2s ease;
    }

    .jp-header-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: #ffffff;
    }

    /* Messages Body */
    .jp-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
        scroll-behavior: smooth;
    }

    .jp-chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .jp-chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .jp-msg-row {
        display: flex;
        gap: 10px;
        max-width: 90%;
        animation: jp-msg-appear 0.25s ease-out;
    }

    @keyframes jp-msg-appear {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .jp-msg-bot {
        align-self: flex-start;
    }

    .jp-msg-user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .jp-msg-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #2042e3;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .jp-msg-bubble {
        padding: 11px 14px;
        border-radius: 14px;
        font-size: 13px;
        line-height: 1.5;
        position: relative;
        word-wrap: break-word;
    }

    .jp-msg-bot .jp-msg-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-top-left-radius: 3px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }

    .jp-msg-user .jp-msg-bubble {
        background: #2042e3;
        color: #ffffff;
        border-top-right-radius: 3px;
        box-shadow: 0 3px 10px rgba(32, 66, 227, 0.25);
    }

    .jp-msg-text a {
        color: #2042e3;
        font-weight: 600;
        text-decoration: underline;
    }

    .jp-msg-user .jp-msg-text a {
        color: #ffffff;
        text-decoration: underline;
    }

    .jp-msg-text ul, .jp-msg-text ol {
        margin: 6px 0 0 16px;
        padding: 0;
    }

    .jp-msg-text li {
        margin-bottom: 3px;
    }

    .jp-msg-time {
        display: block;
        font-size: 10px;
        margin-top: 4px;
        opacity: 0.65;
        text-align: right;
    }

    /* Suggestions */
    .jp-suggestions-container {
        margin-top: 4px;
        animation: jp-msg-appear 0.3s ease-out;
    }

    .jp-suggestion-title {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    .jp-suggestion-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .jp-chip {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 12px;
        font-weight: 500;
        padding: 6px 11px;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }

    .jp-chip:hover {
        background: #2042e3;
        color: #ffffff;
        border-color: #2042e3;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(32, 66, 227, 0.2);
    }

    /* Typing Indicator */
    .jp-typing-indicator {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 16px 12px 16px;
        background: #f8fafc;
    }

    .jp-typing-bubble {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 12px;
        border-radius: 14px;
        border-top-left-radius: 3px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .jp-dot {
        width: 6px;
        height: 6px;
        background: #94a3b8;
        border-radius: 50%;
        display: inline-block;
        animation: jp-dot-jump 1.4s infinite ease-in-out;
    }

    .jp-dot:nth-child(1) { animation-delay: 0s; }
    .jp-dot:nth-child(2) { animation-delay: 0.2s; }
    .jp-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes jp-dot-jump {
        0%, 80%, 100% { transform: scale(0.7); opacity: 0.5; }
        40% { transform: scale(1.2); opacity: 1; background: #2042e3; }
    }

    .jp-typing-label {
        font-size: 11px;
        color: #64748b;
        margin-left: 4px;
    }

    /* Footer / Input Area */
    .jp-chat-footer {
        padding: 12px 16px 8px 16px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }

    .jp-input-group {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f1f5f9;
        border-radius: 25px;
        padding: 4px 6px 4px 14px;
        border: 1px solid #e2e8f0;
        transition: border-color 0.2s, background 0.2s;
    }

    .jp-input-group:focus-within {
        background: #ffffff;
        border-color: #2042e3;
        box-shadow: 0 0 0 3px rgba(32, 66, 227, 0.12);
    }

    .jp-chat-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 13px;
        color: #0f172a;
        padding: 6px 0;
    }

    .jp-chat-input::placeholder {
        color: #94a3b8;
    }

    .jp-send-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #2042e3;
        color: #ffffff;
        border: none;
        outline: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .jp-send-btn:hover:not(:disabled) {
        background: #1532be;
        transform: scale(1.05);
    }

    .jp-send-btn:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    .jp-chat-branding {
        text-align: center;
        font-size: 10px;
        color: #94a3b8;
        margin-top: 6px;
    }

    .jp-chat-branding strong {
        color: #64748b;
    }

    /* Mobile Responsive */
    @media (max-width: 576px) {
        #jp-chatbot-launcher {
            bottom: 80px;
            right: 15px;
        }

        #jp-chatbot-toggle-btn {
            width: 52px;
            height: 52px;
            font-size: 20px;
        }

        #jp-chatbot-window {
            bottom: 145px;
            right: 15px;
            width: calc(100vw - 30px);
            height: 480px;
            max-height: calc(100vh - 160px);
        }

        .jp-launcher-tooltip {
            display: none;
        }
    }
</style>

<!-- ==============================================
     Chatbot Scripts
     ============================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const launcher = document.getElementById('jp-chatbot-launcher');
    const toggleBtn = document.getElementById('jp-chatbot-toggle-btn');
    const chatWindow = document.getElementById('jp-chatbot-window');
    const closeBtn = document.getElementById('jp-chat-close-btn');
    const resetBtn = document.getElementById('jp-chat-reset-btn');
    const chatForm = document.getElementById('jp-chat-form');
    const chatInput = document.getElementById('jp-chat-input');
    const sendBtn = document.getElementById('jp-chat-send-btn');
    const messagesContainer = document.getElementById('jp-chat-messages');
    const typingIndicator = document.getElementById('jp-chat-typing');
    const openIcon = toggleBtn.querySelector('.jp-icon-open');
    const closeIcon = toggleBtn.querySelector('.jp-icon-close');
    const tooltip = launcher.querySelector('.jp-launcher-tooltip');

    let isOpen = false;
    let isSubmitting = false;

    // Toggle Chat Window
    function toggleChat(forceState) {
        isOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;

        if (isOpen) {
            chatWindow.classList.remove('jp-chat-hidden');
            chatWindow.classList.add('jp-chat-visible');
            openIcon.style.display = 'none';
            closeIcon.style.display = 'block';
            if (tooltip) tooltip.style.display = 'none';
            setTimeout(() => chatInput.focus(), 200);
            scrollToBottom();
        } else {
            chatWindow.classList.remove('jp-chat-visible');
            chatWindow.classList.add('jp-chat-hidden');
            openIcon.style.display = 'block';
            closeIcon.style.display = 'none';
        }
    }

    toggleBtn.addEventListener('click', () => toggleChat());
    closeBtn.addEventListener('click', () => toggleChat(false));

    // Scroll chat messages to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Format Markdown to clean HTML
    function formatMarkdown(text) {
        if (!text) return '';

        // Escape HTML tags to prevent XSS
        let formatted = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        // Markdown Bold: **text**
        formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        // Markdown Italic: *text*
        formatted = formatted.replace(/\*(.*?)\*/g, '<em>$1</em>');

        // Markdown Links: [label](url)
        formatted = formatted.replace(/\[(.*?)\]\((.*?)\)/g, function(match, label, url) {
            let safeUrl = url.trim();
            // allow relative paths or http(s)
            if (safeUrl.startsWith('/') || safeUrl.startsWith('http://') || safeUrl.startsWith('https://')) {
                return '<a href="' + safeUrl + '">' + label + '</a>';
            }
            return label;
        });

        // Bullet lists: lines starting with • or - or *
        let lines = formatted.split('\n');
        let inList = false;
        let resultLines = [];

        for (let i = 0; i < lines.length; i++) {
            let line = lines[i].trim();
            if (line.startsWith('• ') || line.startsWith('- ') || line.startsWith('* ')) {
                if (!inList) {
                    resultLines.push('<ul>');
                    inList = true;
                }
                resultLines.push('<li>' + line.substring(2).trim() + '</li>');
            } else {
                if (inList) {
                    resultLines.push('</ul>');
                    inList = false;
                }
                resultLines.push(line);
            }
        }
        if (inList) resultLines.push('</ul>');

        formatted = resultLines.join('\n');

        // Convert double newlines to paragraph break, single newlines to <br>
        formatted = formatted.replace(/\n\n+/g, '<br><br>');
        formatted = formatted.replace(/\n/g, '<br>');

        return formatted;
    }

    // Current formatted time (e.g., 05:15 PM)
    function getCurrentTime() {
        const now = new Date();
        return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Append a message to the chat
    function appendMessage(sender, text) {
        const row = document.createElement('div');
        row.className = `jp-msg-row jp-msg-${sender}`;

        const avatar = document.createElement('div');
        avatar.className = 'jp-msg-avatar';
        avatar.innerHTML = sender === 'bot' ? '<i class="fa-solid fa-robot"></i>' : '<i class="fa-solid fa-user"></i>';

        const bubble = document.createElement('div');
        bubble.className = 'jp-msg-bubble';

        const content = document.createElement('div');
        content.className = 'jp-msg-text';
        content.innerHTML = sender === 'bot' ? formatMarkdown(text) : document.createTextNode(text).textContent;

        const time = document.createElement('span');
        time.className = 'jp-msg-time';
        time.textContent = getCurrentTime();

        bubble.appendChild(content);
        bubble.appendChild(time);

        row.appendChild(avatar);
        row.appendChild(bubble);

        messagesContainer.appendChild(row);
        scrollToBottom();
    }

    // Send Message
    async function sendMessage(text) {
        const message = (text || chatInput.value).trim();
        if (!message || isSubmitting) return;

        // Hide suggestions once user interacts
        const suggestions = document.getElementById('jp-chat-suggestions');
        if (suggestions) suggestions.style.display = 'none';

        // Add User Message
        appendMessage('user', message);
        chatInput.value = '';
        isSubmitting = true;
        sendBtn.disabled = true;
        chatInput.disabled = true;

        // Show Typing Indicator
        typingIndicator.style.display = 'flex';
        scrollToBottom();

        try {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '{{ csrf_token() }}';

            const response = await fetch("{{ route('chatbot.message', [], false) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: message, _token: csrfToken })
            });

            const data = await response.json();

            // Hide typing indicator
            typingIndicator.style.display = 'none';

            if (data && data.reply) {
                appendMessage('bot', data.reply);
            } else {
                appendMessage('bot', "I'm here to help! Please check out [Browse Jobs](/browse_job) or [Contact Support](/contact).");
            }
        } catch (error) {
            console.error('Chatbot error:', error);
            typingIndicator.style.display = 'none';
            appendMessage('bot', "Sorry, I had trouble processing that. You can explore [Browse Jobs](/browse_job) or try asking again!");
        } finally {
            isSubmitting = false;
            sendBtn.disabled = false;
            chatInput.disabled = false;
            chatInput.focus();
            scrollToBottom();
        }
    }

    // Submit handler
    chatForm.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage();
    });

    // Enter key sends, Shift+Enter allows newline (if needed)
    chatInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Handle suggestion chips
    messagesContainer.addEventListener('click', function (e) {
        const chip = e.target.closest('.jp-chip');
        if (chip) {
            const prompt = chip.getAttribute('data-prompt');
            if (prompt) {
                sendMessage(prompt);
            }
        }
    });

    // Reset Chat
    resetBtn.addEventListener('click', async function () {
        if (confirm('Clear the conversation and start a new chat?')) {
            try {
                const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '{{ csrf_token() }}';

                await fetch("{{ route('chatbot.reset', [], false) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ _token: csrfToken })
                });
            } catch (err) {
                console.error(err);
            }

            // Reset UI
            messagesContainer.innerHTML = `
                <div class="jp-msg-row jp-msg-bot">
                    <div class="jp-msg-avatar">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    <div class="jp-msg-bubble">
                        <div class="jp-msg-text">
                            👋 <strong>Chat restarted!</strong> How can I help you today?
                        </div>
                        <span class="jp-msg-time">Just now</span>
                    </div>
                </div>
                <div id="jp-chat-suggestions" class="jp-suggestions-container">
                    <span class="jp-suggestion-title">Suggested questions:</span>
                    <div class="jp-suggestion-chips">
                        <button class="jp-chip" data-prompt="Can you recommend a job matching my skills: PHP, MySQL, JavaScript?">🎯 Jobs for PHP & MySQL</button>
                        <button class="jp-chip" data-prompt="What jobs are currently open?">🔍 What jobs are open?</button>
                        <button class="jp-chip" data-prompt="How do I register as a job seeker?">📝 How to register?</button>
                        <button class="jp-chip" data-prompt="How can an employer post a job?">🏢 How to post a job?</button>
                    </div>
                </div>
            `;
            chatInput.value = '';
            chatInput.focus();
        }
    });
});
</script>
