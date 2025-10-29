<?php
// Modo Medio: preguntas de dificultad media y manejo POST fallback
session_start();

// Banco de 15 preguntas nivel medio
$questions = [
    ['text'=>'¿Cuál es el resultado de 13 × 7?','options'=>['90','91','93','95'],'answer'=>1],
    ['text'=>'¿Qué país tiene la mayor superficie territorial?','options'=>['Canadá','China','Estados Unidos','Rusia'],'answer'=>3],
    ['text'=>'¿Quién pintó "La persistencia de la memoria"?','options'=>['Picasso','Dalí','Van Gogh','Kandinsky'],'answer'=>1],
    ['text'=>'¿Cuál es la raíz cuadrada de 144?','options'=>['10','12','14','16'],'answer'=>1],
    ['text'=>'¿En informática, qué significa "CPU"?','options'=>['Central Process Unit','Central Processing Unit','Computer Primary Unit','Control Processing Unit'],'answer'=>1],
    ['text'=>'¿Qué vitamina es liposoluble?','options'=>['Vitamina C','Vitamina B1','Vitamina A','Vitamina B12'],'answer'=>2],
    ['text'=>'¿Cuál es el río más largo del mundo (según algunos conteos)?','options'=>['Amazonas','Nilo','Yangtsé','Misisipi'],'answer'=>0],
    ['text'=>'¿Quién escribió "Crimen y castigo"?','options'=>['Dostoyevski','Tolstóy','Gogol','Pushkin'],'answer'=>0],
    ['text'=>'¿Qué elemento tiene número atómico 26?','options'=>['Cobre','Hierro','Níquel','Zinc'],'answer'=>1],
    ['text'=>'¿Cuál es la capital de Australia?','options'=>['Sídney','Melbourne','Canberra','Perth'],'answer'=>2],
    ['text'=>'¿Qué campo estudia la conducta humana y procesos mentales?','options'=>['Sociología','Antropología','Psicología','Pedagogía'],'answer'=>2],
    ['text'=>'¿Qué año marcó el fin de la Segunda Guerra Mundial?','options'=>['1943','1944','1945','1946'],'answer'=>2],
    ['text'=>'¿Cuál es la distancia aproximada Tierra-Luna (km)?','options'=>['384.400','150.000','1.000.000','40.000'],'answer'=>0],
    ['text'=>'¿Qué país inventó el papel?','options'=>['China','Egipto','Grecia','India'],'answer'=>0],
    ['text'=>'¿Cuál es la unidad de medida de la resistencia eléctrica?','options'=>['Voltio','Amperio','Ohmio','Watt'],'answer'=>2],
];

// Fallback para recibir POST directo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalScore'])) {
    $finalScore = (int)$_POST['finalScore'];
    $_SESSION['last_medium_score'] = $finalScore;
    header('Content-Type: application/json');
    echo json_encode(['status'=>'ok','score'=>$finalScore]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - Modo Medio</title>
    <link rel="stylesheet" href="../css/SMM_styles.css">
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
        <h2>Modo Medio — 15 preguntas</h2>

        <!-- HUD: puntaje, pregunta actual, temporizador -->
        <div id="hud">
            <div>Puntaje: <span id="score">0</span></div>
            <div>Pregunta <span id="current">1</span>/<span id="total">15</span></div>
            <div>Tiempo: <span id="timer">0</span>s</div>
        </div>

        <!-- Área de preguntas renderizada por quizEngine.js -->
        <section id="question-area"></section>

        <div id="controls" class="hidden">
            <button id="nextBtn">Siguiente</button>
        </div>

        <div id="result-area" class="hidden"></div>
    </main>

    <footer></footer>

    <script>
        // Pasamos preguntas y configuración (tiempo y puntos) al motor JS
        window.questionsData = <?php echo json_encode($questions, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); ?>;
        window.quizConfig = { difficulty: 'medio', timePerQuestion: 15, maxPointsPerQuestion: 150 };
    </script>
    <script src="../scripts/quizEngine.js"></script>
</body>
</html>