<?php
// Allowed admins and password
$allowed_admins = ['bhagya', 'kavya', 'nilanshu'];
$correct_password = 'gks';

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = $_POST['admin'];
    $password = $_POST['password'];

    if (in_array($admin, $allowed_admins) && $password === $correct_password) {
        header("Location: dashboard.php?admin=" . urlencode($admin));
        exit;
    } else {
        $login_error = "Invalid Admin Name or Password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - Ghar Ka Swad</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }
    body {
        min-height: 100vh;
        background: linear-gradient(135deg,#a1c4fd 0%,#c2e9fb 40%,#fbc2eb 80%,#fad0c4 100%);
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 50px 20px;
        overflow-y: auto;
    }
    .container {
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
    .error-message {
        color: #e11d48;
        font-weight: 600;
        margin-bottom: 15px;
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
    }
    .submit-btn:hover {
        background: linear-gradient(90deg,#6b21a8,#fbc2eb);
        transform: scale(1.05);
    }
</style>
</head>
<body>
<div class="container">
    <div class="logo-container">
        <img src="logo.jpeg" alt="Logo" />
    </div>
    <h2>Admin Login</h2>
    <?php if ($login_error): ?>
        <p class="error-message"><?= htmlspecialchars($login_error) ?></p>
    <?php endif; ?>
    <form method="POST" onsubmit="return validateAdminForm()">
        <div class="input-box">
            <label for="admin-name">ADMIN Name</label>
            <input 
                type="text" 
                id="admin-name" 
                name="admin" 
                placeholder="Enter your AdminName" 
                pattern="[A-Za-z\s]+" 
                title="Only letters and spaces allowed, no numbers" 
                required>
        </div>
        <div class="input-box">
            <label for="password">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Enter your password" 
                required>
        </div>
        <button type="submit" class="submit-btn">Login</button>
    </form>
</div>

<script>
function validateAdminForm() {
    const adminInput = document.getElementById('admin-name');
    const pattern = /^[A-Za-z\s]+$/;
    if (!pattern.test(adminInput.value.trim())) {
        alert("Admin Name must contain only letters and spaces, no numbers or special characters.");
        adminInput.focus();
        return false;
    }
    return true;
}
</script>
</body>
</html>
