function funcLoadMsg() {
    fetch('read-msg.php')
        .then(response => response.json())
        .then(messages => {
            const messagesContainer = document.getElementById('messagesContainer');
            if (!messagesContainer) return;

            messagesContainer.innerHTML = '';

            if (!messages || messages.length === 0) {
                messagesContainer.innerHTML = '<div class="empty-message">📭 Нет сообщений</div>';
                return;
            }

            messages.forEach(msg => {
                // const messageDiv = document.createElement('div');
                var msgBlock = `
                    <div class="message" tabindex="0">
                        <div class="message-text">${escapeHtml(msg.text)}</div>
                        <div class="message-date">${msg.date}</div>
                    </div>
                `;
                messagesContainer.insertAdjacentHTML('beforeend', msgBlock);
                // messageDiv.innerHTML = `
                //     <div class="message-header">
                //         <span class="message-id">#${msg.id}</span>
                //         <span class="message-date">${msg.date}</span>
                //     </div>
                //     <div class="message-text">${escapeHtml(msg.text)}</div>
                // `;
            });
        })
        .catch(error => console.error('Ошибка загрузки:', error));
}