const form = document.querySelector('#agent-form');

form?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const messageInput = form.querySelector('[name="message"]');
    const output = document.querySelector('#agent-output');
    const message = messageInput.value.trim();

    if (!message) return;

    output.textContent = 'Đang phân tích yêu cầu...';

    try {
        const { data } = await window.axios.post('/api/agent/chat', {
            message,
            conversation_id: form.dataset.conversationId || null,
        });

        form.dataset.conversationId = data.conversation_id;
        output.textContent = JSON.stringify(data.proposal ?? data, null, 2);
    } catch (error) {
        output.textContent = error.response?.data?.message ?? 'Không thể kết nối Agent.';
    }
});
