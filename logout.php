<?php
session_start();        // Mulai session
session_destroy();      // Hapus semua session
header("Location: index.php"); // Redirect ke halaman login
exit;
?>
