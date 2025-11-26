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

    // Handle AJAX inline edit
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'editcell') {
        $id = intval($_POST['id']);
        $field = $_POST['field'];
        $value = $_POST['value'];
        $allowedFields = ['date','time','order_type','username','mobile','location','payment','price'];
        if (!in_array($field, $allowedFields)) {
            echo json_encode(['success' => false, 'message' => 'Invalid field']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE dinner_order SET $field = ? WHERE ID = ?");
        $stmt->execute([$value, $id]);
        echo json_encode(['success' => true]);
        exit;
    }

    // Handle AJAX delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM dinner_order WHERE ID = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        exit;
    }

    // Fetch data for display
    $stmt = $pdo->query("SELECT * FROM dinner_order");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalOrders = $pdo->query("SELECT COUNT(*) FROM dinner_order")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT COALESCE(SUM(price),0) FROM dinner_order")->fetchColumn();
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM dinner_order")->fetchColumn();

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Free Dinner Orders with Filters</title>
<style>
  /* Your original CSS unchanged */
  /* ... (copy your complete CSS from above) ... */
</style>
</head>
<body>
<header class="navbar">
  <button id="menuBtn" aria-label="Toggle Sidebar">&#9776;</button>
  <div class="brand">Admin Panel</div>
  <div class="welcome"><?= $adminName ?></div>
  <div class="logo-container"><img src="logo.jpeg" alt="Site Logo" /></div>
</header>
<nav class="sidebar" id="sidebar">
  <span class="closeBtn" id="closeBtn" aria-label="Close Sidebar">&times;</span>
  <h2>Menu</h2>
  <ul>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="dbsig-admin.php">User Sign-ins</a></li>
    <li><a href="dborder_page.php">Lunch Order</a></li>
    <li><a href="dbfreelunch.php">Free Order Lunch</a></li>
    <li><a href="dbfreedinner.php">Free Order Dinner</a></li>
    <li><a href="dbdelivery.php">Delivery</a></li>
    <li><a href="homepage.php">Logout</a></li>
  </ul>
</nav>
<div class="overlay" id="overlay"></div>

<div class="page-wrapper">
  <main class="content" id="mainContent">
    <div class="container">
      <h1 class="pageTitle">FREE DINNER ORDERS</h1>
      <div class="stats">
        <div class="stat-card"><h3><?= htmlspecialchars($totalUsers) ?></h3><p>Total Users</p></div>
        <div class="stat-card"><h3><?= htmlspecialchars($totalOrders) ?></h3><p>Total Orders</p></div>
        <div class="stat-card"><h3>₹<?= number_format($totalRevenue, 2) ?></h3><p>Total Revenue</p></div>
      </div>
      <div class="filterSection">
        <input type="text" id="filterUsername" placeholder="Filter by Username" />
        <input type="text" id="filterMobile" placeholder="Filter by Mobile" />
        <input type="text" id="filterDate" placeholder="Filter by Date (YYYY-MM-DD)" />
        <input type="text" id="filterTime" placeholder="Filter by Time (HH:MM)" />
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
            <th>LOCATION</th>
            <th>PAYMENT</th>
            <th>PRICE</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
          <tr data-id="<?= $user['ID'] ?>">
            <td class="id-column"><?= htmlspecialchars($user['ID']) ?></td>
            <td class="editable" data-field="date"><?= htmlspecialchars($user['date']) ?></td>
            <td class="editable" data-field="time"><?= htmlspecialchars($user['time']) ?></td>
            <td class="editable" data-field="order_type"><?= htmlspecialchars($user['order_type']) ?></td>
            <td class="editable" data-field="username"><?= strtoupper(htmlspecialchars($user['username'])) ?></td>
            <td class="editable" data-field="mobile"><?= strtoupper(htmlspecialchars($user['mobile'])) ?></td>
            <td class="editable" data-field="location"><?= strtoupper(htmlspecialchars($user['location'])) ?></td>
            <td class="editable" data-field="payment"><?= htmlspecialchars($user['payment']) ?></td>
            <td class="editable" data-field="price"><?= htmlspecialchars($user['price']) ?></td>
            <td>
              <button class="action-btn deleteBtn" title="Delete Order">🗑</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<script>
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

const filterUsername=document.getElementById('filterUsername');
const filterMobile=document.getElementById('filterMobile');
const filterDate=document.getElementById('filterDate');
const filterTime=document.getElementById('filterTime');
const usersTableBody=document.getElementById('usersTable').tBodies[0];

function filterTable() {
  const usernameVal=filterUsername.value.toLowerCase();
  const mobileVal=filterMobile.value.toLowerCase();
  const dateVal=filterDate.value.toLowerCase();
  const timeVal=filterTime.value.toLowerCase();

  Array.from(usersTableBody.rows).forEach(row=>{
    const username=row.cells[4].textContent.toLowerCase();
    const mobile=row.cells[5].textContent.toLowerCase();
    const date=row.cells[1].textContent.toLowerCase();
    const time=row.cells[2].textContent.toLowerCase();

    const show=(!usernameVal || username.includes(usernameVal)) &&
               (!mobileVal || mobile.includes(mobileVal)) &&
               (!dateVal || date.includes(dateVal)) &&
               (!timeVal || time.includes(timeVal));

    row.style.display = show ? '' : 'none';
  });
}

filterUsername.addEventListener('input', filterTable);
filterMobile.addEventListener('input', filterTable);
filterDate.addEventListener('input', filterTable);
filterTime.addEventListener('input', filterTable);

// Inline editable cells for editing
usersTableBody.querySelectorAll('td.editable').forEach(td=>{
  td.addEventListener('click', function(){
    if(td.querySelector('input')) return;

    const oldValue = td.textContent.trim();
    const row = td.parentNode;
    const id = row.getAttribute('data-id');
    const field = td.getAttribute('data-field');

    const input = document.createElement('input');
    input.type = 'text';
    input.value = oldValue;
    input.classList.add('inline-edit');
    td.textContent = '';
    td.appendChild(input);
    input.focus();

    function save() {
      const newValue = input.value.trim();
      if(newValue !== oldValue){
        fetch('', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: new URLSearchParams({
            action: 'editcell',
            id: id,
            field: field,
            value: newValue
          })
        }).then(resp => resp.json()).then(data => {
          if(data.success){
            td.textContent = newValue;
          } else {
            alert('Update failed');
            td.textContent = oldValue;
          }
        }).catch(() => {
          alert('Update failed');
          td.textContent = oldValue;
        });
      } else {
        td.textContent = oldValue;
      }
    }

    input.addEventListener('blur', save);
    input.addEventListener('keydown', (e) => {
      if(e.key === 'Enter') {
        input.blur();
      } else if(e.key === 'Escape') {
        td.textContent = oldValue;
      }
    });
  });
});

// Delete button functionality
usersTableBody.querySelectorAll('.deleteBtn').forEach(btn => {
  btn.addEventListener('click', () => {
    const row = btn.closest('tr');
    const id = row.dataset.id;
    if(confirm('Delete this order?')){
      fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({ action: 'delete', id: id })
      }).then(resp => resp.json()).then(data => {
        if(data.success) row.remove();
        else alert('Delete failed!');
      });
    }
  });
});
</script>
</body>
</html>
