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

    // Fetch all users
    $stmt = $pdo->query("SELECT * FROM order_page");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - User List with Filters and Print</title>
<!-- jsPDF + autoTable CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.0/jspdf.plugin.autotable.min.js"></script>
<style>
/* ... all your styles remain unchanged ... */
*, *::before, *::after {
 box-sizing: border-box;
}
html, body {
 height: 100%;
}
body {
 font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
 margin: 0;
 background: linear-gradient(135deg, #a2c0fb, #cfe9ed, #f8d5ea, #f4c7bb);
 display: flex;
 flex-direction: column;
 align-items: center;
 padding-top: 110px;
 color: #34495e;
 overflow: hidden;
}
header.navbar {
 position: fixed;
 top:0;
 left:0;
 right:0;
 height: 60px;
 background-color: #34495e;
 color: white;
 display: flex;
 align-items:center;
 justify-content: space-between;
 padding: 0 20px;
 box-shadow: 0 2px 8px rgba(0,0,0,0.2);
 z-index: 101;
}
#menuBtn {
 font-size: 1.8rem;
 cursor: pointer;
 background: transparent;
 border: none;
 color: white;
 transition: all 0.3s ease;
 user-select: none;
}
#menuBtn:hover {
 color: #f39c12;
 transform: scale(1.2);
}
.brand {
 font-weight: 700;
 font-size: 1.2rem;
 letter-spacing: 2px;
}
.welcome {
 font-style: italic;
 font-weight: 600;
 font-size: 1.1rem;
 letter-spacing: 1px;
}
.logo-container {
 display: flex;
 align-items: center;
 height: 40px;
 margin-left: 10px;
}
.logo-container img {
 max-height: 100%;
 width: auto;
 border-radius: 8px;
 object-fit: contain;
 display: block;
}

