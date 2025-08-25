
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instagram</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

/* General Body */
body {
  margin: 0;
  font-family: 'Inter', Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding-top: 50px;
  background-color: #fafafa;
  color: #000;
}

/* Dark Mode */
@media (prefers-color-scheme: dark) {
  body { background-color: #000; color: #fff; }
}

/* Container */
.login-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
  max-width: 375px;
  animation: fadeIn 0.8s ease forwards;
  opacity: 0;
}
@keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }

/* Login Card */
.login-box, .signup-box {
  width: 100%;
  background-color: #fff;
  border: 1px solid #dbdbdb;
  padding: 36px 24px 24px;
  display: flex;
  flex-direction: column;
  align-items: center;
  border-radius: 10px;
  margin-bottom: 12px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
@media (prefers-color-scheme: dark) {
  .login-box, .signup-box { background-color: #121212; border: 1px solid #333; box-shadow: 0 2px 4px rgba(0,0,0,0.4); }
}

/* Logo */
.logo {
  background: url('https://www.instagram.com/static/images/web/mobile_nav_type_logo.png/735145cfe0a4.png') no-repeat center;
  background-size: contain;
  width: 175px; height: 51px; margin-bottom: 24px;
}

/* Form */
form { width: 100%; display: flex; flex-direction: column; }
.input-container { position: relative; margin: 6px 0; }

input {
  width: 100%;
  padding: 14px 0;
  background-color: #fafafa;
  border: 1px solid #dbdbdb;
  border-radius: 8px;
  text-align: center;
  font-size: 14px;
  color: #000;
  outline: none;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
  transition: all 0.2s ease;
}
@media (prefers-color-scheme: dark) { input { background-color:#1e1e1e; border:1px solid #333; color:#e4e6eb; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1); } }
input:focus { box-shadow: inset 0 1px 2px rgba(0,0,0,0.1),0 0 3px rgba(0,149,246,0.5); }
input:focus + label, input:not(:placeholder-shown) + label { top:-8px; font-size:11px; color:#8e8e8e; }
label { position:absolute; top:14px; left:0; right:0; text-align:center; font-size:14px; color:#8e8e8e; pointer-events:none; transition:all 0.2s ease; }

/* Error */
.error-message { color:#ed4956; font-size:12px; margin-top:4px; text-align:center; display:none; }

/* Button */
button { margin:12px 0; width:100%; padding:9px; background-color:#0095f6; border:none; border-radius:8px; color:white; font-weight:600; font-size:14px; cursor:pointer; transition:all 0.15s ease; }
button:hover { background-color:#007dc1; } button:active { transform: scale(0.98); }

/* Divider */
.divider { display:flex; align-items:center; width:100%; margin:12px 0; }
.divider::before, .divider::after { content:""; flex:1; height:1px; background:#dbdbdb; }
.divider span { margin:0 18px; color:#8e8e8e; font-weight:500; font-size:12px; }

/* Social Links */
.social-login, .forgot { font-size:12px; text-decoration:none; margin-top:10px; display:block; text-align:center; color:#385185; }
.social-login:hover, .forgot:hover { text-decoration:underline; }

/* Footer & App */
.get-app, footer { text-align:center; font-size:12px; margin-top:15px; }

/* Typing Dots */
.typing-dots { display:inline-block; width:6px; height:6px; background:#000; border-radius:50%; margin:0 2px; opacity:0; animation: blink 1.2s infinite; }
@media (prefers-color-scheme: dark) { .typing-dots { background-color: #e4e6eb; } }
.typing-dots:nth-child(1){ animation-delay:0s;} .typing-dots:nth-child(2){ animation-delay:0.2s;} .typing-dots:nth-child(3){ animation-delay:0.4s;}
@keyframes blink {0%,80%,100%{opacity:0} 40%{opacity:1} }
</style>
</head>
<body>

<div class="login-container">
  <div class="login-box">
    <div class="logo"></div>
    <form id="loginForm" method="POST" action="login.php">
      <div class="input-container">
        <input type="text" name="username" placeholder=" " required>
        <label>Phone number, username, or email</label>
      </div>
      <div class="input-container">
        <input type="password" name="password" placeholder=" " required id="passwordInput">
        <label>Password</label>
        <div id="typingDots" style="display:none; text-align:center; margin-top:5px;">
          <span class="typing-dots"></span><span class="typing-dots"></span><span class="typing-dots"></span>
        </div>
      </div>
      <div class="error-message" id="errorMessage">Invalid username or password.</div>
      <button type="submit">Log In</button>
    </form>
    <div class="divider"><span>OR</span></div>
    <a class="social-login" href="#">Log in with Facebook</a>
    <a class="forgot" href="#">Forgot password?</a>
  </div>

  <div class="signup-box">
    Don't have an account? <a href="#">Sign up</a>
  </div>

  <div class="get-app">
    <p>Get the app.</p>
    <img src="https://www.instagram.com/static/images/appstore-install-badges/badge_ios_english_en.png" width="136">
    <img src="https://www.instagram.com/static/images/appstore-install-badges/badge_android_english_en.png" width="136">
  </div>

  <footer>© 2025 Instagram</footer>
</div>

<script>
const passwordInput = document.getElementById('passwordInput');
const typingDots = document.getElementById('typingDots');

passwordInput.addEventListener('input', () => {
  typingDots.style.display = passwordInput.value ? 'block' : 'none';
});
</script>

</body>
</html>
