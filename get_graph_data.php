<?php
header('Content-Type: application/json');
include 'db.php';

$response = [
    'labels' => [],
    'datasets' => [],
    'has_data' => false
];

try {
    // Ambil riwayat skor dengan JOIN untuk mendapatkan nama pengguna
    $stmt = $conn->prepare("
        SELECT sh.user_id, sh.score, sh.recorded_at, u.username
        FROM score_history sh
        JOIN users u ON sh.user_id = u.id
        ORDER BY sh.recorded_at ASC
    ");
    $stmt->execute();
    $all_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($all_history)) {
        $response['has_data'] = true;

        // Mendapatkan semua label waktu unik
        $all_timestamps = array_column($all_history, 'recorded_at');
        $graph_labels = array_unique(array_map(function($t) {
            return date('Y-m-d H:i', strtotime($t));
        }, $all_timestamps));
        sort($graph_labels);
        $response['labels'] = array_values($graph_labels); // Memastikan indeks numerik

        // Mengelompokkan riwayat skor berdasarkan user_id dan username
        $user_data = [];
        foreach ($all_history as $record) {
            if (!isset($user_data[$record['user_id']])) {
                $user_data[$record['user_id']] = [
                    'username' => $record['username'],
                    'history' => []
                ];
            }
            $user_data[$record['user_id']]['history'][] = $record;
        }

        // Palet warna yang konsisten
        $color_palette = ['#00ffcc', '#ff9900', '#ff0066', '#66ff33', '#33ccff', '#ffcc00', '#cc00ff', '#ff6600'];
        $i = 0;

        foreach ($user_data as $user_id => $user) {
            $scores = [];
            $current_score = 0;
            $history_index = 0;

            foreach ($response['labels'] as $label) {
                while ($history_index < count($user['history']) && date('Y-m-d H:i', strtotime($user['history'][$history_index]['recorded_at'])) <= $label) {
                    $current_score = $user['history'][$history_index]['score'];
                    $history_index++;
                }
                $scores[] = $current_score;
            }

            $response['datasets'][] = [
                'label' => htmlspecialchars($user['username']),
                'data' => $scores,
                'borderColor' => $color_palette[$i % count($color_palette)],
                'borderWidth' => 2,
                'fill' => false,
                'tension' => 0.4
            ];
            $i++;
        }
    }

} catch(PDOException $e) {
    // Tangani error database jika diperlukan
}

echo json_encode($response);
?>