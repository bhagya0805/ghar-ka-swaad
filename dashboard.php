<?php
// Database connection
$host = 'localhost';
$dbname = 'gks';
$username = 'root';
$password = '';

$adminName = htmlspecialchars($_GET['admin'] ?? 'Admin');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Overall total users
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM sign_in")->fetchColumn();

    // Dinner stats
    $dinnerUsers = $pdo->query("SELECT COUNT(DISTINCT username) FROM dinner_order")->fetchColumn();
    $dinnerOrders = $pdo->query("SELECT COUNT(*) FROM dinner_order")->fetchColumn();
    $dinnerRevenue = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM dinner_order")->fetchColumn();

    // Lunch stats
    $lunchUsers = $pdo->query("SELECT COUNT(DISTINCT username) FROM order_page")->fetchColumn();
    $lunchOrders = $pdo->query("SELECT COUNT(*) FROM order_page")->fetchColumn();
    $lunchRevenue = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM order_page")->fetchColumn();

    // Free lunch stats
    $freeLunchUsers = $pdo->query("SELECT COUNT(DISTINCT username) FROM freelunch_order")->fetchColumn();
    $freeLunchOrders = $pdo->query("SELECT COUNT(*) FROM freelunch_order")->fetchColumn();
    $freeLunchRevenue = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM freelunch_order")->fetchColumn();

    // Free dinner stats
    $freeDinnerUsers = $pdo->query("SELECT COUNT(DISTINCT username) FROM freedinner_order")->fetchColumn();
    $freeDinnerOrders = $pdo->query("SELECT COUNT(*) FROM freedinner_order")->fetchColumn();
    $freeDinnerRevenue = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM freedinner_order")->fetchColumn();

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Dashboard - Separate Boxes</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
  }
  body {
    padding-top: 60px;
    min-height: 100vh;
    background: linear-gradient(-45deg, #f9f9f9, #e0eafc, #c9d6ff, #f6d365);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    overflow: hidden;
    
  }
  @keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  .top-navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: 60px;
    background-color: rgba(44, 62, 80, 0.97);
    padding: 0 20px;
    z-index: 105;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .menu-toggle {
    font-size: 1.8rem;
    cursor: pointer;
    background: transparent;
    color: white;
    border: none;
    outline: none;
    user-select: none;
    transition: transform 0.3s;
  }
  .menu-toggle:hover { transform: scale(1.1); }
  .logo-large { height: 40px; border-radius: 50%; }
  .welcome-container {
    color: #fff;
    font-size: 24px;
    font-weight: 600;
  }
  .sidebar {
    position: fixed;
    top: 60px;
    left: -260px;
    width: 240px;
    height: calc(100% - 60px);
    background: linear-gradient(180deg, #1c2436, #2a3a5b);
    color: #ecf0f1;
    padding: 20px 15px;
    border-radius: 0 15px 15px 0;
    transition: left 0.3s ease;
    box-shadow: 4px 0 15px rgba(0,0,0,0.15);
    overflow-y: auto;
    z-index: 100;
  }
  .sidebar.active { left: 0; }
  .sidebar h2 {
    text-align:center;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 1.4rem;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    padding-bottom: 8px;
    letter-spacing: 1px;
  }
  .sidebar ul {
    list-style:none;
    padding:0;
  }
  .sidebar li {
    margin: 15px 0;
  }
  .sidebar a {
    display: block;
    color: #ecf0f1;
    text-decoration:none;
    font-size: 1.1rem;
    padding: 10px 15px;
    border-radius: 8px;
    transition: background 0.3s ease;
  }
  .sidebar a:hover {
    background: #7e57c2;
    color: #fff;
  }
  .sidebar .closeBtn {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 1.8rem;
    cursor: pointer;
    color: #ecf0f1;
    transition: color 0.3s;
  }
  .sidebar .closeBtn:hover {
    color: #f39c12;
  }
  .overlay {
    position: fixed;
    top: 60px;
    left: 0;
    width: 100vw;
    height: calc(100vh - 60px);
    background-color: rgba(0,0,0,0.5);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
    z-index: 99;
  }
  .overlay.active {
    opacity: 1;
    pointer-events: auto;
  }
  .outer-page-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 60px;
    min-height: calc(100vh - 60px);
  }
  .page-wrapper {
    width: 100%;
    max-width: 1200px;
    display: flex;
    justify-content: center;
    min-height: calc(100vh - 60px);
  }
  .main-content {
    max-width: 980px;
    width: 100%;
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(109,59,147,0.2);
    transition: margin-left 0.3s ease;
    margin-left: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: calc(100vh - 120px);
    overflow: hidden;
  }
  .main-content.shifted {
    margin-left: 260px;
  }
  .main-content .container {
    overflow-y: auto;
    height: 100%;
    width: 100%;
    padding: 25px 20px;
  }
  h1.pageTitle {
    font-size: 2rem;
    text-align: center;
    color: #6b21a8;
    margin-bottom: 20px;
    letter-spacing: 3px;
    font-weight: 700;
  }
  .section-wrapper {
    margin-bottom: 40px;
    width: 100%;
  }
  .section-header {
    font-size: 1.8rem;
    font-weight: 700;
    color: #4b2a86;
    margin-bottom: 15px;
    border-bottom: 2px solid #7e57c2;
    padding-bottom: 6px;
  }
  .stats {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
  }
  .stat-card {
    background: #f4f4f4;
    border-radius: 12px;
    width: 280px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
  }
  .stat-card:hover {
    transform: translateY(-5px);
  }
  .stat-card h3 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    color: #6b21a8;
  }
  .stat-card p {
    font-size: 1.2rem;
    color: #444;
    font-weight: 600;
    margin: 4px 0;
  }
  @media (max-width: 768px) {
    .stats {
      flex-direction: column;
      align-items: center;
    }
    .stat-card {
      width: 80%;
    }
  }
