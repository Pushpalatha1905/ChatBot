function sendMsg() {
    const msg = document.getElementById('msg').value;
    const chat = document.getElementById('chat');

    chat.innerHTML += `<div><b>You:</b> ${msg}</div>`;

    fetch('chat/process.php', {
        method: 'POST',
        body: new URLSearchParams({ message: msg })
    })
    .then(res => res.text())
    .then(res => {
        chat.innerHTML += `<div><b>Bot:</b> ${res}</div>`;
        document.getElementById('msg').value = '';
    });
}

function logout() {
    window.location.href = 'logout.php';
}

window.onload = () => {
    fetch('chat/messages.php')
    .then(res => res.json())
    .then(data => {
        const chat = document.getElementById('chat');
        data.forEach(row => {
            chat.innerHTML += `<div><b>You:</b> ${row.message}</div>`;
            chat.innerHTML += `<div><b>Bot:</b> ${row.response}</div>`;
        });
    });
}
