<?php
session_start();
include "db_connect.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";

// Handle Update Form Submission
if (isset($_POST['update'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phoneno  = trim($_POST['phoneno']);

    if ($username && $email && $phoneno) {
        $update = $conn->prepare("UPDATE sign_in SET username=?, email=?, phoneno=? WHERE ID=?");
        $update->bind_param("sssi", $username, $email, $phoneno, $user_id);
        if ($update->execute()) {
            $success = "Profile updated successfully!";
        }
    } else {
        $success = "Please fill all fields!";
    }
}

// Fetch user data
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
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        /* 🌊 Soft blue gradient */
        background: linear-gradient(135deg, #7EB6FF, #A4D4FF, #C9E8FF);
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .profile-container {
        background: rgba(255, 255, 255, 0.9);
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

    h2 {
        margin: 0 0 15px;
        color: #1B4F72; /* Deep soft blue text */
    }

    p {
        margin: 5px 0;
        font-size: 16px;
        color: #34495e;
    }

    .btn {
        display: inline-block;
        margin: 15px 5px 0 5px;
        padding: 12px 25px;
        background: #3498db; /* Vibrant blue button */
        color: #fff;
        text-decoration: none;
        border-radius: 50px;
        transition: 0.3s;
        border: none;
        cursor: pointer;
        font-weight: 500;
    }

    .btn:hover {
        background: #2E86C1;
    }

    .edit-form {
        margin-top: 20px;
        text-align: left;
        display: none;
        animation: fadeIn 0.5s;
    }

    .edit-form input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #b0c4de;
        border-radius: 10px;
        font-size: 16px;
        background: #f8fbff;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 4px solid #3498db;
        background: #eaf3fb;
    }

    .close-link {
        display: inline-block;
        margin-top: 15px;
        color: #1B4F72;
        font-weight: 500;
        text-decoration: none;
        transition: 0.3s;
    }

    .close-link:hover {
        color: #2E86C1;
        text-decoration: underline;
    }
</style>
<script>
function toggleEdit(){
    const form = document.getElementById('editForm');
    form.style.display = (form.style.display === 'block') ? 'none' : 'block';
}

// Show success alert if message exists
<?php if($success): ?>
alert("<?php echo $success; ?>");
<?php endif; ?>
</script>
</head>
<body>

<div class="profile-container">
    <!-- Optional profile photo -->
    <img src="logo.jpeg" alt="Profile Photo" class="profile-photo">

    <h2><?php echo htmlspecialchars($user['username']); ?></h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phoneno']); ?></p>

    <button class="btn" onclick="toggleEdit()">Edit Profile</button>
    <a href="homepage.php" class="btn">Logout</a><br><br>
    <a href="menu.php" class="close-link" id="closeLink">Close</a>

    <form id="editForm" class="edit-form" method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phoneno" value="<?php echo htmlspecialchars($user['phoneno']); ?>" required>

        <button type="submit" name="update" class="btn">Save Changes</button>
    </form>
</div>

</body>
</html>