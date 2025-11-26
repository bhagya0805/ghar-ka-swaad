<?php
// ===== Database Connection =====
$servername = "localhost";
$usernameDB = "root";
$passwordDB = "";
$dbname     = "gks";

$conn = new mysqli($servername, $usernameDB, $passwordDB, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== Get username & date =====
$username = isset($_GET['username']) ? $conn->real_escape_string($_GET['username']) : '';
$date     = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';

$order = null;
if ($username && $date) {
    $sql = "SELECT * FROM freelunch_order WHERE username='$username' AND date='$date' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Bill</title>
<style>
/* ===== Global ===== */
body {
    margin:0;
    padding:0;
    font-family:'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #5A9BD5, #7FB3E6, #EAC7C7, #F7F5EB);
    background-size:400% 400%;
    animation: gradientBG 15s ease infinite;
}
@keyframes gradientBG {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* ===== Header ===== */
header {
    background: rgba(90,155,213,0.85);
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 22px;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* ===== Container ===== */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: rgba(255,255,255,0.85);
    border-radius: 18px;
    padding: 30px;
    display: flex;
    gap: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    backdrop-filter: blur(8px);
}
@media(max-width: 768px) {
    .container {flex-direction: column;}
}

/* ===== Left (Bill Details) ===== */
.bill-left {
    flex: 1;
}
.bill-left h2 {
    text-align:center;
    margin-bottom:20px;
    color:#1E3F66;
    font-size:26px;
    text-transform:uppercase;
    border-bottom:2px solid #5A9BD5;
    padding-bottom:10px;
}
.detail {
    font-size:18px;
    margin:12px 0;
    color:#222;
}
.detail strong {
    color:#1E3F66;
}

/* ===== Right (Scanner & Admin) ===== */
.bill-right {
    flex: 0 0 280px;
    background: rgba(90,155,213,0.25);
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}
.bill-right h3 {
    margin-bottom:15px;
    color:#1E3F66;
}
.qr-code {
    width: 200px;
    height: 200px;
    border: 3px solid #5A9BD5;
    border-radius: 12px;
    margin: 0 auto 15px;
    background: url('scanner.jpg') center/cover no-repeat;
    cursor: pointer;
    transition: transform 0.2s;
}
.qr-code:hover {
    transform: scale(1.05);
}
#confirmScan {
    margin-top:15px;
    padding:10px 20px;
    border:none;
    background:#5A9BD5;
    color:white;
    font-weight:bold;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s ease;
}
#confirmScan:hover {
    background:#EAC7C7;
    color:#1E3F66;
}
.admin-contact {
    font-size: 16px;
    background: #5A9BD5;
    color: #fff;
    padding: 12px;
    border-radius: 10px;
    margin-top: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* ===== Back Link ===== */
.back-link {
    text-align:center;
    margin-top:20px;
}
.back-link a {
    background:#5A9BD5;
    color:white;
    padding:12px 25px;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s ease;
}
.back-link a:hover {
    background:#EAC7C7;
    color:#1E3F66;
}
</style>
</head>
<body>

<header>
    THANK YOU FOR PLACING YOUR TIFFIN ORDER
</header>

<div class="container">
    <!-- LEFT SIDE: Order Details -->
    <div class="bill-left">
    <?php if ($order): ?>
        <h2>Your Order Bill</h2>
        <div class="detail"><strong>Date of Order:</strong> <?php echo htmlspecialchars($order['date']); ?></div>
        <div class="detail"><strong>Time of Order:</strong> <?php echo htmlspecialchars($order['time']); ?></div>
        <div class="detail"><strong>Order Type:</strong> <?php echo htmlspecialchars($order['order_type']); ?></div>
        <div class="detail"><strong>Name:</strong> <?php echo htmlspecialchars($order['username']); ?></div>
        <div class="detail"><strong>Mobile:</strong> <?php echo htmlspecialchars($order['mobile']); ?></div>
        <div class="detail"><strong>Address:</strong> <?php echo htmlspecialchars($order['location']); ?></div>
        <div class="detail"><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment']); ?></div>
        <div class="detail"><strong>Total Price:</strong> ₹<?php echo number_format($order['price'], 2); ?></div>
    <?php else: ?>
        <h2>Order not found.</h2>
    <?php endif; ?>
    </div>

    <!-- RIGHT SIDE: Scanner & Admin -->
    <div class="bill-right">
        <h3>Scan to Pay</h3>

        <!-- Clickable QR Code -->
        <div class="qr-code" id="qrScanner" title="Click after scanning"></div>

        <!-- Confirmation button -->
        <button id="confirmScan">✅ I Have Scanned</button>

        <div class="admin-contact">
            📞 Admin Contact: <br><strong>+91 98765 43210</strong>
        </div>
    </div>
</div>

<div class="back-link">
    <a href="menu.php">← Back to Menu</a>
</div>

<script>
document.getElementById('confirmScan').addEventListener('click', function() {
    alert('🎉 Order Placed Successfully!\nThank you for your payment.');
});
document.getElementById('qrScanner').addEventListener('click', function() {
    alert('🎉 Order Placed Successfully!\nThank you for your payment.');
});
</script>

</body>
</html>