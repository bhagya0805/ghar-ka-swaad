<?php
session_start();
include "db_connect.php"; // Make sure this file has your DB connection ($conn)

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data from sign_in table
$sql = "SELECT username, email, phoneno FROM sign_in WHERE ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found!";
    exit();
}

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Page</title>
<style>
    body {
        font-family: Arial, sans-serif;
        /* 🌟 Blue + Yellow Gradient */
        background: linear-gradient(135deg, #6EB5FF 0%, #FEEB75 100%);
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .profile-container {
        background: rgba(255, 255, 255, 0.92);
        padding: 35px 30px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        text-align: center;
        width: 380px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
    }

    h2 {
        margin: 0 0 10px 0;
        color: #1B4F72; /* Deep blue heading */
    }

    p {
        margin: 5px 0;
        font-size: 16px;
        color: #333;
    }

    .logout-btn,
    .close-link {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #3498db; /* Button blue */
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
    }

    .logout-btn:hover,
    .close-link:hover {
        background: #2980b9;
    }

    .close-link {
        margin-left: 10px;
    }
</style>
</head>
<body>

<div class="profile-container">
    <!-- Optional profile photo -->
    <!-- <img src="profile_default.png" alt="Profile Photo" class="profile-photo"> -->

    <h2><?php echo htmlspecialchars($user['username']); ?></h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phoneno']); ?></p>

    <a href="homepage.php" class="logout-btn">Logout</a>
    <a href="menu.php" class="close-link" id="closeLink">Close</a>
</div>

</body>
</html>