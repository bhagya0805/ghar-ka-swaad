<?php
session_start();
include "db_connect.php"; 
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;

if (!$username && $user_id) {
    $stmt = $conn->prepare("SELECT username FROM sign_in WHERE ID = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $username = $row['username'];
    } else {
        header("Location: login.php");
        exit();
    }
    $stmt->close();
}

$price      = isset($_GET['price']) ? floatval($_GET['price']) : 0.00;
$order_type = isset($_GET['type']) ? $_GET['type'] : "Lunch";

date_default_timezone_set('Asia/Kolkata');
$date = date("Y-m-d");
$time = date("H:i");

$message = "";

if (isset($_POST['submit'])) {
    $mobile   = trim($_POST['mobile']);
    $location = trim($_POST['location']);
    $payment  = trim($_POST['payment']);
    $price    = floatval($_POST['price']);

    if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
        $message = "❌ Invalid mobile number! Must be 10 digits and start with 6-9.";
    } elseif (empty($location) || empty($payment)) {
        $message = "❌ Please fill address and payment method.";
    } else {
        $insert = $conn->prepare("INSERT INTO freelunch_order (`date`, `time`, username, mobile, location, payment, price, order_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($insert === false) {
            $message = "❌ Prepare failed: " . $conn->error;
        } else {
            $insert->bind_param("ssssssds", $date, $time, $username, $mobile, $location, $payment, $price, $order_type);
            if ($insert->execute()) {
                header("Location: freebill_lunch.php?username=" . urlencode($username) . "&date=" . urlencode($date));
                exit();
            } else {
                $message = "❌ Insert failed: " . $insert->error;
            }
            $insert->close();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($order_type); ?> Order & Payment</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* ===== BODY & BACKGROUND ===== */
body {
    margin: 0;
    padding: 0;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #fef5e7, #a8def0, #2c7fb8);
    background-size: 400% 400%;
    animation: gradientBG 30s ease infinite;
    overflow-x: hidden;
    min-height: 100vh;
    position: relative;
}

/* Animated gradient background */
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ===== FLOATING BUBBLES ===== */
.bubble {
    position: absolute;
    bottom: -50px;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    opacity: 0.6;
    animation: rise 15s infinite ease-in;
}
@keyframes rise {
    0% { transform: translateY(0) scale(0.5); opacity:0.5; }
    50% { opacity:0.8; }
    100% { transform: translateY(-120vh) scale(1); opacity:0; }
}

/* ===== LOGO TOP-RIGHT ===== */
.logo {
    position: fixed;
    top: 20px;
    right: 20px;
    width: 70px;
    height: auto;
    z-index: 1000;
}

/* ===== CARD ===== */
.card {
    width: 450px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(12px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    border: 2px solid rgba(255,255,255,0.5);
    position: relative;
}

/* ===== HEADING & MESSAGES ===== */
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
    font-size: 24px;
}

.msg {
    margin-top: 14px;
    padding: 10px;
    border-radius: 10px;
    color: #fff;
    background: #e74c3c;
    text-align: center;
}
.msg.success { background: #27ae60; }

/* ===== FORM ELEMENTS ===== */
label { display: block; margin-top: 12px; font-weight: 500; color: #333; }
input[type="text"], textarea, select {
    width: 90%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 20px;
    border: 1px solid #ccc;
    font-size: 14px;
    background: rgba(255,255,255,0.9);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
input:focus, textarea:focus, select:focus {
    border-color: #2c7fb8;
    box-shadow: 0 0 10px rgba(44,127,184,0.6);
    outline: none;
}
textarea { min-height: 70px; resize: vertical; }
.static { background: #d0e8ff; padding: 12px; border-radius: 20px; border: 1px solid #a0c8ff; font-weight: 600; margin-top: 6px; }

/* ===== PRICE ===== */
.price {
    font-weight: 900;
    font-size: 28px; /* Bigger size */
    margin-top: 20px;
    text-align: center;
    background: linear-gradient(90deg, #080500ff, #00060aff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

/* ===== BUTTON ===== */
button {
    width: 100%;
    padding: 14px;
    border-radius: 20px;
    border: none;
    background: linear-gradient(135deg,#fef5e7,#2c7fb8);
    color: #333;
    font-weight: 600;
    margin-top: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover {
    background: linear-gradient(135deg,#2c7fb8,#fef5e7);
    transform: scale(1.03);
}
</style>
</head>
<body>

<!-- Floating Bubbles -->
<?php 
for($i=0;$i<15;$i++){
    $size = rand(10, 40);
    $left = rand(0, 100);
    $delay = rand(0, 15);
    echo "<div class='bubble' style='width:{$size}px; height:{$size}px; left:{$left}%; animation-delay:{$delay}s;'></div>";
}
?>

<img src="logo.jpeg" class="logo" alt="Logo">

<div class="card">
    <h2>Place Your <?php echo htmlspecialchars($order_type); ?> Order</h2>

    <?php if ($message): ?>
        <div class="msg <?php echo (strpos($message,'❌')===false)?'success':''; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <label>Date of Order:</label>
        <input type="text" value="<?php echo htmlspecialchars($date); ?>" readonly>

        <label>Time of Order:</label>
        <input type="text" value="<?php echo htmlspecialchars($time); ?>" readonly>

        <label>Type of Order:</label>
        <input type="text" value="<?php echo htmlspecialchars($order_type); ?>" readonly>

        <label>Name (Signed-in user):</label>
        <div class="static"><strong><?php echo htmlspecialchars($username); ?></strong></div>

        <label>Mobile:</label>
        <input type="text" name="mobile" placeholder="10 digit number" pattern="[0-9]{10}" required>

        <label>Address:</label>
        <textarea name="location" placeholder="Enter your address" required></textarea>

        <label>Payment Method:</label>
        <select name="payment" required>
            <option value="">--Select Payment--</option>
            <option value="UPI">UPI</option>
            <option value="GPay">GPay</option>
            <option value="Paytm">Paytm</option>
            <option value="Cash">Cash on Delivery</option>
        </select>

        <div class="price">Total Price: ₹<?php echo number_format($price, 2); ?></div>
        <input type="hidden" name="price" value="<?php echo htmlspecialchars($price); ?>">

        <button type="submit" name="submit">Place Order & Pay</button>
    </form>
</div>

</body>
</html>