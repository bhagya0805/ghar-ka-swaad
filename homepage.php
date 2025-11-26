<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GHAR KA SWAD - HOME</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ===== General Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e3f2fd;
            background-image: radial-gradient(circle, rgba(66, 165, 245, 0.08) 1.5px, transparent 1px);
            background-size: 22px 22px;
            color: #333;
            line-height: 1.6;
            position: relative;
        }

        /* ===== Header ===== */
        header {
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(90deg, #1976d2, #42a5f5);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin-right: 10px;
        }

        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease;
        }

        nav ul li a::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: #bbdefb;
            transition: width 0.3s;
        }

        nav ul li a:hover {
            color: #e1f5fe;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* ===== Admin Icon ===== */
        .admin-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 0 15px #42a5f5; /* blue glow */
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .admin-logo:hover {
            transform: scale(1.1);
            box-shadow: 0 0 25px #2196f3; /* brighter glow on hover */
            border-color: #bbdefb;
        }

        /* ===== Center Logo ===== */
        .center-logo {
            display: flex;
            justify-content: center;
            margin: 40px 0 20px;
        }

        .center-logo img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 0 25px #42a5f5; /* blue glow */
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .center-logo img:hover {
            transform: scale(1.08);
            box-shadow: 0 0 35px #2196f3; /* brighter glow on hover */
            border-color: #90caf9;
        }

        /* ===== Hero Section ===== */
        .hero {
            text-align: center;
            padding: 30px 20px 60px;
            color: #333;
            position: relative;
        }

        #element {
            font-size: 32px;
            font-weight: bold;
            min-height: 50px;
            color: #0d47a1;
            text-shadow: 0 2px 6px rgba(100, 181, 246, 0.8);
        }

        /* ===== About Section ===== */
        .about1 {
            max-width: 850px;
            margin: 40px auto;
            padding: 40px 30px;
            font-size: 20px;
            text-align: center;
            background: #ffffffd9;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            color: #444;
            position: relative;
            z-index: 1;
        }

        .about1:hover {
            transform: scale(1.03);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
            color: #1976d2;
        }

        .about1 strong {
            font-size: 22px;
            color: #0d47a1;
            transition: color 0.3s ease;
        }

        .about1:hover strong {
            color: #1e88e5;
        }

        /* ===== Top-Right Image ===== */
        .top-right-image-container {
            position: absolute;
            top: 120px;
            right: 30px;
            width: 300px;
            height: 250px;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 0 25px #42a5f5; /* blue glow */
            transition: box-shadow 0.3s ease;
        }

        .top-right-image-container:hover {
            box-shadow: 0 0 35px #2196f3; /* brighter glow on hover */
        }

        .top-right-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.5s ease-in-out;
        }

        /* ===== Footer ===== */
        footer {
            background: linear-gradient(90deg, #1976d2, #42a5f5);
            color: #fff;
            text-align: center;
            padding: 30px;
            margin-top: 60px;
            font-size: 15px;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.2);
            transition: background 0.3s ease;
        }

        footer:hover {
            background: linear-gradient(90deg, #42a5f5, #1976d2);
        }

        .footer-content {
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-contact, .footer-social {
            margin: 15px;
            text-align: left;
        }

        .footer-contact h4, .footer-social h4 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #bbdefb;
        }

        .footer-contact p, .footer-social a {
            color: #e1f5fe;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-contact a:hover {
            color: #fff;
        }

        .footer-social a {
            font-size: 24px;
            margin-right: 15px;
            color: #e1f5fe;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .footer-social a:hover {
            color: #fff;
            transform: scale(1.2);
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <ul>
                <li><a href="sign_in.php" id="signLink">Sign in</a></li>
                <li><a href="login.php" id="loginLink">Login</a></li>
                <li><a href="about_us.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
           <a href="admin-page.php"><img src="admin.png" alt="Admin" class="admin-logo"></a>
        </nav>
    </header>

    <!-- Top-right changing image -->
    <div class="top-right-image-container">
        <img src="home_bg1.png" id="topRightImage" alt="Tiffin with food">
    </div>

    <div class="center-logo">
        <img src="logo.jpeg" alt="logo">
    </div>

    <section class="hero">
        <div id="element"></div>
        <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
        <script>
            var typed = new Typed('#element', {
                strings: [
                    'Swagat hai apka Ghar Ka Swad mein',
                    'Ghar ki yaadon ka asli swaad',
                    'Order karo, ghar ka khana pao',
                    'Har bite mein pyaar mehsoos karo'
                ],
                typeSpeed: 60,
                showCursor: false,
                loop: true
            });
        </script>
    </section>

    <section class="about1">
        At <strong>Ghar Ka Swad</strong>, we believe that food is more than just a meal – 
        it’s love, comfort, and health served on your plate. 
        Our tiffin service brings you freshly cooked, hygienic, and tasty meals 
        that remind you of <em>maa ke haath ka khana</em>.
    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Ghar Ka Swad | All Rights Reserved</p>
            <div class="footer-contact">
                <h4>Created by</h4>
                <p>Kavya, Nilanshu, Bhaghy</p> 
            </div>
            <div class="footer-social">
                <h4>Follow Us</h4>
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </footer>

    <script>
        const images = [
            'home_bg1.png',
            'img5.jpg',
            'home_bg.png',
            'img6.jpg'
        ];
        let currentIndex = 0;
        const topRightImage = document.getElementById('topRightImage');

        setInterval(() => {
            currentIndex = (currentIndex + 1) % images.length;
            topRightImage.src = images[currentIndex];
        }, 5000);
    </script>

</body>
</html>