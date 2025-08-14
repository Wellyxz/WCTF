<?php
// get_challenge_details.php
header('Content-Type: application/json');

include 'db.php';

$challenge_id = $_GET['challenge_id'] ?? null;

if (!$challenge_id) {
    echo json_encode(['status' => 'error', 'message' => 'ID tantangan tidak ditemukan.']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id, title, description, image_path, download_path, points FROM challenges WHERE id = ?");
    $stmt->execute([$challenge_id]);
    $challenge = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($challenge) {
        echo json_encode(['status' => 'ok', 'data' => $challenge]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Tantangan tidak ditemukan.']);
    }
} catch(PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>