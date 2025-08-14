<?php
ob_start();
session_start();
// Gunakan db_config.php untuk koneksi PDO
include 'db.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';

    // Validasi
    if (empty($username) || empty($password) || empty($confirm) || empty($email)) {
        $pesan = "Isi semua field!";
    } elseif ($password !== $confirm) {
        $pesan = "Password dan konfirmasi tidak cocok!";
    } else {
        try {
            // Cek apakah username sudah dipakai
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user_exists = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user_exists) {
                $pesan = "Username sudah digunakan.";
            } else {
                // Hash dan simpan
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
                
                if ($stmt->execute([$username, $hashedPassword, $email])) {
                    header("Location: login.php");
                    exit;
                } else {
                    $pesan = "Gagal daftar.";
                }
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
 <title>Daftar Akun - CTF</title>
 <link rel="stylesheet" href="register.css" />
</head>
<body>
 <header>
   <h1><img src="images/Premium Vector _ Fox head Vector illustration Letter W Monogram design wolf face vector template.jfif" alt="Logo WellCTF" class="logo-icon" />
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
     <h2>Daftar Akun</h2>
     <form method="POST" action="register.php">
        <?php if (!empty($pesan)): ?>
          <p style="color: red;"><?= $pesan ?></p>
         <?php endif; ?>
       <label for="username">Username</label>
       <input type="text" id="username" name="username" required />

       <label for="email">Email</label>
       <input type="email" id="email" name="email" required />

       <label for="password">Password</label>
       <input type="password" id="password" name="password" required />

       <label for="confirm">Konfirmasi Password</label>
       <input type="password" id="confirm" name="confirm" required />

       <button type="submit">Daftar</button>
       <p class="info">Sudah punya akun? <a href="login.php">Login di sini</a></p>
     </form>
   </div>
 </section>

 <footer>
   <p>&copy; 2025 Platform CTF. Dibuat oleh Waly.</p>
 </footer>
</body>
</html>