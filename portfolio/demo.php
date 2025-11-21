<?php
// under-construction.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Under Construction</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .container {
      max-width: 600px;
      padding: 20px;
      background: rgba(0, 0, 0, 0.6);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.5);
    }

    h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      color: #fcd34d;
    }

    p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      color: #d1d5db;
    }

    .countdown {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 20px;
      color: #38bdf8;
    }

    .social-icons a {
      margin: 0 10px;
      text-decoration: none;
      color: #fcd34d;
      font-size: 1.5rem;
      transition: 0.3s;
    }

    .social-icons a:hover {
      color: #38bdf8;
    }

    footer {
      margin-top: 25px;
      font-size: 0.9rem;
      color: #9ca3af;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🚧 Under Construction 🚧</h1>
    <p>Our website is currently under construction. We’ll be here soon with a new awesome experience!</p>

    <!-- Countdown Timer -->
    <div class="countdown" id="countdown">00d : 00h : 00m : 00s</div>

    <!-- Social Links -->
    <div class="social-icons">
      <a href="#">🌐</a>
      <a href="#">🐦</a>
      <a href="#">📘</a>
      <a href="#">📸</a>
    </div>

    <footer>© <?php echo date("Y"); ?> YourCompany. All rights reserved.</footer>
  </div>

  <script>
    // Countdown Script (7 days from now)
    const countdown = document.getElementById('countdown');
    const targetDate = new Date();
    targetDate.setDate(targetDate.getDate() + 7);

    function updateCountdown() {
      const now = new Date();
      const diff = targetDate - now;

      if (diff <= 0) {
        countdown.textContent = "We are live!";
        return;
      }

      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const minutes = Math.floor((diff / (1000 * 60)) % 60);
      const seconds = Math.floor((diff / 1000) % 60);

      countdown.textContent = `${days}d : ${hours}h : ${minutes}m : ${seconds}s`;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
  </script>
</body>
</html>
