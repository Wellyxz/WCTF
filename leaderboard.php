<?php
session_start();

// Redirect ke halaman login jika user belum login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Sertakan file koneksi database
include 'db.php';

$users = [];
$top_three = [];
$remaining_users = [];

try {
    // Ambil semua pengguna, urutkan berdasarkan skor tertinggi
    $stmt = $conn->prepare("SELECT username, score FROM users ORDER BY score DESC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ambil 3 pengguna teratas untuk podium
    if (count($users) >= 3) {
        $top_three = array_slice($users, 0, 3);
        $remaining_users = array_slice($users, 3);
    } else {
        $top_three = $users;
        $remaining_users = [];
    }

    // Definisikan title dan warna untuk 3 peringkat teratas
    $podium_data = [
        ['title' => 'Legend Hunter', 'color' => '#FFD700', 'rank_icon' => '🥇', 'class' => 'first', 'height' => '300px'],
        ['title' => 'Master Hunter', 'color' => '#C0C0C0', 'rank_icon' => '🥈', 'class' => 'second', 'height' => '250px'],
        ['title' => 'Hero Hunter', 'color' => '#CD7F32', 'rank_icon' => '🥉', 'class' => 'third', 'height' => '200px']
    ];

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Leaderboard - CTF</title>
    <link rel="stylesheet" href="leaderboard.css" />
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
            <h2>🏆 Leaderboard</h2>

            <div class="podium">
                <?php
                $podium_order = [1, 0, 2]; // Urutan visual podium: 2nd, 1st, 3rd
                
                if (count($top_three) > 0) {
                    foreach ($podium_order as $index) {
                        if (isset($top_three[$index])) {
                            $user = $top_three[$index];
                            $data = $podium_data[$index];
                ?>
                <div class="podium-box <?= $data['class'] ?>" style="height: <?= $data['height'] ?>">
                    <div class="rank"><?= $data['rank_icon'] ?></div>
                    <div class="name"><?= htmlspecialchars($user['username']) ?></div>
                    <div class="score"><?= $user['score'] ?></div>
                    <div class="title-podium" style="color: <?= $data['color'] ?>">
                        <?= $data['title'] ?>
                    </div>
                </div>
                <?php
                        }
                    }
                }
                ?>
            </div>

            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Posisi</th>
                        <th>Nama Peserta</th>
                        <th>Skor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 4;
                    foreach ($remaining_users as $user): ?>
                    <tr>
                        <td><?= $rank++ ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= $user['score'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS("particles-js", {
            "particles": { "number": { "value": 100, "density": { "enable": true, "value_area": 800 }}, "color": { "value": "#00ffcc" }, "shape": { "type": "circle" }, "opacity": { "value": 0.5 }, "size": { "value": 3 }, "line_linked": { "enable": true, "distance": 150, "color": "#00ffcc", "opacity": 0.4, "width": 1 }, "move": { "enable": true, "speed": 2 } }, "interactivity": { "detect_on": "canvas", "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": false } }, "modes": { "grab": { "distance": 140, "line_linked": { "opacity": 0.8 } } } }, "retina_detect": true });
    </script>
</body>
</html>