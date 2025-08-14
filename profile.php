<?php
session_start();

// Redirect ke halaman login jika user belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Sertakan file koneksi database
include 'db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$user_email = '';
$user_score = 0;
$total_solved = 0;
$category_stats = [
    'Web Exploitation' => 0,
    'Cryptography' => 0,
    'Forensics' => 0,
    'Reverse Engineering' => 0,
    'Binary Exploitation' => 0,
    'OSINT' => 0,
];

try {
    // Ambil data lengkap pengguna (termasuk email dan skor)
    $stmt_user = $conn->prepare("SELECT email, score FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);
    if ($user_data) {
        $user_email = $user_data['email'];
        $user_score = $user_data['score'];
    }

    // Ambil daftar tantangan yang sudah diselesaikan dan hitung statistik
    $stmt_solved = $conn->prepare("
        SELECT c.category
        FROM solved_challenges sc
        JOIN challenges c ON sc.challenge_id = c.id
        WHERE sc.user_id = ?
    ");
    $stmt_solved->execute([$user_id]);
    $solved_challenges = $stmt_solved->fetchAll(PDO::FETCH_ASSOC);

    $total_solved = count($solved_challenges);


// ... (Logika PHP sebelum perulangan)

// Hitung jumlah tantangan yang diselesaikan per kategori
foreach ($solved_challenges as $challenge) {
    $category_from_db = $challenge['category'];
    
    // Periksa apakah kategori dari database ada di array statistik
    // Gunakan array_key_exists untuk pemeriksaan yang lebih aman
    if (array_key_exists($category_from_db, $category_stats)) {
        $category_stats[$category_from_db]++;
    }
}
// ... (Sisa kode PHP dan HTML)


} catch (PDOException $e) {
    // Tangani error database
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Profil Pengguna - CTF</title>
    <link rel="stylesheet" href="profile.css" />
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
            <div class="profile-box">
                <h2>👤 Profil Pengguna</h2>
                <p><strong>Username:</strong> <span><?= htmlspecialchars($username) ?></span></p>
                <p><strong>Email:</strong> <span><?= htmlspecialchars($user_email) ?></span></p>
                <p><strong>Total Poin:</strong> <span><?= $user_score ?></span></p>
                <p><strong>Challenge Selesai:</strong> <span><?= $total_solved ?></span></p>
                <h3>📊 Statistik Kategori</h3>
                <table class="category-stats">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>🔐 Crypto</td>
                            <td><?= $category_stats['Cryptography'] ?></td>
                        </tr>
                        <tr>
                            <td>🌐 Web Exploit</td>
                            <td><?= $category_stats['Web Exploitation'] ?></td>
                        </tr>
                        <tr>
                            <td>🔎 Forensics</td>
                            <td><?= $category_stats['Forensics'] ?></td>
                        </tr>
                        <tr>
                            <td>🧠 Reverse Eng.</td>
                            <td><?= $category_stats['Reverse Engineering'] ?></td>
                        </tr>
                        <tr>
                            <td>⚙️ Binary</td>
                            <td><?= $category_stats['Binary Exploitation'] ?></td>
                        </tr>
                        <tr>
                            <td>🕵️ OSINT</td>
                            <td><?= $category_stats['OSINT'] ?></td>
                        </tr>
                    </tbody>
                </table>
                <form action="score_history.php" method="get">
                <button type="submit" class="history-button">Lihat Riwayat Poin</button>
                </form>
                <form action="logout.php" method="GET">
                    <button type="submit">Logout</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
    </footer>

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
</html>