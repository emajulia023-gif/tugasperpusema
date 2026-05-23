<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #0c3b6f, #0c3b6f);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CONTAINER */
.login-container {
    width: 900px;
    height: 500px;
    background: white;
    border-radius: 20px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

/* LEFT */
.left {
    width: 50%;
    background: linear-gradient(135deg, #0c3b6f, #0c3b6f);
    color: white;
    padding: 50px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.left h1 {
    font-size: 36px;
}

.left p {
    font-size: 14px;
    opacity: 0.8;
}

/* CIRCLE */
.circle1, .circle2 {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
}

.circle1 {
    width: 150px;
    height: 150px;
    bottom: 40px;
    left: 30px;
}

.circle2 {
    width: 100px;
    height: 100px;
    bottom: 120px;
    left: 120px;
}

/* RIGHT */
.right {
    width: 50%;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right h2 {
    margin-bottom: 20px;
}

/* INPUT */
.input-group {
    margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* OPTIONS */
.options {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 20px;
}

.options a {
    text-decoration: none;
    color: #0c3b6f;
}

/* BUTTON */
.btn {
    padding: 12px;
    border-radius: 6px;
    border: none;
    margin-bottom: 10px;
    cursor: pointer;
}

.btn-primary {
    background: #0c3b6f;
    color: white;
}

.btn-outline {
    border: 1px solid #0c3b6f;
    background: transparent;
    color: #0c3b6f;
}

.btn-link {
    display: inline-block; /* ⬅️ biar gak full lebar */
    text-align: center;
    padding: 8px 16px; /* ⬅️ lebih kecil */
    border-radius: 6px;
    border: 1px solid #0c3b6f;
    color: #0c3b6f;
    text-decoration: none;
    margin-top: 5px;
    font-size: 13px; /* ⬅️ kecilin teks */
    transition: 0.3s;
}

.btn-link:hover {
    background: #0c3b6f;
    color: white;
}
/* ERROR */
.error {
    color: red;
    font-size: 12px;
    margin-bottom: 10px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .login-container {
        flex-direction: column;
        height: auto;
        width: 90%;
    }

    .left, .right {
        width: 100%;
    }
}
</style>

</head>
<body>

<div class="login-container">

    <!-- LEFT -->
    <div class="left">
        <h1>WELCOME</h1>
        <p>Masuk untuk melanjutkan ke sistem perpustakaan digital.</p>

        <div class="circle1"></div>
        <div class="circle2"></div>
    </div>

    <!-- RIGHT -->
    <div class="right">
        <h2>Sign in</h2>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <!-- EMAIL -->
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- OPTIONS -->
            <div class="options">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="#">Forgot Password?</a>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-primary">Sign in</button>
            <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
        </form>
    </div>

</div>

</body>
</html>