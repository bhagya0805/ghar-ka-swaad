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
        $allowedFields = ['date','time','username','email','phoneno'];
        if (!in_array($field, $allowedFields)) {
            echo json_encode(['success' => false, 'message' => 'Invalid field']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE sign_in SET $field = ? WHERE ID = ?");
        $stmt->execute([$value, $id]);
        echo json_encode(['success' => true]);
        exit;
    }

    // Handle AJAX delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM sign_in WHERE ID = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        exit;
    }

    // Fetch users
    $stmt = $pdo->query("SELECT * FROM sign_in");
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
<title>Admin Dashboard - User List with Date and Time Filters</title>
<style>
  /* Your full existing CSS unchanged */
  *, *::before, *::after { box-sizing: border-box; }
  html, body { height: 100%; }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #a2c0fb, #cfe9ed, #f8d5ea, #f4c7bb);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 60px;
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
  nav.sidebar {
    position: fixed;
    top: 60px;
    left: -260px;
    width: 240px;
    height: calc(100vh - 60px);
    background: linear-gradient(180deg,#1c2436,#2a3a5b);
    color: #ecf0f1;
    padding: 20px 15px;
    border-radius: 0 15px 15px 0;
    transition: left 0.3s ease;
    z-index: 100;
    box-shadow: 4px 0 15px rgba(0,0,0,0.15);
    overflow-y: auto;
  }
  nav.sidebar.active {
    left: 0;
  }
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
    height: calc(100vh - 120px);
    overflow: hidden;
  }
  main.content.shifted {
    margin-left: 260px;
  }
  main.content .container {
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
  .filterSection {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    justify-content:center;
    margin-bottom: 30px;
  }
  .filterSection input {
    padding: 12px 20px;
    font-size: 1rem;
    border-radius: 25px;
    border: 2px solid #a0a0d4;
    transition: all 0.3s ease;
    width: 210px;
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
  }
  table.dataTable tbody td {
    padding: 15px 25px;
    vertical-align: middle;
    color: #444;
    font-weight: 600;
    text-transform: uppercase;
    cursor: pointer;
  }
  table.dataTable tbody td.id-column {
    cursor: default;
    text-transform: none;
  }
  input.inline-edit {
    font-weight: 600;
    padding: 2px 6px;
    font-size: 1rem;
    width: 95%;
    border-radius: 6px;
    border: 2px solid #7e57c2;
  }
  .action-btn {
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0 3px;
  }
  .deleteBtn {
    background: #e74c3c;
    color: #fff;
  }
  .deleteBtn:hover {
    background: #c0392b;
    transform: scale(1.1);
  }
  @media (max-width: 768px) {
    main.content.shifted {
      margin-left: 0 !important;
    }
    .filterSection {
      flex-direction: column;
      gap: 18px;
    }
    .filterSection input {
      width: 100%;
      max-width: 320px;
    }
  }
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
    <li><a href="dborder_page.php">Lunch Order</a></li>
    <li><a href="dbdinner.php">Dinner Order</a></li>
    <li><a href="dbfreelunch.php">Free Order Lunch</a></li>
    <li><a href="dbfreedinner.php">Free Order Dinner</a></li>
    <li><a href="dbdelivery.php">Delivery</a></li>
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
      <input type="text" id="filterDate" placeholder="Filter by Date (YYYY-MM-DD)" />
      <input type="text" id="filterTime" placeholder="Filter by Time (HH:MM)" />
    </div>
    <table class="dataTable" id="usersTable">
      <thead>
        <tr>
          <th class="id-column">ID</th>
          <th>DATE</th>
          <th>TIME</th>
          <th>USERNAME</th>
          <th>EMAIL</th>
          <th>PHONE</th>
          <th>PASSWORD</th>
          <th>ACTIONS</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $user): ?>
        <tr data-id="<?= $user['ID'] ?>">
          <td class="id-column"><?= htmlspecialchars($user['ID']) ?></td>
          <td class="editable" data-field="date"><?= htmlspecialchars($user['date']) ?></td>
          <td class="editable" data-field="time"><?= htmlspecialchars($user['time']) ?></td>
          <td class="editable" data-field="username"><?= strtoupper(htmlspecialchars($user['username'])) ?></td>
          <td class="editable" data-field="email"><?= strtoupper(htmlspecialchars($user['email'])) ?></td>
          <td class="editable" data-field="phoneno"><?= strtoupper(htmlspecialchars($user['phoneno'])) ?></td>
          <td><?= htmlspecialchars($user['password']) ?></td>
          <td>
            <button class="action-btn deleteBtn" title="Delete User">🗑</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<script>
