let lastCount = 0;

function funcMsgUpdate() {
    fetch('read-msg.php')
        .then(res => res.json())
        .then(data => {
            const newCount = data.length;
            if (newCount !== lastCount) {
                // console.log(`Изменение: ${lastCount} → ${newCount}`);
                lastCount = newCount;
                // Твой код здесь
                funcLoadMsg();
            }
        });
}

setInterval(funcMsgUpdate, 1000);
funcLoadMsg();