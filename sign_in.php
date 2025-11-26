<?php
// ===== Database connection =====
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "gks";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

date_default_timezone_set('Asia/Kolkata'); // Set timezone
$currentDate = date("Y-m-d");
$currentTime = date("H:i");

// ===== Handle form submission =====
if (isset($_POST['submit'])) {
    $username        = $_POST['username'];
    $email           = $_POST['email'];
    $phone           = $_POST['phoneno'];
    $password        = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    $date            = $currentDate;
    $time            = $currentTime;

    if ($password != $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $username = $conn->real_escape_string($username);
        $email    = $conn->real_escape_string($email);
        $phone    = $conn->real_escape_string($phone);
        $password = $conn->real_escape_string($password);

        $sql = "INSERT INTO sign_in (username, email, phoneno, password, date, time)
                VALUES ('$username', '$email', '$phone', '$password', '$date', '$time')";

        if ($conn->query($sql)) {
            echo "<script>
                    alert('Registration successful!');
                    window.location.href='freemenu.php';
                  </script>";
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - Ghar Ka Swad</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}

body {
    min-height: 100vh;               /* allow scrolling if needed */
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#a1c4fd 0%,#c2e9fb 40%,#fbc2eb 80%,#fad0c4 100%);
    padding: 50px 20px;              /* space for scroll */
    display: flex;
    justify-content: center;
    align-items: flex-start;         /* top aligned for scrolling */
    overflow-y: auto;                /* ✅ Enable scrolling */
}

/* === Bubble Animation === */
.bubbles {
    position: fixed;                 /* behind content */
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
    animation: rise 1s infinite ease-in;
}
@keyframes rise {
    0%   {transform: translateY(0) scale(1);}
    100% {transform: translateY(-110vh) scale(0.5);}
}

/* === Sign Up Container === */
.container {
    position: relative;
    z-index: 1;
    width: 450px;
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
</style>
</head>
<body>

<!-- Bubble elements -->
<div class="bubbles" id="bubbleContainer"></div>

<div class="container">
    <div class="logo-container">
        <img src="logo.jpeg" alt="Logo">
    </div>

    <h2>Sign Up</h2>

    <form id="registerForm" action="" method="POST" onsubmit="return validateForm()">
        <div class="input-box">
            <label>Current Date</label>
            <input type="text" name="date" value="<?php echo $currentDate; ?>" readonly>
        </div>

        <div class="input-box">
            <label>Current Time</label>
            <input type="text" name="time" value="<?php echo $currentTime; ?>" readonly>
        </div>

        <div class="input-box">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>
            <span id="usernameError" class="error"></span>
        </div>

        <div class="input-box">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            <span id="emailError" class="error"></span>
        </div>

        <div class="input-box">
            <label for="phoneno">Phone Number</label>
            <input type="tel" id="phoneno" name="phoneno" placeholder="Enter your phone number" required>
            <span id="phoneError" class="error"></span>
        </div>

        <div class="input-box">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <span id="passwordError" class="error"></span>
        </div>

        <div class="input-box">
            <label for="confirmPassword">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirm-password" placeholder="Confirm your password" required>
            <span id="confirmPasswordError" class="error"></span>
        </div>

        <button type="submit" name="submit" class="submit-btn">Register</button>
    </form>
</div>

<script>
// ==== Bubble creation ====
// Faster start + shorter delay for quicker rise
const bubbleContainer = document.getElementById('bubbleContainer');
for(let i=0;i<25;i++){
    const bubble = document.createElement('span');
    let size = Math.random()*60 + 20; // 20-80px
    bubble.style.width  = size + 'px';
    bubble.style.height = size + 'px';
    bubble.style.left   = Math.random()*100 + '%';
    bubble.style.animationDuration = (4 + Math.random()*4) + 's'; // ⏩ 4–8s faster rise
    bubble.style.animationDelay    = Math.random()*2 + 's';      // ⏩ only 0–2s delay
    bubbleContainer.appendChild(bubble);
}

// ==== Form Validation ====
function validateForm() {
    let valid = true;
    document.getElementById("usernameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("phoneError").innerHTML = "";
    document.getElementById("passwordError").innerHTML = "";
    document.getElementById("confirmPasswordError").innerHTML = "";

    let username = document.getElementById("username").value.trim();
    let email    = document.getElementById("email").value.trim();
    let phone    = document.getElementById("phoneno").value.trim();
    let password = document.getElementById("password").value;
    let confirm  = document.getElementById("confirmPassword").value;

    let namePattern = /^[A-Za-z\s]+$/;
    if (!namePattern.test(username)) {
        document.getElementById("usernameError").innerHTML = "Username must contain letters only.";
        valid = false;
    } else if (username.length < 3) {
        document.getElementById("usernameError").innerHTML = "Username must be at least 3 characters.";
        valid = false;
    }

    let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Invalid email format.";
        valid = false;
    }

    let phonePattern = /^[987]\d{9}$/;
    if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerHTML =
            "Phone must be 10 digits starting with 9,8, or 7.";
        valid = false;
    }

    if (password.length < 6) {
        document.getElementById("passwordError").innerHTML = "Password must be at least 6 characters.";
        valid = false;
    }

    if (password !== confirm) {
        document.getElementById("confirmPasswordError").innerHTML = "Passwords do not match.";
        valid = false;
    }
    return valid;
}
</script>

</body>
</html>