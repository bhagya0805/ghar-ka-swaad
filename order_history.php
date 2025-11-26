<?php
session_start();
include "db_connect.php"; 
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get username from sign_in table
$stmt_user = $conn->prepare("SELECT username FROM sign_in WHERE ID = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
if ($result_user && $result_user->num_rows > 0) {
    $row_user = $result_user->fetch_assoc();
    $username = $row_user['username'];
} else {
    header("Location: login.php");
    exit();
}
$stmt_user->close();

// Fetch orders from 'order_page' (Lunch orders)
$orders = [];
$stmt_lunch = $conn->prepare("SELECT `date`, `time`, `price`, 'Lunch' as order_type FROM order_page WHERE username = ? ORDER BY `date` DESC, `time` DESC");
$stmt_lunch->bind_param("s", $username);
$stmt_lunch->execute();
$result_lunch = $stmt_lunch->get_result();
while ($row = $result_lunch->fetch_assoc()) {
    $orders[] = $row;
}
$stmt_lunch->close();

// Fetch orders from 'dinner_order' (Dinner orders)
$stmt_dinner = $conn->prepare("SELECT `date`, `time`, `price`, 'Dinner' as order_type FROM dinner_order WHERE username = ? ORDER BY `date` DESC, `time` DESC");
$stmt_dinner->bind_param("s", $username);
$stmt_dinner->execute();
$result_dinner = $stmt_dinner->get_result();
while ($row = $result_dinner->fetch_assoc()) {
    $orders[] = $row;
}
$stmt_dinner->close();

// Sort combined orders by date and time descending
usort($orders, function($a, $b) {
    $dateA = strtotime($a['date'] . ' ' . $a['time']);
    $dateB = strtotime($b['date'] . ' ' . $b['time']);
    return $dateB - $dateA;
});

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order History - Tiffin Service</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #fef5e7, #b0c4de, #8eb8ff, #4d79ff);
    background-size: 400% 400%;
    animation: gradientBG 25s ease infinite;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
    overflow-x: hidden;
    margin: 0;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.order-container {
    width: 100%;
    max-width: 800px;
    margin-top: 50px;
    z-index: 10;
}

.header-section {
    text-align: center;
    margin-bottom: 30px;
    animation: fadeIn 1.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.header-section h1 {
    font-size: 2.5rem;
    color: #0d47a1;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.header-section p {
    font-size: 1.2rem;
    color: #3f51b5;
}

.order-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 15px;
    padding: 20px 30px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
    animation: slideIn 1s ease-out forwards;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-50px); }
    to { opacity: 1; transform: translateX(0); }
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.2);
}

.order-details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

.order-card h3 {
    grid-column: span 2;
    margin: 0 0 15px;
    color: #1a237e;
    border-bottom: 2px solid #64b5f6;
    padding-bottom: 10px;
}

.detail-item {
    display: flex;
    align-items: center;
    font-size: 1rem;
    color: #455a64;
    padding: 5px 0;
}

.detail-item strong {
    color: #0d47a1;
    margin-left: 5px;
}

.detail-item .icon {
    font-size: 1.2rem;
    margin-right: 10px;
    color: #0288d1;
}

.no-orders {
    text-align: center;
    padding: 50px;
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    color: #616161;
}

.back-btn {
    position: fixed;
    top: 20px;
    left: 20px;
    padding: 10px 20px;
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    text-decoration: none;
    color: #1e88e5;
    font-weight: 500;
    transition: all 0.3s ease;
    z-index: 20;
}

.back-btn:hover {
    background: rgba(255, 255, 255, 0.8);
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<a href="menu.php" class="back-btn">← Back to Menu</a>

<div class="order-container">
    <div class="header-section">
        <h1>Your Order History</h1>
        <p>Hello, <?php echo htmlspecialchars($username); ?>!</p>
    </div>
    
    <?php if (count($orders) > 0): ?>
        <div class="order-list">
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <h3><?php echo htmlspecialchars($order['order_type']); ?> Order</h3>
                    <div class="order-details">
                        <div class="detail-item">
                            <span class="icon">🗓️</span>Date: <strong><?php echo htmlspecialchars($order['date']); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="icon">⏰</span>Time: <strong><?php echo htmlspecialchars($order['time']); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="icon">💰</span>Price: <strong>₹<?php echo htmlspecialchars(number_format($order['price'], 2)); ?></strong>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-orders">
            <h2>No Orders Found</h2>
            <p>Looks like you haven't placed any orders yet. Place your first order to see it here!</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>