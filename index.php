<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WCTF</title>
  <link rel="stylesheet" href="index.css"/>
</head>

<body>
  <header>
    <h1>
     <img src="images/Premium Vector _ Fox head Vector illustration Letter W Monogram design wolf face vector template.jfif" alt="Logo WellCTF" class="logo-icon" />
     WCTF
    </h1>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <?php if (isset($_SESSION['username'])): ?>
        <li><a href="challenge.php">Challenge</a></li>
        <li><a href="leaderboard.php">Leaderboard</a></li>
        <li><a href="overall_score_graph.php">Grafik Score</a></li> 
        <li><a href="profile.php">Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
    </nav>
  </header>
  <main>
    <div id="particles-js"></div>
  <div class="particles-wrapper">
  <section class="hero">
    <img src="images/Stripe_CTF_2_0__Web_Edition_-removebg-preview.png" alt="Logo CTF" class="logo" />
    <h2>Welcome to WCTF!</h2>
    <p>Test your hacking skills</p>
    <p style="color: transparent;">WCTF{1n1_4d4l4h_rum4h}</p>
  </section>
  </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
particlesJS("particles-js", {
  "particles": {
    "number": { "value": 100, "density": { "enable": true, "value_area": 800 }},
    "color": { "value": "#00ffcc" },
    "shape": { "type": "circle" },
    "opacity": { "value": 0.5 },
    "size": { "value": 3 },
    "line_linked": {
      "enable": true,
      "distance": 150,
      "color": "#00ffcc",
      "opacity": 0.4,
      "width": 1
    },
    "move": { "enable": true, "speed": 2 }
  },
  "interactivity": {
    "detect_on": "canvas",
    "events": {
      "onhover": { "enable": true, "mode": "grab" },
      "onclick": { "enable": false }
    },
    "modes": {
      "grab": {
        "distance": 140,
        "line_linked": { "opacity": 0.8 }
      }
    }
  },
  "retina_detect": true
});
</script>


</body>
<footer>
    <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
</footer>
</html>
