<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Menggunakan file koneksi
include 'db.php';

$challenges = [];
$solvedChallenges = [];
$categories = [];

try {
    // Ambil user_id dari username
    $stmt_user = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt_user->execute([$_SESSION['username']]);
    $user = $stmt_user->fetch(PDO::FETCH_ASSOC);
    $user_id = $user['id'];
    $_SESSION['user_id'] = $user_id;

    // Ambil daftar tantangan
    $stmt = $conn->prepare("SELECT id, title, category, points FROM challenges ORDER BY category, points ASC");
    $stmt->execute();
    $challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ambil daftar tantangan yang sudah diselesaikan oleh user saat ini
    $stmt_solved = $conn->prepare("SELECT challenge_id FROM solved_challenges WHERE user_id = ?");
    $stmt_solved->execute([$user_id]);
    $solved_results = $stmt_solved->fetchAll(PDO::FETCH_COLUMN);
    $solvedChallenges = array_flip($solved_results);

    $categories = array_unique(array_column($challenges, 'category'));

} catch(PDOException $e) {
    die("Database Error.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Daftar Soal - WCTF</title>
    <link rel="stylesheet" href="challenge.css"/>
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
            <h2>Challenge</h2>
            <div class="category-nav">
                <?php foreach ($categories as $category): ?>
                    <a href="#<?= str_replace(' ', '', strtolower($category)) ?>">
                        <?= htmlspecialchars(ucwords($category)) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php 
            $current_category = '';
            foreach ($challenges as $challenge): 
                if ($challenge['category'] !== $current_category):
                    if ($current_category !== ''): ?>
                        </div></section>
                    <?php endif;
                    $current_category = $challenge['category']; ?>
                    <section class="challenge-section">
                        <h3 id="<?= str_replace(' ', '', strtolower($current_category)) ?>">
                            <?= htmlspecialchars(ucwords($current_category)) ?>
                        </h3>
                        <div class="card-list">
                <?php endif; ?>
                            <div class="card <?= isset($solvedChallenges[$challenge['id']]) ? 'solved' : '' ?>">
                                <h4><?= htmlspecialchars($challenge['title']) ?></h4>
                                <p>Poin: <?= $challenge['points'] ?></p>
                                <button onclick="openModal(<?= $challenge['id'] ?>)">Kerjakan</button>
                            </div>
            <?php endforeach; ?>
            <?php if ($current_category !== ''): ?>
                </div></section>
            <?php endif; ?>
        </section>
    </main>
    <div class="modal" id="challenge-modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 id="modal-title"></h3>
            <p id="modal-description"></p>
            <img id="modal-image" src="" alt="Gambar Challenge" class="modal-img" style="display: none;" />
            <a id="download-link" href="#" download style="display: none;">📎 Download File</a>
            <input type="text" id="flag-input" placeholder="Masukkan flag di sini..." />
            <input type="hidden" id="modal-challenge-id" value="">
            <button onclick="submitFlag()">Submit Flag</button>
            <div id="notif" style="margin-top: 10px; font-weight: bold;"></div>
        </div>
    </div>

    <script>
        function openModal(challengeId) {
            fetch(`get_challenge_details.php?challenge_id=${challengeId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === "ok") {
                        const challenge = data.data;
                        document.getElementById("modal-title").textContent = challenge.title;
                        document.getElementById("modal-description").innerHTML = challenge.description || "Deskripsi tidak tersedia.";
                        document.getElementById("modal-challenge-id").value = challenge.id; // Menyimpan ID tantangan

                        const modalImage = document.getElementById("modal-image");
                        const downloadLink = document.getElementById("download-link");

                        if (challenge.image_path) {
                            modalImage.src = challenge.image_path;
                            modalImage.style.display = "block";
                        } else {
                            modalImage.style.display = "none";
                        }

                        if (challenge.download_path) {
                            downloadLink.href = challenge.download_path;
                            downloadLink.style.display = "inline-block";
                        } else {
                            downloadLink.style.display = "none";
                        }

                        document.getElementById("challenge-modal").style.display = "block";
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengambil data.");
                });
        }

        function closeModal() {
            document.getElementById("challenge-modal").style.display = "none";
            document.getElementById("notif").innerHTML = ""; // Bersihkan notifikasi
        }

        function submitFlag() {
            const flag = document.getElementById("flag-input").value;
            const challengeId = document.getElementById("modal-challenge-id").value;
            const notif = document.getElementById("notif");

            const formData = new FormData();
            formData.append('flag', flag);
            formData.append('challenge_id', challengeId);

            fetch("submit_flag.php", {
                method: "POST",
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.status === "success") {
                    notif.innerHTML = `✅ ${data.message}`;
                    notif.style.color = "green";
                    document.getElementById("flag-input").value = "";
                    setTimeout(() => {
                        window.location.reload(); // Refresh halaman untuk update skor
                    }, 1500);
                } else {
                    notif.innerHTML = `❌ ${data.message}`;
                    notif.style.color = "red";
                }
            })
            .catch((error) => {
                notif.innerHTML = "❌ Terjadi kesalahan saat mengirim flag.";
                notif.style.color = "red";
                console.error("Error:", error);
            });
        }
    </script>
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