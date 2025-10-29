<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Method not allowed']);
    exit;
}

// incluir la conexión PDO central
require __DIR__ . '/SMM_DBconnection.php';

$finalScore = isset($_POST['finalScore']) ? (int)$_POST['finalScore'] : null;
$difficulty = isset($_POST['difficulty']) ? $_POST['difficulty'] : 'facil';
$username = isset($_POST['username']) ? trim($_POST['username']) : null;

if ($finalScore === null) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing finalScore']);
    exit;
}

try {
    $pdo->beginTransaction();

    // determine user id: session user_id or create / lookup by username
    $userId = null;
    if (!empty($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
    } elseif (!empty($username)) {
        // lookup
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        if ($row) {
            $userId = (int)$row['id'];
        } else {
            $ins = $pdo->prepare('INSERT INTO usuarios (nombre, puntuacion) VALUES (?, 0)');
            $ins->execute([$username]);
            $userId = (int)$pdo->lastInsertId();
        }
    }

    // fallback: create anonymous user
    if ($userId === null) {
        $anonName = 'anon_' . bin2hex(random_bytes(4));
        $ins = $pdo->prepare('INSERT INTO usuarios (nombre, puntuacion) VALUES (?, 0)');
        $ins->execute([$anonName]);
        $userId = (int)$pdo->lastInsertId();
    }

    // insert score
    $insScore = $pdo->prepare('INSERT INTO scores (user_id, difficulty, score, created_at) VALUES (?, ?, ?, NOW())');
    $insScore->execute([$userId, $difficulty, $finalScore]);

    // update usuarios.puntuacion if this is higher
    $update = $pdo->prepare('UPDATE usuarios SET puntuacion = GREATEST(puntuacion, ?) WHERE id = ?');
    $update->execute([$finalScore, $userId]);

    $pdo->commit();

    echo json_encode(['status'=>'ok','score'=>$finalScore,'user_id'=>$userId]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit;
}
?>