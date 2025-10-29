<?php
// Modo Difícil: conjunto de preguntas difíciles y fallback POST
session_start();

// Banco de 15 preguntas nivel difícil
$questions = [
    ['text'=>'¿Cuál es la derivada de sin(x)?','options'=>['cos(x)','-cos(x)','sin(x)','-sin(x)'],'answer'=>0],
    ['text'=>'¿Cuál es la capital de Kazajistán?','options'=>['Astaná (Nur-Sultan)','Almatý','Taskent','Bishkek'],'answer'=>0],
    ['text'=>'¿Qué físico formuló la teoría de la relatividad general?','options'=>['Newton','Einstein','Tesla','Bohr'],'answer'=>1],
    ['text'=>'Cuál es la constante de gravitación universal (aprox)?','options'=>['6.67×10^-11','9.81','3.00×10^8','1.60×10^-19'],'answer'=>0],
    ['text'=>'¿En criptografía, qué significa RSA?','options'=>['Rivest–Shamir–Adleman','Random Secure Algorithm','Relative Security Application','Robust Symmetric Access'],'answer'=>0],
    ['text'=>'¿Cuál es el idioma oficial de Irán?','options'=>['Árabe','Persa (Farsi)','Turco','Kurdo'],'answer'=>1],
    ['text'=>'¿Qué novela comienza con "Call me Ishmael"?','options'=>['Moby-Dick','Great Expectations','Ulysses','Heart of Darkness'],'answer'=>0],
    ['text'=>'¿Cuál es el número primo más pequeño que tiene 3 dígitos?','options'=>['101','103','107','109'],'answer'=>0],
    ['text'=>'¿Qué elemento tiene símbolo "Pb"?','options'=>['Plata','Plomo','Plutonio','Paladio'],'answer'=>1],
    ['text'=>'¿En programación, qué estructura usa LIFO?','options'=>['Cola','Pila (stack)','Árbol','Lista ligada'],'answer'=>1],
    ['text'=>'¿Cuál es la integral de 1/x dx?','options'=>['x','ln(x)','e^x','1/x^2'],'answer'=>1],
    ['text'=>'¿Qué año nació Alan Turing?','options'=>['1912','1916','1908','1920'],'answer'=>0],
    ['text'=>'¿Cuál es la capital de Mongolia?','options'=>['Ulan Bator','Astana','Hanoi','Colombo'],'answer'=>0],
    ['text'=>'¿Qué disco de Pink Floyd incluye "Money"?','options'=>['The Wall','The Dark Side of the Moon','Wish You Were Here','Animals'],'answer'=>1],
    ['text'=>'¿Cuál es el gas noble más pesado en condiciones estándar?','options'=>['Neón','Argón','Kriptón','Xenón'],'answer'=>3],
];

// Fallback para POST directo a este archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalScore'])) {
    $finalScore = (int)$_POST['finalScore'];
    $_SESSION['last_hard_score'] = $finalScore;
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
    <title>QuizMaster - Modo Difícil</title>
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
        <h2>Modo Difícil — 15 preguntas</h2>

        <div id="hud">
            <div>Puntaje: <span id="score">0</span></div>
            <div>Pregunta <span id="current">1</span>/<span id="total">15</span></div>
            <div>Tiempo: <span id="timer">0</span>s</div>
        </div>

        <section id="question-area"></section>

        <div id="controls" class="hidden">
            <button id="nextBtn">Siguiente</button>
        </div>

        <div id="result-area" class="hidden"></div>
    </main>

    <footer></footer>

    <script>
        // Pasamos preguntas y configuración específica al motor
        window.questionsData = <?php echo json_encode($questions, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); ?>;
        window.quizConfig = { difficulty: 'dificil', timePerQuestion: 10, maxPointsPerQuestion: 200 };
    </script>
    <script src="../scripts/quizEngine.js"></script>
</body>
</html>