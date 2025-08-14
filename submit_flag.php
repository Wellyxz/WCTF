<?php
// submit_flag.php
session_start();
header('Content-Type: application/json');

include 'db.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login untuk submit flag.']);
    exit;
}

$challenge_id = $_POST['challenge_id'] ?? '';
$submitted_flag = $_POST['flag'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($challenge_id) || empty($submitted_flag)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
    exit;
}

try {
    // Ambil flag yang benar dan poin
    $stmt_challenge = $conn->prepare("SELECT flag, points FROM challenges WHERE id = ?");
    $stmt_challenge->execute([$challenge_id]);
    $challenge = $stmt_challenge->fetch(PDO::FETCH_ASSOC);

    if (!$challenge) {
        echo json_encode(['status' => 'error', 'message' => 'Tantangan tidak ditemukan.']);
        exit;
    }

    if ($submitted_flag === $challenge['flag']) {
        // Flag benar, cek apakah user sudah menyelesaikannya
        $stmt_check = $conn->prepare("SELECT id FROM solved_challenges WHERE user_id = ? AND challenge_id = ?");
        $stmt_check->execute([$user_id, $challenge_id]);

        if ($stmt_check->fetch()) {
            echo json_encode(['status' => 'info', 'message' => 'Flag ini sudah pernah Anda submit sebelumnya.']);
        } else {
            // Flag benar dan belum diselesaikan, tambahkan poin dan catat
            $conn->beginTransaction();

            // Tambahkan entri ke tabel solved_challenges
            $stmt_insert = $conn->prepare("INSERT INTO solved_challenges (user_id, challenge_id) VALUES (?, ?)");
            $stmt_insert->execute([$user_id, $challenge_id]);
            
            // Tambahkan poin ke user
            $stmt_update_score = $conn->prepare("UPDATE users SET score = score + ? WHERE id = ?");
            $stmt_update_score->execute([$challenge['points'], $user_id]);
            
            // --- KODE BARU DIMULAI DI SINI ---
            
            // Ambil skor terbaru pengguna setelah diupdate
            $stmt_get_new_score = $conn->prepare("SELECT score FROM users WHERE id = ?");
            $stmt_get_new_score->execute([$user_id]);
            $new_score = $stmt_get_new_score->fetchColumn();

            // Tambahkan entri baru ke tabel score_history
            $stmt_insert_history = $conn->prepare("INSERT INTO score_history (user_id, score, recorded_at) VALUES (?, ?, NOW())");
            $stmt_insert_history->execute([$user_id, $new_score]);
            
            // --- KODE BARU SELESAI ---

            $conn->commit();

            echo json_encode(['status' => 'success', 'message' => "Flag benar Good hacker😎! Anda mendapatkan {$challenge['points']} poin."]);
        }
    } else {
        // Flag salah
        echo json_encode(['status' => 'error', 'message' => 'Flag salah, coba lagi hacker😁.']);
    }
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>