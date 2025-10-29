<?php
// Rankings: consulta la BD y muestra top N por dificultad.
// Requiere la conexión PDO centralizada en scripts/SMM_DBconnection.php
require __DIR__ . '/../scripts/SMM_DBconnection.php';

/**
 * Obtener el top N de mejores puntuaciones por usuario para una dificultad.
 * - $pdo: conexión PDO activa
 * - $difficulty: 'facil'|'medio'|'dificil'
 * - $limit: número máximo de filas a devolver (se inyecta como entero en la consulta)
 *
 * La consulta agrupa por usuario y selecciona la mejor puntuación (MAX) para ordenar.
 */
function get_top_by_difficulty($pdo, $difficulty, $limit = 10) {
    $limit = (int)$limit; // asegurar entero para evitar inyección y errores de sintaxis
    $sql = "
        SELECT u.nombre, MAX(s.score) AS best_score, MIN(s.created_at) AS first_at
        FROM scores s
        JOIN usuarios u ON s.user_id = u.id
        WHERE s.difficulty = ?
        GROUP BY u.id
        ORDER BY best_score DESC, first_at ASC
        LIMIT {$limit}
    ";
    $stmt = $pdo->prepare($sql);
    // Ejecutamos con el parámetro de dificultad (el límite ya se incorporó directamente)
    $stmt->execute([$difficulty]);
    return $stmt->fetchAll();
}

// Cargar top 10 para cada dificultad
$topFacil = get_top_by_difficulty($pdo, 'facil', 10);
$topMedio = get_top_by_difficulty($pdo, 'medio', 10);
$topDificil = get_top_by_difficulty($pdo, 'dificil', 10);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - Rankings</title>
    <link rel="stylesheet" href="../css/SMM_styles.css">
    <style>
        /* Estilos mínimos locales para las tarjetas de ranking (mantienen el minimalismo) */
        .rankings { display:flex; gap:18px; flex-wrap:wrap; }
        .rank-card { flex:1 1 280px; background:#fff; border:1px solid var(--border-color); border-radius:10px; padding:12px; box-shadow:var(--shadow); }
        .rank-card h3{margin:0 0 8px 0;font-size:1rem;color:var(--secondary-color)}
        table{width:100%;border-collapse:collapse;font-size:0.95rem}
        th,td{padding:8px 6px;text-align:left;border-top:1px solid #f0f0f0}
        th{font-weight:700;color:var(--muted-text-color);font-size:0.85rem}
        .rank-num{width:28px;font-weight:700;color:var(--primary-color)}
        .empty { color:var(--muted-text-color); font-style:italic; padding:8px 0; }
        @media (max-width:720px){ .rankings{flex-direction:column} }
    </style>
</head>
<body>
    <header>
        <h1>QuizMaster</h1>
        <nav class="navbar">
            <img src="imgs/navbar_hamburguer.png" alt="Abrir Menu">
            <ul class="navbar-menu">
                <li><b><a href="index.php">Inicio</a></b></li>
                <li><b><a href="rankings.php">Ranking</a></b></li>
            </ul>
        </nav>
    </header>

    <main class="quiz-container">
        <h2>Rankings — Mejores puntuaciones por dificultad</h2>

        <div class="rankings">
            <!-- Tarjeta Fácil -->
            <div class="rank-card" aria-live="polite">
                <h3>Fácil</h3>
                <?php if (count($topFacil) === 0): ?>
                    <div class="empty">No hay puntuaciones aún.</div>
                <?php else: ?>
                    <table>
                        <thead><tr><th>#</th><th>Jugador</th><th>Puntaje</th></tr></thead>
                        <tbody>
                        <?php foreach ($topFacil as $i => $row): ?>
                            <tr>
                                <td class="rank-num"><?= $i+1 ?></td>
                                <td><?= htmlspecialchars($row['nombre']) ?></td>
                                <td><?= (int)$row['best_score'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Tarjeta Medio -->
            <div class="rank-card" aria-live="polite">
                <h3>Medio</h3>
                <?php if (count($topMedio) === 0): ?>
                    <div class="empty">No hay puntuaciones aún.</div>
                <?php else: ?>
                    <table>
                        <thead><tr><th>#</th><th>Jugador</th><th>Puntaje</th></tr></thead>
                        <tbody>
                        <?php foreach ($topMedio as $i => $row): ?>
                            <tr>
                                <td class="rank-num"><?= $i+1 ?></td>
                                <td><?= htmlspecialchars($row['nombre']) ?></td>
                                <td><?= (int)$row['best_score'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Tarjeta Difícil -->
            <div class="rank-card" aria-live="polite">
                <h3>Difícil</h3>
                <?php if (count($topDificil) === 0): ?>
                    <div class="empty">No hay puntuaciones aún.</div>
                <?php else: ?>
                    <table>
                        <thead><tr><th>#</th><th>Jugador</th><th>Puntaje</th></tr></thead>
                        <tbody>
                        <?php foreach ($topDificil as $i => $row): ?>
                            <tr>
                                <td class="rank-num"><?= $i+1 ?></td>
                                <td><?= htmlspecialchars($row['nombre']) ?></td>
                                <td><?= (int)$row['best_score'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <p style="margin-top:14px;"><a href="index.php">← Volver al inicio</a></p>
    </main>

    <footer></footer>
</body>
</html>