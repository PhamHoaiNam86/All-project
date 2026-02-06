// Chatbox Widget
(function() {
    let chatboxOpen = false;
    let chatHistoryLoaded = false;

    // Tạo HTML cho chatbox
    function createChatbox() {
        // Tạo floating button (icon)
        const floatingButtonHTML = `
            <div id="chatbox-floating-button" class="chatbox-floating-button">
                <i class="bi bi-chat-dots"></i>
            </div>
        `;
        
        // Tạo chatbox widget (ẩn ban đầu)
        const chatboxHTML = `
            <div id="chatbox-widget" class="chatbox-widget" style="display: none;">
                <div id="chatbox-header" class="chatbox-header">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-robot me-2"></i>
                        <strong>Chat hỗ trợ</strong>
                    </div>
                    <button id="chatbox-close" class="btn btn-sm">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div id="chatbox-body" class="chatbox-body">
                    <div id="chatbox-messages" class="chatbox-messages"></div>
                    <div class="chatbox-input-container">
                        <input type="text" id="chatbox-input" class="form-control" placeholder="Nhập câu hỏi của bạn...">
                        <button id="chatbox-send" class="btn btn-primary btn-sm">
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', floatingButtonHTML);
        document.body.insertAdjacentHTML('beforeend', chatboxHTML);
    }

    // Mở chatbox
    function openChatbox() {
        chatboxOpen = true;
        const floatingButton = document.getElementById('chatbox-floating-button');
        const chatboxWidget = document.getElementById('chatbox-widget');
        
        if (floatingButton) floatingButton.style.display = 'none';
        if (chatboxWidget) chatboxWidget.style.display = 'flex';
        
        // Load lịch sử khi mở lần đầu
        if (!chatHistoryLoaded) {
            loadChatHistory();
            chatHistoryLoaded = true;
        }
        
        // Focus vào input khi mở chatbox
        setTimeout(() => {
            const input = document.getElementById('chatbox-input');
            if (input) {
                input.focus();
            }
        }, 100);
    }

    // Đóng chatbox
    function closeChatbox() {
        chatboxOpen = false;
        const floatingButton = document.getElementById('chatbox-floating-button');
        const chatboxWidget = document.getElementById('chatbox-widget');
        
        if (floatingButton) floatingButton.style.display = 'flex';
        if (chatboxWidget) chatboxWidget.style.display = 'none';
    }

    // Thêm tin nhắn vào chatbox
    function addMessage(message, isUser = true) {
        const messagesContainer = document.getElementById('chatbox-messages');
        if (!messagesContainer) return;
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbox-message ${isUser ? 'user-message' : 'bot-message'}`;
        
        const messageContent = document.createElement('div');
        messageContent.className = 'message-content';
        messageContent.textContent = message;
        messageDiv.appendChild(messageContent);
        
        messagesContainer.appendChild(messageDiv);
        
        // Scroll xuống cuối với delay nhỏ để đảm bảo DOM đã render
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 10);
    }

    // Gửi tin nhắn
    async function sendMessage() {
        const input = document.getElementById('chatbox-input');
        const message = input.value.trim();
        
        if (!message) return;

        // Disable input và button trong lúc gửi
        input.disabled = true;
        const sendButton = document.getElementById('chatbox-send');
        sendButton.disabled = true;

        // Hiển thị tin nhắn của user
        addMessage(message, true);
        input.value = '';

        // Hiển thị typing indicator
        addTypingIndicator();

        try {
            const response = await fetch('/api/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            
            // Xóa typing indicator
            removeTypingIndicator();
            
            // Hiển thị phản hồi
            if (data.response) {
                // Chuyển đổi \n thành <br> để hiển thị xuống dòng
                const formattedResponse = data.response.replace(/\n/g, '<br>');
                addMessageFormatted(formattedResponse, false);
            }
        } catch (error) {
            removeTypingIndicator();
            addMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại sau!', false);
        } finally {
            // Enable lại input và button, focus vào input
            input.disabled = false;
            sendButton.disabled = false;
            input.focus();
        }
    }

    // Thêm tin nhắn với định dạng HTML
    function addMessageFormatted(message, isUser = true) {
        const messagesContainer = document.getElementById('chatbox-messages');
        if (!messagesContainer) return;
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbox-message ${isUser ? 'user-message' : 'bot-message'}`;
        
        const messageContent = document.createElement('div');
        messageContent.className = 'message-content';
        messageContent.innerHTML = message;
        messageDiv.appendChild(messageContent);
        
        messagesContainer.appendChild(messageDiv);
        
        // Scroll xuống cuối với delay nhỏ để đảm bảo DOM đã render
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 10);
    }

    // Hiển thị typing indicator
    function addTypingIndicator() {
        const messagesContainer = document.getElementById('chatbox-messages');
        if (!messagesContainer) return;
        
        const typingDiv = document.createElement('div');
        typingDiv.id = 'typing-indicator';
        typingDiv.className = 'chatbox-message bot-message';
        typingDiv.innerHTML = '<div class="message-content">Đang soạn tin...</div>';
        messagesContainer.appendChild(typingDiv);
        
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 10);
    }

    // Xóa typing indicator
    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Load lịch sử chat
    async function loadChatHistory() {
        try {
            const response = await fetch('/api/chat/history');
            const history = await response.json();
            
            if (history && history.length > 0) {
                history.forEach(item => {
                    addMessage(item.message, true);
                    addMessageFormatted(item.response.replace(/\n/g, '<br>'), false);
                });
            } else {
                // Tin nhắn chào mừng
                addMessage('Xin chào! Tôi là trợ lý AI. Tôi có thể giúp gì cho bạn?', false);
            }
        } catch (error) {
            addMessage('Xin chào! Tôi là trợ lý AI. Tôi có thể giúp gì cho bạn?', false);
        }
    }

    // Khởi tạo chatbox
    function initChatbox() {
        createChatbox();

        // Event listeners
        const floatingButton = document.getElementById('chatbox-floating-button');
        const closeButton = document.getElementById('chatbox-close');
        const sendButton = document.getElementById('chatbox-send');
        const input = document.getElementById('chatbox-input');
        
        if (floatingButton) {
            floatingButton.addEventListener('click', openChatbox);
        }
        
        if (closeButton) {
            closeButton.addEventListener('click', closeChatbox);
        }
        
        if (sendButton) {
            sendButton.addEventListener('click', sendMessage);
        }
        
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
        }
    }

    // Chờ DOM load xong
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChatbox);
    } else {
        initChatbox();
    }
})();

