
function funcSendMsg() {
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const message = messageInput.value.trim();

    if (!message) {
        // alert('Пожалуйста, введите сообщение');
        return;
    }

    sendBtn.style.opacity = '0.5';
    sendBtn.style.pointerEvents = 'none';

    fetch('save-msg.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ message: message })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                funcLoadMsg();
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            // alert('Ошибка при отправке сообщения');
        })
        .finally(() => {
            sendBtn.style.opacity = '1';
            sendBtn.style.pointerEvents = 'auto';
        });
}