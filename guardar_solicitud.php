guardar_solicitud.php<?php
session_start();
// 1. Aquí incluyes tu conexión a la base de datos (Ej: $conexion)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dirigido_a        = $_POST['dirigido_a'];
    $remitente         = $_POST['remitente'];
    $fecha_limite      = $_POST['fecha_limite'];
    $tipo_solicitud    = $_POST['tipo_solicitud'];
    $cuerpo_solicitud  = $_POST['cuerpo_solicitud'];

    // 2. Haces el INSERT en tu base de datos
    // $sql = "INSERT INTO solicitudes (...) VALUES (...)";
    
    // 3. Obtienes el ID de lo que acabas de guardar (Supongamos que es el ID 25)
    $nuevo_id = 25; // Reemplazar con: mysqli_insert_id($conexion); ó $pdo->lastInsertId();

    // 4. Guardamos el ID en la sesión para el botón de la barra superior
    $_SESSION['ultima_solicitud_id'] = $nuevo_id;

    // 5. Redirigimos al usuario a la pantalla principal con un mensaje de éxito
    header("Location: index.php?guardado=exito");
    exit();
}
?>