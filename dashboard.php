<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
include("config/db.php");

// Fetch previous messages
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM messages WHERE user_id = $user_id ORDER BY created_at ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chatbot Dashboard</title>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.2/dist/index.min.js"></script>
    <style>
  body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #d3cce3, #e9e4f0); /* soft gradient */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .container {
    width: 90%;
    max-width: 700px;
    background: #ecf0f3;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 10px 10px 20px #c3c6d1, -10px -10px 20px #ffffff;
  }

  h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
  }

  #chatBox {
    height: 400px;
    overflow-y: auto;
    padding: 15px;
    background: #f4f4f4;
    border-radius: 15px;
    box-shadow: inset 5px 5px 10px #d1d1d1, inset -5px -5px 10px #ffffff;
  }

  #chatBox div {
    margin-bottom: 10px;
  }

  .user {
    color: blue;
    font-weight: bold;
  }

  .bot {
    color: green;
    font-weight: bold;
  }

  .input-area {
    margin-top: 20px;
    display: flex;
    gap: 10px;
  }

  #message {
    flex: 1;
    padding: 10px;
    border-radius: 12px;
    border: none;
    box-shadow: inset 5px 5px 10px #d1d1d1, inset -5px -5px 10px #ffffff;
  }

  button {
    padding: 10px 16px;
    background: #ecf0f3;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 5px 5px 10px #c3c6d1, -5px -5px 10px #ffffff;
    transition: 0.2s ease;
  }

  button:hover {
    transform: scale(1.05);
    background: #dde1e7;
  }

  .logout {
    text-align: right;
    margin-top: -20px;
  }

  .logout a {
    color: red;
    font-weight: bold;
    text-decoration: none;
  }

  @media (max-width: 600px) {
    .container {
      width: 95%;
      padding: 20px;
    }

    #chatBox {
      height: 300px;
    }
  }
</style>

</head>
<body>

<div class="container">
  <div class="logout">
    <a href="logout.php">Logout</a>
  </div>
  <h2>Welcome to ChatBot 🤖</h2>
  <div id="chatBox">
    <?php
    include("config/db.php");
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM messages WHERE user_id = $user_id ORDER BY created_at ASC");
    while ($row = $result->fetch_assoc()):
    ?>
      <div><span class="user">You:</span> <?= htmlspecialchars($row['message']) ?></div>
      <div><span class="bot">Bot:</span> <?= htmlspecialchars($row['response']) ?></div>
    <?php endwhile; ?>
  </div>
  <div class="input-area">
    <input type="text" id="message" placeholder="Type your message..." />
    <button id="emojiBtn">😊</button>
    <button onclick="sendMessage()">Send</button>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.2/dist/index.min.js"></script>
<script>
const button = document.querySelector('#emojiBtn');
const picker = new EmojiButton();
picker.on('emoji', emoji => {
  document.querySelector('#message').value += emoji;
});
button.addEventListener('click', () => picker.togglePicker(button));

function sendMessage() 
// ✅ Trigger send on Enter key
document.getElementById("message").addEventListener("keypress", function(e) {
  if (e.key === "Enter") {
    e.preventDefault(); // Prevent form submission if inside form
    sendMessage();      // Call your existing send function
  }
});
{
  const msg = document.getElementById("message").value.trim();
  if (!msg) return;

  const chatBox = document.getElementById("chatBox");
  chatBox.innerHTML += `<div><span class="user">You:</span> ${msg}</div>`;

  // Typing effect
  const typing = document.createElement("div");
  typing.innerHTML = `<span class="bot">Bot:</span> <i>Typing...</i>`;
  typing.id = "typing";
  chatBox.appendChild(typing);
  chatBox.scrollTop = chatBox.scrollHeight;

  fetch("chat/process.php", {
    method: "POST",
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: "message=" + encodeURIComponent(msg)
  })
  .then(res => res.text())
  .then(reply => {
    document.getElementById("typing")?.remove();
    chatBox.innerHTML += `<div><span class="bot">Bot:</span> ${reply}</div>`;
    chatBox.scrollTop = chatBox.scrollHeight;
  });

  document.getElementById("message").value = "";
}
</script>
</body>
</html>
