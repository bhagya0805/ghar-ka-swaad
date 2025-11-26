<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us – Ghar Ka Swad</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #000; /* ✅ Changed to black */
      line-height: 1.8;
      overflow-x: hidden;
    }

    h2, p, ul li { 
      transition: all 0.4s ease; 
      color: #000; /* ✅ Changed to black */
    }

    /* ===== Gradient Background Animations ===== */
    section {
      padding: 90px 20px;
      text-align: center;
      position: relative;
      z-index: 1;
      overflow: hidden;
    }

    .about {
      background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #fcb69f, #ffdde1);
      background-size: 400% 400%;
      animation: gradientMove 12s ease infinite;
    }

    .mission {
      background: linear-gradient(-45deg, #a1c4fd, #c2e9fb, #667eea, #764ba2);
      background-size: 400% 400%;
      animation: gradientMove 12s ease infinite;
    }

    .vision {
      background: linear-gradient(-45deg, #f6d365, #fda085, #f7971e, #ff6a00);
      background-size: 400% 400%;
      animation: gradientMove 12s ease infinite;
      color: #000; /* ✅ Ensure black text inside */
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* ===== Headings ===== */
    section h2 {
      font-size: 36px;
      margin-bottom: 20px;
      cursor: pointer;
      background: none;       /* ✅ Remove rainbow gradient */
      -webkit-text-fill-color: #000; /* ✅ Black heading text */
      color: #000;
    }

    section h2:hover {
      transform: scale(1.1);
      text-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    /* ===== Paragraphs ===== */
    section p {
      max-width: 850px;
      margin: 15px auto;
      font-size: 18px;
      background: rgba(255, 255, 255, 0.15);
      padding: 15px;
      border-radius: 12px;
      backdrop-filter: blur(5px);
      color: #000; /* ✅ Black text */
    }

    section p:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
    }

    /* ===== Lists ===== */
    ul {
      max-width: 850px;
      margin: 20px auto;
      text-align: left;
      list-style: none;
      padding: 0;
    }

    ul li {
      margin: 12px 0;
      padding: 12px 18px;
      border-radius: 12px;
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(5px);
      cursor: pointer;
      font-size: 18px;
      color: #000; /* ✅ Black list text */
    }

    ul li:hover {
      transform: translateX(10px) scale(1.05);
      background: rgba(255,255,255,0.35);
      color: #000; /* ✅ Keep black even on hover */
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }

    ul li strong { color: #000; } /* ✅ Strong text black */

    /* ===== Button ===== */
    .btn {
      display: inline-block;
      margin-top: 40px;
      padding: 16px 55px;
      background: linear-gradient(90deg, #ff6ec4, #7873f5, #4facfe, #43e97b);
      background-size: 300% 300%;
      color: #000; /* ✅ Black button text */
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn:hover {
      transform: scale(1.1) rotate(-2deg);
      box-shadow: 0 0 25px rgba(0,0,0,0.4);
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
      section { padding: 60px 20px; }
      section h2 { font-size: 28px; }
      section p, ul li { font-size: 16px; }
    }
  </style>
</head>
<body>

  <!-- About -->
  <section class="about">
    <h2>About Us 🍲</h2>
    <p>
      At <strong>Ghar Ka Swad</strong>, we believe that nothing compares to the comfort of home-cooked food. 
      Founded with the idea of bringing the authentic taste of homemade meals to people who live away from home, 
      we provide fresh, hygienic, and delicious tiffin services across the city.
    </p>
    <p>
      Our team carefully prepares each meal with love and care, using quality ingredients and traditional recipes 
      that remind you of “maa ke haath ka khana.” Whether you’re a student, working professional, or someone who 
      simply misses the taste of home, we’re here to serve you healthy food that feels personal and satisfying.
    </p>
  </section>

  <!-- Mission -->
  <section class="mission">
    <h2>Our Mission 🌱</h2>
    <p>
      Our mission is to design and deliver meals that have a positive impact on people’s lives. 
      We work every day to create food that is easy to enjoy, affordable, and full of care. 
      We measure success not only in numbers, but in the real improvements we bring to individuals and communities.
    </p>
    <ul>
      <li><strong>Serve Quality & Hygiene:</strong> Nutritious meals made with fresh ingredients every day.</li>
      <li><strong>Bring Comfort:</strong> Food that brings the same comfort as home-cooked meals.</li>
      <li><strong>Affordability for All:</strong> Healthy eating accessible for students, professionals, and families.</li>
      <li><strong>Sustainability:</strong> Reduce food waste & encourage eco-friendly packaging.</li>
      <li><strong>Customer First:</strong> Improve continuously based on feedback for joy in every meal.</li>
    </ul>
  </section>

  <!-- Vision -->
  <section class="vision">
    <h2>Our Vision 🌟</h2>
    <p>
      Our vision is to become the most trusted name in home-style tiffin services, where every bite delivers warmth, 
      freshness, and nostalgia of home. We aim to bridge the gap for people living away from their families by ensuring 
      they never have to compromise on taste, health, or care in their daily meals.
    </p>
    <button class="btn">Close</button>
  </section>

</body>
</html>