</style>
</head>
<body>
<nav class="top-navbar">
  <button class="menu-toggle" id="menuToggle" aria-label="Toggle Sidebar">&#9776;</button>
  <div class="welcome-container">Welcome, <?= $adminName ?>!</div>
  <div class="logo-container-large">
    <img src="logo.jpeg" alt="logo" class="logo-large" />
  </div>
</nav>
<nav class="sidebar" id="sidebar">
  <span class="closeBtn" id="closeBtn" aria-label="Close Sidebar">&times;</span>
  <h2>Menu</h2>
  <ul>
    <li><a href="dbsign-admin.php">User Sign-ins</a></li>
    <li><a href="dborder_page.php">Lunch Order</a></li>
    <li><a href="dbdinner.php">Dinner Order</a></li>
    <li><a href="dbfreelunch.php">Free Order Lunch</a></li>
    <li><a href="dbfreedinner.php">Free Order Dinner</a></li>
    <li><a href="dbdelivery.php">Delivery</a></li>
    <li><a href="homepage.php">Logout</a></li>
  </ul>
</nav>
<div class="overlay" id="overlay"></div>
<div class="outer-page-wrapper">
  <div class="page-wrapper">
    <main class="main-content" id="mainContent">
      <div class="container">

        <h1 class="pageTitle">Dashboard Summary</h1>

       
        <!-- Lunch orders section -->
        <div class="section-wrapper">
          <h2 class="section-header">Lunch Orders</h2>
          <div class="stats">
            <div class="stat-card">
              <h3><?= htmlspecialchars($lunchUsers) ?></h3>
              <p>Total Users</p>
            </div>
            <div class="stat-card">
              <h3><?= htmlspecialchars($lunchOrders) ?></h3>
              <p>Total Orders</p>
            </div>
            <div class="stat-card">
              <h3>₹<?= number_format($lunchRevenue, 2) ?></h3>
              <p>Total Revenue</p>
            </div>
          </div>
        </div>
 <!-- Dinner orders section -->
        <div class="section-wrapper">
          <h2 class="section-header">Dinner Orders</h2>
          <div class="stats">
            <div class="stat-card">
              <h3><?= htmlspecialchars($dinnerUsers) ?></h3>
              <p>Total Users</p>
            </div>
            <div class="stat-card">
              <h3><?= htmlspecialchars($dinnerOrders) ?></h3>
              <p>Total Orders</p>
            </div>
            <div class="stat-card">
              <h3>₹<?= number_format($dinnerRevenue, 2) ?></h3>
              <p>Total Revenue</p>
            </div>
          </div>
        </div>

        <!-- Free lunch orders section -->
        <div class="section-wrapper">
          <h2 class="section-header">Free Lunch Orders</h2>
          <div class="stats">
            <div class="stat-card">
              <h3><?= htmlspecialchars($freeLunchUsers) ?></h3>
              <p>Total Users</p>
            </div>
            <div class="stat-card">
              <h3><?= htmlspecialchars($freeLunchOrders) ?></h3>
              <p>Total Orders</p>
            </div>
            <div class="stat-card">
              <h3>₹<?= number_format($freeLunchRevenue, 2) ?></h3>
              <p>Total Revenue</p>
            </div>
          </div>
        </div>

        <!-- Free dinner orders section -->
        <div class="section-wrapper">
          <h2 class="section-header">Free Dinner Orders</h2>
          <div class="stats">
            <div class="stat-card">
              <h3><?= htmlspecialchars($freeDinnerUsers) ?></h3>
              <p>Total Users</p>
            </div>
            <div class="stat-card">
              <h3><?= htmlspecialchars($freeDinnerOrders) ?></h3>
              <p>Total Orders</p>
            </div>
            <div class="stat-card">
              <h3>₹<?= number_format($freeDinnerRevenue, 2) ?></h3>
              <p>Total Revenue</p>
            </div>
          </div>
        </div>

      </div>
    </main>
  </div>
</div>
<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const menuToggle = document.getElementById('menuToggle');
const closeBtn = document.getElementById('closeBtn');
const mainContent = document.getElementById('mainContent');
function openSidebar() {
  sidebar.classList.add('active');
  overlay.classList.add('active');
  mainContent.classList.add('shifted');
  menuToggle.style.display = 'none';
}
function closeSidebarFunc() {
  sidebar.classList.remove('active');
  overlay.classList.remove('active');
  mainContent.classList.remove('shifted');
  menuToggle.style.display = 'block';
}
menuToggle.addEventListener('click', openSidebar);
closeBtn.addEventListener('click', closeSidebarFunc);
overlay.addEventListener('click', closeSidebarFunc);
</script>
</body>
</html>
