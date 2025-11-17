const chatBody = document.getElementById('chatBody');
const chatForm = document.getElementById('chatForm');
const chatInput = document.getElementById('chatInput');
const toggleChat = document.getElementById('toggleChat');
let conversationId = null;
let ticketId = null;

function appendMessage(text, type = 'bot') {
    const wrapper = document.createElement('div');
    wrapper.className = `message ${type}`;
    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.textContent = text;
    wrapper.appendChild(bubble);
    chatBody.appendChild(wrapper);
    chatBody.scrollTop = chatBody.scrollHeight;
}

chatForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const message = chatInput.value.trim();
    if (!message) return;

    appendMessage(message, 'user');
    chatInput.value = '';

    appendMessage('... جاري التفكير', 'bot');

    try {
        const response = await fetch('/chat_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                message,
                conversation_id: conversationId,
                ticket_id: ticketId,
            }),
        });

        const data = await response.json();
        chatBody.lastElementChild.remove();

        if (data.error) {
            appendMessage(data.error, 'bot');
            return;
        }

        conversationId = data.conversation_id;
        ticketId = data.ticket_id;
        appendMessage(data.reply, 'bot');

        if (data.department && data.department !== 'general') {
            appendMessage(`📌 تم تصنيف طلبك إلى قسم: ${data.department}`, 'bot');
        }
    } catch (error) {
        chatBody.lastElementChild.remove();
        appendMessage('حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى.', 'bot');
        console.error(error);
    }
});

if (toggleChat) {
    toggleChat.addEventListener('click', () => {
        const body = document.querySelector('.chat-body');
        const footer = document.querySelector('.chat-footer');
        body.classList.toggle('d-none');
        footer.classList.toggle('d-none');
        toggleChat.textContent = body.classList.contains('d-none') ? '+' : '−';
    });
}
