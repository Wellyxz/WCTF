<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$score_labels = [];
$score_data = [];

try {
    // Ambil riwayat skor pengguna dari tabel score_history
    $stmt_history = $conn->prepare("SELECT score, recorded_at FROM score_history WHERE user_id = ? ORDER BY recorded_at ASC");
    $stmt_history->execute([$user_id]);
    $score_history = $stmt_history->fetchAll(PDO::FETCH_ASSOC);
    
    // Format data untuk grafik
    foreach ($score_history as $history) {
        $score_labels[] = date('Y-m-d H:i', strtotime($history['recorded_at']));
        $score_data[] = $history['score'];
    }

} catch(PDOException $e) {
    die("Database Error.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Riwayat Skor - WCTF</title>
    <link rel="stylesheet" href="score_history.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <section class="container">
            <h2>Riwayat Poin <?= htmlspecialchars($username) ?></h2>
            <div class="chart-container">
                <canvas id="scoreChart"></canvas>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        const ctx = document.getElementById('scoreChart').getContext('2d');
        const scoreChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($score_labels); ?>,
                datasets: [{
                    label: 'Poin',
                    data: <?= json_encode($score_data); ?>,
                    borderColor: '#00ffc3',
                    backgroundColor: 'rgba(0, 255, 195, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { color: '#333' },
                        ticks: { color: '#fff' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#333' },
                        ticks: { color: '#fff' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#fff' } }
                }
            }
        });
        particlesJS("particles-js", {
            "particles": { "number": { "value": 100, "density": { "enable": true, "value_area": 800 }}, "color": { "value": "#00ffcc" }, "shape": { "type": "circle" }, "opacity": { "value": 0.5 }, "size": { "value": 3 }, "line_linked": { "enable": true, "distance": 150, "color": "#00ffcc", "opacity": 0.4, "width": 1 }, "move": { "enable": true, "speed": 2 } }, "interactivity": { "detect_on": "canvas", "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": false } }, "modes": { "grab": { "distance": 140, "line_linked": { "opacity": 0.8 } } } }, "retina_detect": true
        });
    </script>
</body>
</html>