<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Grafik Skor Keseluruhan - WCTF</title>
    <link rel="stylesheet" href="overall_score_graph.css" />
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
            <h2>Grafik Score</h2>
            <div class="chart-container" style="height: 500px;">
                <canvas id="overallScoreChart"></canvas>
                <div id="no-data-message" style="display: none; color: var(--muted); text-align: center; margin-top: 200px;">
                    Belum ada riwayat skor. Selesaikan tantangan untuk melihat grafik.
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        let overallScoreChart;

        async function fetchAndRenderChart() {
            try {
                const response = await fetch('get_graph_data.php');
                const data = await response.json();

                if (data.has_data) {
                    document.getElementById('overallScoreChart').style.display = 'block';
                    document.getElementById('no-data-message').style.display = 'none';
                    
                    if (overallScoreChart) {
                        // Perbarui data yang ada pada grafik
                        overallScoreChart.data.labels = data.labels;
                        overallScoreChart.data.datasets = data.datasets;
                        overallScoreChart.update();
                    } else {
                        // Buat grafik baru jika belum ada
                        const ctx = document.getElementById('overallScoreChart').getContext('2d');
                        overallScoreChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: data.labels,
                                datasets: data.datasets
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: {
                                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                                        ticks: { color: '#fff' }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                                        ticks: { color: '#fff' }
                                    }
                                },
                                plugins: {
                                    legend: { labels: { color: '#fff' } }
                                }
                            }
                        });
                    }
                } else {
                    // Tampilkan pesan jika tidak ada data
                    document.getElementById('overallScoreChart').style.display = 'none';
                    document.getElementById('no-data-message').style.display = 'block';
                }

            } catch (error) {
                console.error('Error fetching graph data:', error);
            }
        }
        
        // Panggil fungsi untuk pertama kali
        fetchAndRenderChart();

        // Panggil fungsi setiap 5 detik untuk update real-time
        setInterval(fetchAndRenderChart, 5000); // 5000 ms = 5 detik
        
        particlesJS("particles-js", {
            "particles": { "number": { "value": 100, "density": { "enable": true, "value_area": 800 }}, "color": { "value": "#00ffcc" }, "shape": { "type": "circle" }, "opacity": { "value": 0.5 }, "size": { "value": 3 }, "line_linked": { "enable": true, "distance": 150, "color": "#00ffcc", "opacity": 0.4, "width": 1 }, "move": { "enable": true, "speed": 2 } }, "interactivity": { "detect_on": "canvas", "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": false } }, "modes": { "grab": { "distance": 140, "line_linked": { "opacity": 0.8 } } } }, "retina_detect": true
        });
    </script>
</body>
</html>