<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CR ChatBot Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }

    body {
      background: #e0e5ec;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-box {
      width: 350px;
      background: #e0e5ec;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
      text-align: center;
    }

    .login-box h2 {
      margin-bottom: 30px;
      color: #333;
    }

    .login-box input {
      width: 100%;
      padding: 12px 20px;
      margin: 10px 0;
      border: none;
      border-radius: 12px;
      background: #e0e5ec;
      box-shadow: inset 6px 6px 10px #bebebe, inset -6px -6px 10px #ffffff;
      font-size: 16px;
      outline: none;
      transition: 0.3s;
    }

    .login-box input:focus {
      box-shadow: inset 2px 2px 6px #bebebe, inset -2px -2px 6px #ffffff;
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      margin-bottom: 5px;
      border: none;
      border-radius: 12px;
      background: #e0e5ec;
      box-shadow: 6px 6px 15px #bebebe, -6px -6px 15px #ffffff;
      font-weight: bold;
      color: #333;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .login-box button:hover {
      box-shadow: inset 2px 2px 6px #bebebe, inset -2px -2px 6px #ffffff;
    }

    .login-box p {
      margin-top: 10px;
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>
<div class="login-box">
  <h2>CR Login / Register</h2>
  <input type="text" id="username" placeholder="Username"><br>
  <input type="password" id="password" placeholder="Password"><br>
  <button onclick="login()">Login</button>
  <button onclick="register()">Register</button>
  <p>💡 CR helps only with computer repair issues!</p>
</div>

<script>
function login() {
  fetch('auth/login.php', {
    method: 'POST',
    body: new URLSearchParams({
      username: username.value,
      password: password.value
    })
  }).then(res => res.text()).then(res => {
    if(res === 'success') window.location.href = 'dashboard.php';
    else alert("❌ Login failed");
  });
}

function register() {
  fetch('auth/register.php', {
    method: 'POST',
    body: new URLSearchParams({
      username: username.value,
      password: password.value
    })
  }).then(res => res.text()).then(res => {
    if(res === 'registered') alert("✅ Registered! Please login.");
    else alert("⚠️ Username exists or error.");
  });
}
</script>
</body>
</html>