const sidebar=document.getElementById('sidebar');
const overlay=document.getElementById('overlay');
const menuBtn=document.getElementById('menuBtn');
const closeBtn=document.getElementById('closeBtn');
const mainContent=document.getElementById('mainContent');
function openSidebar(){sidebar.classList.add('active');overlay.classList.add('active');mainContent.classList.add('shifted');menuBtn.style.display='none';}
function closeSidebar(){sidebar.classList.remove('active');overlay.classList.remove('active');mainContent.classList.remove('shifted');menuBtn.style.display='block';}
menuBtn.addEventListener('click',openSidebar);
closeBtn.addEventListener('click',closeSidebar);
overlay.addEventListener('click',closeSidebar);

const filterUsername=document.getElementById('filterUsername');
const filterEmail=document.getElementById('filterEmail');
const filterPhone=document.getElementById('filterPhone');
const filterDate=document.getElementById('filterDate');
const filterTime=document.getElementById('filterTime');
const usersTableBody=document.getElementById('usersTable').tBodies[0];
function filterTable(){
  const [usernameVal,emailVal,phoneVal,dateVal,timeVal]=[filterUsername.value.toLowerCase(),filterEmail.value.toLowerCase(),filterPhone.value.toLowerCase(),filterDate.value.toLowerCase(),filterTime.value.toLowerCase()];
  Array.from(usersTableBody.rows).forEach(row=>{
    const c=row.cells;
    const show=(!usernameVal||c[3].textContent.toLowerCase().includes(usernameVal))&&
               (!emailVal||c[4].textContent.toLowerCase().includes(emailVal))&&
               (!phoneVal||c[5].textContent.toLowerCase().includes(phoneVal))&&
               (!dateVal||c[1].textContent.toLowerCase().includes(dateVal))&&
               (!timeVal||c[2].textContent.toLowerCase().includes(timeVal));
    row.style.display=show?'':'none';
  });
}
filterUsername.addEventListener('input',filterTable);
filterEmail.addEventListener('input',filterTable);
filterPhone.addEventListener('input',filterTable);
filterDate.addEventListener('input',filterTable);
filterTime.addEventListener('input',filterTable);

// Inline editable cells
usersTableBody.querySelectorAll('td.editable').forEach(td=>{
  td.addEventListener('click',function(){
    if(td.querySelector('input'))return;
    const oldValue=td.textContent.trim();
    const row=td.parentNode;
    const id=row.getAttribute('data-id');
    const field=td.getAttribute('data-field');
    const input=document.createElement('input');
    input.type='text'; input.value=oldValue; input.classList.add('inline-edit');
    td.textContent=''; td.appendChild(input);
    input.focus();
    function save(){
      const newValue=input.value.trim();
      if(newValue!==oldValue){
        fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({action:'editcell',id:id,field:field,value:newValue})}).then(r=>r.json()).then(d=>{
          if(d.success){td.textContent=newValue;}else{alert('Update failed');td.textContent=oldValue;}
        }).catch(()=>{alert('Update failed');td.textContent=oldValue;});
      }else{
        td.textContent=oldValue;
      }
    }
    input.addEventListener('blur',save);
    input.addEventListener('keydown',e=>{
      if(e.key==='Enter'){input.blur();}else if(e.key==='Escape'){td.textContent=oldValue;}
    });
  });
});

// Delete button
usersTableBody.querySelectorAll('.deleteBtn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const row=btn.closest('tr');
    const id=row.dataset.id;
    if(confirm('Delete this user?')){
      fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({action:'delete',id:id})}).then(r=>r.json()).then(d=>{
        if(d.success){row.remove();}else{alert('Delete failed!');}
      });
    }
  });
});
</script>
</body>
</html>
