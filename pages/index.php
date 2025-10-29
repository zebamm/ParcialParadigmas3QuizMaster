<?php
// Página principal: muestra enlaces a los modos y carga estilos globales.
// No lógica PHP adicional necesaria aquí por ahora.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster</title>
    <!-- Estilos globales (minimalistas y responsive) -->
    <link rel="stylesheet" href="../css/SMM_styles.css">
</head>
<body>
    <header>
        <!-- Encabezado con título y navegación principal -->
        <h1>QuizMaster</h1>
        <nav class="navbar">
            <img src="imgs/navbar_hamburguer.png" alt="Abrir Menu">
            <ul class="navbar-menu">
                <!-- Enlaces del sitio -->
                <li><b><a href="index.php">Inicio</a></b></li>
                <li><b><a href="rankings.php">Ranking</a></b></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Texto introductorio y botones para elegir dificultad -->
        <h1>QuizMaster - Trivia</h1>
        <h2>Pon a prueba tus conocimientos!</h2>
        <h3>Elige un nivel de dificultad</h3>
        <div class="opciones">
            <a href="modoFacil.php"><button type="button">Modo Fácil</button></a>
            <a href="ModoMedio.php"><button type="button">Modo Medio</button></a>
            <a href="modoDificil.php"><button type="button">Modo Difícil</button></a>
        </div>
    </main>

    <footer>
        <!-- Pie de página (vacío por ahora) -->
    </footer>
</body>
</html>