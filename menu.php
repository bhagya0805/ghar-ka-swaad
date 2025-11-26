<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Weekly Lunch & Dinner Menu</title>
<style>
/* ===== Reset & Base ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", Arial, sans-serif;
}

/* ===== Body with Animated Gradient Background ===== */
body {
  min-height: 100vh;
  color: #333;
  background: linear-gradient(-45deg, #f9f9f9, #e0eafc, #c9d6ff, #f6d365);
  background-size: 400% 400%;
  animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* ===== Navbar ===== */
.navbar {
  background: #34495e;
  color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 20px;
  position: sticky;
  top: 0;
  z-index: 1001;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.nav-title { font-size: 1.5rem; font-weight: 600; }
.menu-toggle { font-size: 1.8rem; cursor: pointer; transition: transform 0.3s; }
.menu-toggle:hover { transform: scale(1.1); }
.nav-logo img { 
  height: 70px; /* bigger logo */
  width: auto; 
}

/* ===== Sidebar ===== */
.sidebar {
  position: fixed;
  top: 0;
  left: -260px;
  width: 240px;
  height: 100%;
  background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
  color: #fff;
  padding: 25px 20px;
  transition: left 0.3s ease;
  box-shadow: 2px 0 6px rgba(0,0,0,0.25);
  overflow-y: auto;
  z-index: 1002;
}
.sidebar.active { left: 0; }
.sidebar h2 {
  margin-bottom: 25px;
  font-size: 1.3rem;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  padding-bottom: 10px;
  text-align: center;
  letter-spacing: 1px;
}
.sidebar ul { list-style: none; padding-left: 0; }
.sidebar ul li { margin: 18px 0; }
.sidebar ul li a {
  display: block;
  color: #ecf0f1;
  text-decoration: none;
  font-size: 1.05rem;
  padding: 8px 12px;
  border-radius: 6px;
  transition: background 0.2s, color 0.2s;
}
.sidebar ul li a:hover {
  background: rgba(255,255,255,0.1);
  color: #f39c12;
}
.close-btn {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 2rem;
  cursor: pointer;
  transition: color 0.3s;
}
.close-btn:hover { color: #f39c12; }

/* ===== Overlay ===== */
.overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.4);
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s;
  z-index: 1000;
}
.overlay.active {
  opacity: 1;
  visibility: visible;
}

/* ===== Main Content ===== */
.main-content {
  margin: 30px auto;
  padding: 20px;
  max-width: 1100px;
}
.container {
  background: rgba(255,255,255,0.95);
  border-radius: 10px;
  padding: 25px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  overflow-x: auto;
}
#dayTitle {
  font-size: 1.6rem;
  color: #34495e;
  text-align: center;
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* ===== Table ===== */
#menuTable { width: 100%; border-collapse: collapse; }
#menuTable th, #menuTable td { padding: 14px 12px; text-align: left; vertical-align: top; }
#menuTable thead { background: #34495e; color: #fff; }
#menuTable tbody tr:nth-child(even) { background: #f4f4f4; }
#menuTable tbody tr:hover { background: #e8f0fe; transition: background 0.3s; }

.btn {
  display: inline-block;
  background: #34495e;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s;
  cursor: pointer;
  text-align: center;
}
.btn:hover { background: #2c3e50; }
.btn:disabled {
  background: #ccc;
  cursor: not-allowed;
  color: #666;
}

/* ===== Order Note ===== */
.order-note {
  margin-top: 20px;
  padding: 15px;
  background: #fef5e7;
  border-left: 6px solid #f39c12;
  border-radius: 8px;
  font-size: 0.95rem;
  color: #333;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
  .navbar { padding: 10px 15px; }
  .nav-title { font-size: 1.2rem; }
  .container { padding: 18px; }
  #menuTable th, #menuTable td { padding: 10px; }
  .nav-logo img { height: 50px; } /* smaller logo for mobile */
}
</style>
</head>
<body>

<!-- ===== Top Navigation Bar ===== -->
<nav class="navbar">
  <div class="menu-toggle" id="menuToggle" onclick="toggleSidebar()">&#9776;</div>
  <div class="nav-title">Today's Lunch & Dinner Menu</div>
  <div class="nav-logo">
    <img src="logo.jpeg" alt="Logo"> <!-- Replace with your actual logo -->
  </div>
</nav>

<!-- ===== Sidebar ===== -->
<div class="sidebar" id="sidebar">
  <span class="close-btn" onclick="toggleSidebar()">&times;</span>
  <h2>Food Menu</h2>
  <ul>
    <li><a href="edit_profile.php">Edit Profile</a></li>
    <li><a href="view_profile.php">View Profile</a></li>
    <li><a href="order_history.php">Order History</a></li>
    <li><a href="homepage.php">Logout</a></li>
  </ul>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ===== Main Content ===== -->
<div class="main-content">
  <div class="container">
    <h3 id="dayTitle"></h3>
    <table id="menuTable">
      <thead>
        <tr>
          <th>Meal</th>
          <th>Menu</th>
          <th>Price (₹)</th>
          <th>Order</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>

    <div class="order-note">
      <b>Note:</b> Orders must be placed by <strong>10:00 AM</strong> for Lunch and by <strong>4:00 PM</strong> for Dinner.
    </div>
  </div>
</div>

<script>
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const menuToggle = document.getElementById("menuToggle");

function toggleSidebar() {
  sidebar.classList.toggle("active");
  overlay.classList.toggle("active");
  menuToggle.style.display = sidebar.classList.contains("active") ? "none" : "block";
}

const menuData = {
  week1: {
    Monday: { lunch: { item: "Parotha (3 pc)\nSev Tamatar Sabji(150gm)\nMasala Khichdi\nAcchar", price: 150 }, 
              dinner: { item: "Masala Dosa (1 pic)\nUtappam (2 pic)\nSambar(250gm)\nCoconut Chutney", price: 186 } },
    Tuesday: { lunch: { item: "Chapati (3 pc)\nChana Masala(150gm)\nGujarati Kadhi\nBhatt\nPapad", price: 160 }, 
               dinner: { item: "Aloo Parotha (3 pc)\nDahi\nPunjabi Acchar", price: 170 } },
    Wednesday: { lunch: { item: "Chapati (3 pc)\nLauki ki sabji (150gm)\nMasala Bhaat\nFries Friems", price: 150 }, 
                 dinner: { item: "Bhakhri (2 pc)\nBaingan ki Sabji(150gm)\nKhichdi(200gm)", price: 160 } },
    Thursday: { lunch: { item: "Chole\nBhature (2 pc)\nCarrot Acchar ", price: 250 }, 
                dinner: { item: "Veg Pulav\nBoondi Raita\nSalad\nUdad Papad", price: 200 } },
    Friday: { lunch: { item: "Chapati (3 pc)\nBhindi Masala(150gm)\nGujarati Daal(100gm)\nBhaat (100gm)", price: 160 }, 
              dinner: { item: "Manchurian Noodles (300gm)", price: 180 } },
    Saturday: { lunch: { item: "Chapati (3 pc)\nMoong Ki Sabji(150gm)\nFried Friems.", price: 170 }, 
                dinner: { item: " Dall(250gm)\n Batti (3 pc)\nSalad", price: 180 } },
    Sunday: { lunch: { item: "Thepla (3 pc)\nAllo ki Sabji (150gm)\nShrikhand (50gm).", price: 200 }, 
              dinner: { item: "Dhokla(250gm)\n Lasan Chutniye.", price: 190 } }
  }
};

const today = new Date();
const hours = today.getHours();
const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
const currentDay = days[today.getDay()];
const currentDate = today.getDate();
const currentWeek = `week${Math.min(4, Math.ceil(currentDate / 7))}`;
const menuToday = menuData[currentWeek]?.[currentDay] || menuData.week1[currentDay];

document.getElementById("dayTitle").textContent = `${currentDay} - ${currentWeek.toUpperCase()}`;
const tableBody = document.querySelector("#menuTable tbody");

function formatMenu(text) {
  return text.split('\n').map(line => `<div>${line}</div>`).join('');
}

if(menuToday){
  const lunchEnabled = (hours >= 6 && hours < 10);
  const dinnerEnabled = (hours >= 6 && hours < 19);

  tableBody.innerHTML = `
    <tr>
      <td>Lunch</td>
      <td>${formatMenu(menuToday.lunch.item)}</td>
      <td>${menuToday.lunch.price}</td>
      <td>
        <a ${lunchEnabled ? `href="orderpage.php?price=${menuToday.lunch.price}"` : ``} 
           class="btn" ${lunchEnabled ? '' : 'disabled'}>${lunchEnabled ? 'Order' : 'Not Available Now'}</a>
      </td>
    </tr>
    <tr>
      <td>Dinner</td>
      <td>${formatMenu(menuToday.dinner.item)}</td>
      <td>${menuToday.dinner.price}</td>
      <td>
        <a ${dinnerEnabled ? `href="dinner_order.php?price=${menuToday.dinner.price}"` : ``} 
           class="btn" ${dinnerEnabled ? '' : 'disabled'}>${dinnerEnabled ? 'Order' : 'Not Available Now'}</a>
      </td>
    </tr>
  `;
} else {
  tableBody.innerHTML = `<tr><td colspan="4">Menu not available</td></tr>`;
}
</script>

</body>
</html>