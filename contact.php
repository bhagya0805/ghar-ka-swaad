<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact — Rancharda</title>
<style>
/* ===== Reset ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* ===== Body ===== */
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  /* 🌊 Blue & Peach balanced with a slight blue lead */
  background: linear-gradient(
    -45deg,
    #4682B4 30%,   /* Steel Blue */
    #5BA4E6 45%,   /* Bright Blue */
    #FAD4C0 60%,   /* Peach */
    #E7F1FA 75%    /* Soft Cream */
  );
  background-size: 450% 450%;
  animation: bgMove 16s ease infinite;
}

@keyframes bgMove {
  0%   { background-position: 0% 50%; }
  50%  { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* ===== Moving Stripes ===== */
.stripes {
  position: absolute;
  width: 300%;
  height: 300%;
  background: repeating-linear-gradient(
    -45deg,
    rgba(255, 255, 255, 0.05) 0px,
    rgba(255, 255, 255, 0.05) 20px,
    transparent 20px,
    transparent 40px
  );
  animation: stripeMove 20s linear infinite;
  top: 0;
  left: 0;
}

@keyframes stripeMove {
  0%   { transform: translate(0, 0); }
  100% { transform: translate(-200px, -200px); }
}

/* ===== Floating Orbs ===== */
.orb {
  position: absolute;
  width: 150px;
  height: 150px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.35), transparent 70%);
  animation: floatOrb 18s ease-in-out infinite;
}

.orb:nth-child(1) { top: 10%; left: 5%; animation-delay: 0s; }
.orb:nth-child(2) { top: 20%; right: 10%; animation-delay: 3s; }
.orb:nth-child(3) { bottom: 15%; left: 15%; animation-delay: 5s; }
.orb:nth-child(4) { bottom: 10%; right: 20%; animation-delay: 7s; }

@keyframes floatOrb {
  0%, 100% { transform: translateY(0) scale(1); }
  50%      { transform: translateY(-40px) scale(1.2); }
}

/* ===== Container ===== */
.container {
  position: relative;
  width: 90%;
  max-width: 1100px;
  display: flex;
  backdrop-filter: blur(18px);
  background: rgba(255, 255, 255, 0.18);
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-radius: 35px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
  animation: fadeIn 1.2s ease forwards;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(40px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ===== Left Panel ===== */
.left {
  flex: 1;
  /* Balanced panel but blue weighted */
  background: linear-gradient(135deg, #4682B4 40%, #5BA4E6 60%, #FAD4C0 90%);
  color: #f8faff;
  padding: 60px 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  transform: translateX(-60px);
  opacity: 0;
  animation: slideLeft 1.5s ease forwards 0.5s;
}

@keyframes slideLeft {
  to { transform: translateX(0); opacity: 1; }
}

.left h1 {
  font-size: 44px;
  margin-bottom: 20px;
  text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.4);
}

.left p {
  font-size: 18px;
  line-height: 1.7;
  opacity: 0.95;
}

/* ===== Right Panel ===== */
.right {
  flex: 1;
  padding: 60px 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  transform: translateX(60px);
  opacity: 0;
  animation: slideRight 1.5s ease forwards 1s;
  background: rgba(255, 255, 255, 0.12);
}

@keyframes slideRight {
  to { transform: translateX(0); opacity: 1; }
}

.right h2 {
  font-size: 26px;
  margin: 18px 0 8px;
  text-transform: uppercase;
  color: #004A8F;
  transition: 0.3s;
}

.right p {
  font-size: 20px;
  color: #0b1b2a;
  margin-bottom: 12px;
  transition: 0.3s;
}

.right h2:hover {
  transform: scale(1.05);
  color: #1976d2;
  text-shadow: 0 0 12px rgba(25, 118, 210, 0.6);
}

/* ===== Close Button ===== */
.close-btn {
  position: absolute;
  top: 25px;
  right: 35px;
  padding: 12px 22px;
  border-radius: 8px;
  background: rgba(0, 0, 0, 0.55);
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  transition: 0.35s ease;
}

.close-btn:hover {
  background: #1976d2;
  box-shadow: 0 0 18px #1976d2;
  transform: scale(1.1);
}

/* ===== Responsive ===== */
@media (max-width: 850px) {
  .container { flex-direction: column; }
  .left, .right { padding: 40px 25px; text-align: center; }
  .left h1 { font-size: 32px; }
  .right h2 { font-size: 22px; }
  .right p { font-size: 18px; }
}
</style>
</head>
<body>

<!-- Background Animations -->
<div class="stripes"></div>
<div class="orb"></div>
<div class="orb"></div>
<div class="orb"></div>
<div class="orb"></div>

<a href="homepage.php" class="close-btn" id="closeLink">✕ Close</a>

<div class="container">
  <!-- Left Panel -->
  <div class="left">
    <h1>Get in Touch With Us</h1>
    <p>Questions, feedback, or just want to say hello?<br>
       We’re here to connect and help you with everything about our tiffin services.</p>
  </div>

  <!-- Right Panel -->
  <div class="right">
    <h2>Email</h2>
    <p>ghar_ka_swad12@gmail.com</p>

    <h2>Phone</h2>
    <p>+91 90230 50633</p>

    <h2>Address</h2>
    <p>Rancharda, Via Shilaj,<br>Ahmedabad, Gujarat</p>
  </div>
</div>

<script>
document.getElementById('closeLink').addEventListener('click', function(e) {
  e.preventDefault();
  try {
    window.close();
    setTimeout(function() { if (history.length > 1) history.back(); }, 150);
  } catch (err) {
    if (history.length > 1) history.back();
  }
});
</script>

</body>
</html>