/* Top Navigation Links */
.topnav-links {
 background: #faf6ff;
 position: fixed;
 top:60px;
 left:0;
 right:0;
 display:flex;
 z-index:100;
 box-shadow: 0 4px 15px rgba(109,59,147,0.10);
 height: 48px;
}
.topnav-links a {
 flex: 1;
 text-align: center;
 line-height: 48px;
 text-decoration:none;
 color: #7e57c2;
 font-weight: 600;
 font-size:1.13rem;
 background: transparent;
 border-right: 1px solid #eee;
 letter-spacing: 1px;
 transition: background 0.3s, color 0.3s, text-shadow 0.3s;
}
.topnav-links a:last-child { border-right: none; }
.topnav-links a:hover, .topnav-links a:focus {
 color: #fff;
 background: linear-gradient(90deg, #a1c4fd 0%, #fd6585 100%);
 box-shadow: 0 2px 8px rgba(109,59,147,0.07);
 text-shadow: 0 1px 8px #fd6585;
}

/* Sidebar */
nav.sidebar {
 position: fixed;
 top: 108px;
 left: -260px;
 width: 240px;
 height: calc(100vh - 108px);
 background: linear-gradient(180deg,#1c2436,#2a3a5b);
 color: #ecf0f1;
 padding: 20px 15px;
 border-radius: 0 15px 15px 0;
 transition: left 0.3s ease;
 z-index: 100;
 box-shadow: 4px 0 15px rgba(0,0,0,0.15);
 overflow-y: auto;
}
nav.sidebar.active { left: 0; }
nav.sidebar h2 {
 text-align:center;
 margin-bottom: 20px;
 font-weight: 700;
 font-size: 1.4rem;
 border-bottom: 1px solid rgba(255,255,255,0.3);
 padding-bottom: 8px;
 letter-spacing: 1px;
}
nav.sidebar ul {
 list-style:none;
 padding:0;
}
nav.sidebar li {
 margin: 15px 0;
}
nav.sidebar a {
 display: block;
 color: #ecf0f1;
 text-decoration:none;
 font-size: 1.1rem;
 padding: 10px 15px;
 border-radius: 8px;
 transition: background 0.3s ease;
}
nav.sidebar a:hover {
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
 top: 108px;
 left: 0;
 width: 100vw;
 height: calc(100vh - 108px);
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

/* Main Panel */
main.content {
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
 height: calc(100vh - 170px);
 overflow: hidden;
}
main.content.shifted {
 margin-left: 260px;
}
main.content .container {
 overflow-y: auto;
 height: 100%;
 width: 100%;
 padding: 30px 20px 20px 20px;
}
h1.pageTitle {
 font-size: 2rem;
 text-align: center;
 color: #6b21a8;
 margin-bottom: 20px;
 letter-spacing: 3px;
 font-weight: 700;
}
.filterSection {
 display: flex;
 gap: 15px;
 flex-wrap: wrap;
 justify-content:center;
 align-items: center;
 margin-bottom: 30px;
 position: relative;
}
/* Add space for printer icon at the end */
.print-btn {
 display: flex;
 align-items: center;
 margin-left: 12px;
 background: #fff;
 border: none;
 outline: none;
 cursor: pointer;
 border-radius: 50%;
 width: 44px;
 height: 44px;
 justify-content: center;
 box-shadow: 0 2px 8px rgba(123,87,194,0.08);
 transition: background 0.2s, box-shadow 0.2s;
}
.print-btn:hover {
 background: #fff7fa;
 box-shadow: 0 6px 16px rgba(243,156,18,0.12);
}
.print-btn .fa-print {
 color: #7e57c2;
 font-size: 1.6rem;
 transition: color 0.2s;
}
.print-btn:hover .fa-print {
 color: #fd6585;
}

.filterSection input {
 padding: 12px 20px;
 font-size: 1rem;
 border-radius: 25px;
 border: 2px solid #a0a0d4;
 transition: all 0.3s ease;
 width: 210px;
 background: #f6f2ff;
 color: #34495e;
}
.filterSection input:focus {
 outline: none;
 border-color: #6b21a8;
 box-shadow: 0 0 10px #7e57c2;
 background: #fff;
}

table.dataTable {
 width: 100%;
 border-collapse: separate;
 border-spacing: 0 15px;
 font-size: 1rem;
}
table.dataTable thead tr {
 background-color: #6b21a8;
 color: white;
}
table.dataTable thead th {
 padding: 15px 25px;
 font-weight: 600;
 letter-spacing: 1.1px;
 text-align: left;
}
table.dataTable tbody tr {
 background-color: white;
 border-radius: 20px;
 box-shadow: 0 7px 20px rgba(109,59,147,0.15);
 transition: transform 0.3s ease;
}
table.dataTable tbody tr:hover {
 transform: translateY(-8px);
 background: #f8d5ea;
}
table.dataTable tbody td {
 padding: 15px 25px;
 vertical-align: middle;
 color: #444;
 font-weight: 600;
 text-transform: uppercase;
}
/* Remove per-row printer icon; just keep for backward compat (hidden) */
.print-icon {
 display: none;
}
/* Extra column for Area */
table.dataTable th.Area, table.dataTable td.Area { text-transform: capitalize; }

/* Responsive styles */
@media (max-width: 768px) {
 main.content.shifted { margin-left: 0 !important;}
 .filterSection { flex-direction: column; gap: 18px;}
 .filterSection input { width: 100%; max-width: 320px;}
 .topnav-links { flex-direction: column; height:auto;}
 .topnav-links a { border-right:none; border-bottom: 1px solid #eee;}
 .topnav-links a:last-child { border-bottom:none; }
 .print-btn { margin-top:12px; margin-left:0; }
}
</style>
<!-- Printer Icon (FontAwesome) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>
<body>
<header class="navbar">
 <button id="menuBtn" aria-label="Toggle Sidebar">&#9776;</button>
 <div class="brand">Admin Panel</div>
 <div class="welcome"><?= $adminName ?></div>
 <div class="logo-container">
   <img src="logo.jpeg" alt="Site Logo" />
 </div>
</header>
<!-- Top nav links -->
<div class="topnav-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="dbdeliverydinner.php">Dinner Order</a>
    <a href="dbdeliveryfreelunch.php">Free Lunch</a>
    <a href="dbdeliveryfreedinner.php">Free Dinner</a>
</div>
<nav class="sidebar" id="sidebar">
 <span class="closeBtn" id="closeBtn" aria-label="Close Sidebar">&times;</span>
 <h2>Menu</h2>
 <ul>
   <li><a href="dashboard.php">Dashboard</a></li>
   <li><a href="dbsign-admin.php">User Sign-ins</a></li>
   <li><a href="dborder_page.php">Lunch Order</a></li>
   <li><a href="dbdinner.php">Dinner Order</a></li>
    <li><a href="dbfreelunch.php">Free Order Lunch</a></li>
   <li><a href="dbfreedinner.php">Free Order Dinner</a></li>
   <li><a href="homepage.php">Logout</a></li>
 </ul>
</nav>
<div class="overlay" id="overlay"></div>
<main class="content" id="mainContent">
 <div class="container">
   <h1 class="pageTitle">User List</h1>
   <div class="filterSection">
     <input type="text" id="filterUsername" placeholder="Filter by Username" />
     <input type="text" id="filterEmail" placeholder="Filter by Email" />
     <input type="text" id="filterPhone" placeholder="Filter by Phone" />
     <input type="text" id="filterArea" placeholder="Filter by Area" />
     <input type="text" id="filterDate" placeholder="Filter by Date (YYYY-MM-DD)" />
     <input type="text" id="filterTime" placeholder="Filter by Time (HH:MM)" />
     <button class="print-btn" id="printTableBtn" aria-label="Print Table">
       <i class="fa fa-print"></i>
     </button>
   </div>
   <table class="dataTable" id="usersTable">
     <thead>
       <tr>
         <th>ID</th>
         <th>DATE</th>
         <th>TIME</th>
         <th>ORDER TYPE</th>
         <th>USERNAME</th>
         <th>MOBILE</th>
         <th>AREA</th>
         <th>PAYMENT</th>
         <th>PRICE</th>
         <!-- No printer th -->
       </tr>
     </thead>
     <tbody>
       <?php foreach($users as $user): ?>
         <tr data-row-id="<?= htmlspecialchars($user['ID']) ?>">
           <td><?= htmlspecialchars($user['ID']) ?></td>
           <td><?= htmlspecialchars($user['date']) ?></td>
           <td><?= htmlspecialchars($user['time']) ?></td>
            <td><?= htmlspecialchars($user['order_type']) ?></td>
           <td><?= strtoupper(htmlspecialchars($user['username'])) ?></td>
           <td><?= strtoupper(htmlspecialchars($user['mobile'])) ?></td>
           <td><?= strtoupper(htmlspecialchars($user['location'])) ?></td>
           <td class="Area"><?= htmlspecialchars($user['payment'] ?? '') ?></td>
           <td><?= htmlspecialchars($user['price']) ?></td>
           <!-- No print-icon column -->
         </tr>
       <?php endforeach; ?>
     </tbody>
   </table>
 </div>
</main>
<script>
// Sidebar
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const menuBtn = document.getElementById('menuBtn');
const closeBtn = document.getElementById('closeBtn');
const mainContent = document.getElementById('mainContent');

function openSidebar() {
 sidebar.classList.add('active');
 overlay.classList.add('active');
 mainContent.classList.add('shifted');
 menuBtn.style.display = 'none';
}
function closeSidebar() {
 sidebar.classList.remove('active');
 overlay.classList.remove('active');
 mainContent.classList.remove('shifted');
 menuBtn.style.display = 'block';
}
menuBtn.addEventListener('click', openSidebar);
closeBtn.addEventListener('click', closeSidebar);
overlay.addEventListener('click', closeSidebar);

// Filtering logic including area filter
const filterUsername = document.getElementById('filterUsername');
const filterEmail = document.getElementById('filterEmail');
const filterPhone = document.getElementById('filterPhone');
const filterArea = document.getElementById('filterArea');
const filterDate = document.getElementById('filterDate');
const filterTime = document.getElementById('filterTime');
const usersTableBody = document.getElementById('usersTable').tBodies[0];

function filterTable() {
 const usernameVal = filterUsername.value.toLowerCase();
 const emailVal = filterEmail.value.toLowerCase();
 const phoneVal = filterPhone.value.toLowerCase();
 const areaVal = filterArea.value.toLowerCase();
 const dateVal = filterDate.value.toLowerCase();
 const timeVal = filterTime.value.toLowerCase();

 Array.from(usersTableBody.rows).forEach(row => {
   const username = row.cells[3].textContent.toLowerCase();
   const email = row.cells[4].textContent.toLowerCase();
   const phone = row.cells[5].textContent.toLowerCase();
   const area = row.cells[6].textContent.toLowerCase();
   const date = row.cells[1].textContent.toLowerCase();
   const time = row.cells[2].textContent.toLowerCase();

   const show =
     (!usernameVal || username.includes(usernameVal)) &&
     (!emailVal || email.includes(emailVal)) &&
     (!phoneVal || phone.includes(phoneVal)) &&
     (!areaVal || area.includes(areaVal)) &&
     (!dateVal || date.includes(dateVal)) &&
     (!timeVal || time.includes(timeVal));

   row.style.display = show ? '' : 'none';
 });
}

filterUsername.addEventListener('input', filterTable);
filterEmail.addEventListener('input', filterTable);
filterPhone.addEventListener('input', filterTable);
filterArea.addEventListener('input', filterTable);
filterDate.addEventListener('input', filterTable);
filterTime.addEventListener('input', filterTable);

// PRINT TABLE (only visible rows) to PDF
document.getElementById('printTableBtn').addEventListener('click', function() {
 const { jsPDF } = window.jspdf;
 const doc = new jsPDF({
   orientation: "landscape",
   unit: "pt",
   format: "a4"
 });

 // Get table headers except "PRINT"
 const ths = document.querySelectorAll('.dataTable thead th');
 const header = Array.from(ths).map(th => th.textContent.trim());

 // Get visible row data
 const rows = [];
 Array.from(usersTableBody.rows).forEach(row => {
   if (row.style.display !== "none") {
     const rowData = [];
     for(let i=0; i<row.cells.length; i++) {
       rowData.push(row.cells[i].textContent.trim());
     }
     rows.push(rowData);
   }
 });

 doc.setFontSize(22);
 doc.setTextColor(54,73,94);
 doc.text("User List", doc.internal.pageSize.getWidth()/2, 65, {align: "center"});

 // Table
 doc.setFontSize(12);
 doc.autoTable({
   startY: 90,
   head: [header],
   body: rows,
   headStyles: {fillColor: [123,87,194], textColor: [255,255,255]},
   bodyStyles: {textColor: [68,68,68]},
   theme: 'grid',
   margin: {left: 30, right: 30}
 });

 doc.save('user_list.pdf');
});

</script>
</body>
</html>
