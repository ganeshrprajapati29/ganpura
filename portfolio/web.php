<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My PHP Website</title>
  <style>
    /* Reset & Fonts */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; line-height: 1.6; }

    /* Navbar */
    header {
      background: #1a1a2e;
      padding: 15px 20px;
      color: #fff;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav { display: flex; justify-content: space-between; align-items: center; }
    nav h2 { font-size: 24px; }
    nav ul { list-style: none; display: flex; }
    nav ul li { margin-left: 20px; }
    nav ul li a {
      text-decoration: none; color: #fff;
      transition: 0.3s;
    }
    nav ul li a:hover { color: #fcd34d; }

    /* Hero */
    .hero {
      height: 100vh;
      background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
      color: #fff;
      display: flex; flex-direction: column;
      justify-content: center; align-items: center;
      text-align: center; padding: 20px;
    }
    .hero h1 { font-size: 3rem; margin-bottom: 20px; }
    .hero p { font-size: 1.2rem; margin-bottom: 30px; }
    .btn {
      padding: 10px 20px;
      background: #fcd34d; color: #000;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn:hover { background: #38bdf8; color: #fff; }

    /* Sections */
    section { padding: 80px 20px; text-align: center; }
    section h2 { font-size: 2.5rem; margin-bottom: 20px; color: #0f3460; }
    section p { max-width: 800px; margin: auto; margin-bottom: 20px; }

    /* Services */
    .services { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .card {
      background: #f3f4f6;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .card h3 { margin-bottom: 10px; color: #16213e; }

    /* Contact Form */
    form {
      max-width: 500px; margin: auto;
      display: flex; flex-direction: column;
    }
    input, textarea {
      margin: 10px 0; padding: 12px;
      border: 1px solid #ccc; border-radius: 5px;
      font-size: 1rem;
    }
    button {
      padding: 12px;
      background: #0f3460; color: #fff;
      border: none; border-radius: 5px;
      font-size: 1rem; cursor: pointer;
      transition: 0.3s;
    }
    button:hover { background: #38bdf8; }

    /* Footer */
    footer {
      background: #1a1a2e; color: #fff;
      padding: 20px; text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header>
    <nav>
      <h2>MySite</h2>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero" id="home">
    <h1>Welcome to My PHP Website</h1>
    <p>This is a professional single-page website built with PHP + HTML + CSS.</p>
    <a href="#services" class="btn">Explore Services</a>
  </section>

  <!-- About -->
  <section id="about">
    <h2>About Us</h2>
    <p>
      We are a passionate team providing modern web solutions.
      Our mission is to create responsive, professional, and user-friendly websites
      for businesses and individuals worldwide.
    </p>
  </section>

  <!-- Services -->
  <section id="services">
    <h2>Our Services</h2>
    <div class="services">
      <div class="card">
        <h3>🌐 Web Development</h3>
        <p>Modern and responsive websites tailored to your business needs.</p>
      </div>
      <div class="card">
        <h3>📱 App Development</h3>
        <p>Mobile apps with smooth UI and excellent performance.</p>
      </div>
      <div class="card">
        <h3>🎯 Digital Marketing</h3>
        <p>SEO, social media, and growth strategies to expand your reach.</p>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact">
    <h2>Contact Us</h2>
    <form method="post" action="">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
    <?php
    // Simple form handler
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $name = htmlspecialchars($_POST['name']);
      $email = htmlspecialchars($_POST['email']);
      $message = htmlspecialchars($_POST['message']);
      echo "<p style='margin-top:20px; color:green;'>Thank you, $name! Your message has been received.</p>";
    }
    ?>
  </section>

  <!-- Footer -->
  <footer>
    <p>© <?php echo date("Y"); ?> MySite. All rights reserved.</p>
  </footer>

</body>
</html>
