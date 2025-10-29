<?php
// Modo Fácil: preguntas en array PHP, manejo de envío final (opcional)
// Se usa session para posibles datos persistentes del usuario.
session_start();

// Banco de 15 preguntas para modo fácil (texto, opciones y índice de respuesta correcta)
$questions = [
    ['text'=>'¿Cuál es la capital de España?','options'=>['Barcelona','Madrid','Sevilla','Valencia'],'answer'=>1],
    ['text'=>'¿Cuánto es 7 × 6?','options'=>['42','36','48','40'],'answer'=>0],
    ['text'=>'¿Qué planeta es conocido como el planeta rojo?','options'=>['Venus','Marte','Júpiter','Saturno'],'answer'=>1],
    ['text'=>'¿Cuál es el idioma principal de Brasil?','options'=>['Español','Portugués','Inglés','Francés'],'answer'=>1],
    ['text'=>'¿En qué continente está Egipto?','options'=>['Asia','Europa','África','Oceanía'],'answer'=>2],
    ['text'=>'¿Cuál es la fórmula química del agua?','options'=>['CO2','H2O','O2','NaCl'],'answer'=>1],
    ['text'=>'¿Qué instrumento tiene teclas y se toca con las manos?','options'=>['Violín','Flauta','Piano','Trompeta'],'answer'=>2],
    ['text'=>'¿Quién escribió "Don Quijote de la Mancha"?','options'=>['Gabriel García Márquez','Miguel de Cervantes','Pablo Neruda','Lope de Vega'],'answer'=>1],
    ['text'=>'¿Cuál es el océano más grande?','options'=>['Atlántico','Índico','Ártico','Pacífico'],'answer'=>3],
    ['text'=>'¿Cuántos segundos tiene un minuto?','options'=>['30','60','100','120'],'answer'=>1],
    ['text'=>'¿Cuál es la moneda de Japón?','options'=>['Yen','Won','Dólar','Euro'],'answer'=>0],
    ['text'=>'¿Qué gas respiramos principalmente?','options'=>['Nitrógeno','Oxígeno','Dióxido de carbono','Helio'],'answer'=>1],
    ['text'=>'¿En qué año llegó el hombre a la Luna (apolo 11)?','options'=>['1959','1969','1979','1989'],'answer'=>1],
    ['text'=>'¿Qué símbolo químico tiene el oro?','options'=>['Au','Ag','Fe','Pb'],'answer'=>0],
    ['text'=>'¿Cuál es la ciudad más poblada del mundo (por ciudad, no área metropolitana)?','options'=>['Tokio','Nueva York','Ciudad de México','São Paulo'],'answer'=>0],
];

// Si se recibe un POST directo a este archivo con finalScore (envío desde JS), responder JSON.
// save_score.php se usa preferiblemente, este bloque se mantiene como fallback/compatibilidad.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalScore'])) {
    $finalScore = (int)$_POST['finalScore'];
    $_SESSION['last_easy_score'] = $finalScore;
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
    <title>QuizMaster - Modo Fácil</title>
    <!-- Usar archivo único de estilos SMM_styles.css (responsive y minimal) -->
    <link rel="stylesheet" href="../css/SMM_styles.css">
</head>
<body>
    <header>
        <!-- Encabezado común -->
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
        <!-- HUD: puntaje, progreso y temporizador -->
        <h2>Modo Fácil — 15 preguntas</h2>
        <div id="hud">
            <div>Puntaje: <span id="score">0</span></div>
            <div>Pregunta <span id="current">1</span>/<span id="total">15</span></div>
            <div>Tiempo: <span id="timer">0</span>s</div>
        </div>

        <!-- Área donde el motor JS renderiza cada pregunta -->
        <section id="question-area"></section>

        <!-- Botón Siguiente (se muestra tras responder/timeout) -->
        <div id="controls" class="hidden">
            <button id="nextBtn">Siguiente</button>
        </div>

        <!-- Área de resultado/resumen final -->
        <div id="result-area" class="hidden"></div>
    </main>

    <footer></footer>

    <!-- Pasar preguntas y configuración al motor JS -->
    <script>
        // questionsData: array de preguntas; quizConfig: parámetros del quiz
        window.questionsData = <?php echo json_encode($questions, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); ?>;
        window.quizConfig = { difficulty: 'facil', timePerQuestion: 20, maxPointsPerQuestion: 100 };
    </script>
    <!-- Motor compartido de quiz (maneja temporizador, puntaje y envío a save_score.php) -->
    <script src="../scripts/quizEngine.js"></script>
</body>
</html>