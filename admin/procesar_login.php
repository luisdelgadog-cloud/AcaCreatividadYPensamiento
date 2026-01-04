<?php
session_start();

require_once '../includes/db_connect.php';

// Redirigir si no es una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$id_usuario = $_POST['id_usuario'];
$password = $_POST['password'];
$error_url = "login.php?error=invalid_credentials";

// 1. Verificar la contraseña fija
if ($password !== 'veintidosdiez1988') {
    header("Location: " . $error_url);
    exit;
}

// 2. Verificar que el usuario existe y es administrador
// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT tipo_usuario FROM USUARIO WHERE Id_usuario = ?");
if ($stmt === false) {
    // Error en la preparación de la consulta
    header("Location: login.php?error=db_error");
    exit;
}

$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // 3. Comprobar el tipo de usuario
    if ($user['tipo_usuario'] === 'administrador') {
        // Autenticación exitosa
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $id_usuario;
        header("Location: panel.php");
        exit;
    } else {
        // El usuario existe pero no es administrador
        header("Location: " . $error_url);
        exit;
    }
} else {
    // El usuario no existe
    header("Location: " . $error_url);
    exit;
}

$stmt->close();
$conn->close();
?>