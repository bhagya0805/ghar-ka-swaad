<?php
session_start();
include "db_connect.php"; // Ensure this file contains $conn for DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Secure query using prepared statements
    $sql = "SELECT ID, password FROM sign_in WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Direct password comparison (not secure for production)
        if ($password === $row["password"]) {
            $_SESSION["user_id"] = $row["ID"];
            echo "<script>alert('Login successful!'); window.location.href='menu.php';</script>";
            exit();
        } else {
            echo "<script>alert('Invalid password.'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.location.href='login.php';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Ghar Ka Swad</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}

body {
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#a1c4fd 0%,#c2e9fb 40%,#fbc2eb 80%,#fad0c4 100%);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 50px 20px;
    overflow: hidden;
}

/* === Bubble Animation === */
.bubbles {
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
}
.bubbles span {
    position: absolute;
    bottom: -100px;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    animation: rise linear infinite;
}
@keyframes rise {
    0%   {transform: translateY(0) scale(1);}
    100% {transform: translateY(-110vh) scale(0.5);}
}

/* === Login Container === */
.container {
    position: relative;
    z-index: 1;
    width: 420px;
    background: rgba(255,255,255,0.88);
    padding: 35px 40px;
    border-radius: 20px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.25);
    backdrop-filter: blur(8px);
    text-align: center;
    border: 3px solid rgba(255,255,255,0.4);
}

.logo-container img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    margin-bottom: 18px;
    border-radius: 20%;
    border: 4px solid #a1c4fd;
    box-shadow: 0 0 12px rgba(0,0,0,0.2);
}

h2 {
    margin-bottom: 25px;
    font-weight: 600;
    color: #6b21a8;
    letter-spacing: 1px;
}

.input-box {
    margin-bottom: 18px;
    text-align: left;
}

.input-box label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #444;
}

.input-box input {
    width: 100%;
    padding: 12px;
    border: 2px solid #a1c4fd;
    border-radius: 12px;
    font-size: 15px;
    background: rgba(255,255,255,0.95);
    transition: 0.3s;
}
.input-box input:focus {
    border-color: #6b21a8;
    box-shadow: 0 0 10px rgba(107,33,168,0.4);
    background: #ffffff;
}

.error {
    color: #e11d48;
    font-size: 13px;
    font-weight: 600;
}

.submit-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg,#a1c4fd,#fbc2eb);
    border: none;
    border-radius: 25px;
    color: #fff;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s ease;
    margin-top: 10px;
}
.submit-btn:hover {
    background: linear-gradient(90deg,#6b21a8,#fbc2eb);
    transform: scale(1.05);
}

.links {
    margin-top: 20px;
}
.links a {
    color: #6b21a8;
    text-decoration: none;
    font-weight: 600;
}
.links a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<!-- Bubble elements -->
<div class="bubbles" id="bubbleContainer"></div>

<div class="container">
    <div class="logo-container">
        <img src="logo.jpeg" alt="Logo">
    </div>

    <h2>Login</h2>

    <form id="loginForm" action="" method="POST" onsubmit="return validateLoginForm()">
        <div class="input-box">
            <label for="email">E-mail</label>
            <input type="text" id="email" name="email" placeholder="Enter your email" required>
            <span class="error" id="loginUsernameError"></span>
        </div>
        <div class="input-box">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <span class="error" id="loginPasswordError"></span>
        </div>
        <button type="submit" class="submit-btn">Login</button>
        <div class="links">
            <a href="sign_in.php">Don't have an account? Register Now</a>
        </div>
    </form>
</div>

<script>
// ==== Bubble creation ====
// Faster start and quicker rise
const bubbleContainer = document.getElementById('bubbleContainer');
for(let i=0;i<25;i++){
    const bubble = document.createElement('span');
    let size = Math.random()*60 + 20; // 20–80px
    bubble.style.width  = size + 'px';
    bubble.style.height = size + 'px';
    bubble.style.left   = Math.random()*100 + '%';
    // ⏩ Faster rising duration (4–8s)
    bubble.style.animationDuration = (4 + Math.random()*4) + 's';
    // ⏩ Much smaller delay (0–2s)
    bubble.style.animationDelay    = Math.random()*2 + 's';
    bubbleContainer.appendChild(bubble);
}

// ==== Form Validation ====
function validateLoginForm() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
    let valid = true;

    document.getElementById("loginUsernameError").innerHTML = "";
    document.getElementById("loginPasswordError").innerHTML = "";

    if (email.length < 8) {
        document.getElementById("loginUsernameError").innerHTML = "Email must be at least 8 characters.";
        valid = false;
    }

    if (password.length < 6) {
        document.getElementById("loginPasswordError").innerHTML = "Password must be at least 6 characters.";
        valid = false;
    }
    return valid;
}
</script>

</body>
</html>