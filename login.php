<?php
session_start();
// Gunakan db_config.php untuk koneksi PDO
include 'db.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi input kosong
    if (empty($username) || empty($password)) {
        $pesan = "Isi semua field!";
    } else {
        try {
            // Ambil user dari database
            $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
            // Gunakan metode execute dengan array untuk PDO
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Login sukses
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_id'] = $user['id'];
                    header("Location: challenge.php");
                    exit;
                } else {
                    $pesan = "Password salah!";
                }
            } else {
                $pesan = "Username tidak ditemukan!";
            }

        } catch (PDOException $e) {
            $pesan = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8" />
 <title>Login - CTF</title>
 <link rel="stylesheet" href="login.css" />
</head>

<body>
 <header>
   <h1> <img src="images/Premium Vector _ Fox head Vector illustration Letter W Monogram design wolf face vector template.jfif" alt="Logo WellCTF" class="logo-icon" />
     WCTF
   </h1>
   <nav>
     <ul>
       <li><a href="index.php">Home</a></li>
       <li><a href="login.php">Login</a></li>
       <li><a href="register.php">Register</a></li>
     </ul>
   </nav>
 </header>

 <section class="container">
   <div class="login-box">
     <h2>Login ke Platform</h2>
     <form method="POST" action="">
       <?php if (!empty($pesan)): ?>
          <p style="color: red;"><?= $pesan ?></p>
         <?php endif; ?>
       <label for="username">Username</label>
       <input type="text" id="username" name="username" required />

       <label for="password">Password</label>
       <input type="password" id="password" name="password" required />

       <button type="submit">Masuk</button>
       <p class="info">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
     </form>
   </div>
 </section>

 <footer>
   <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
 </footer>
</body>
</html>