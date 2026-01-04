<?php
$error_msg = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
            $error_msg = 'El ID de usuario o la contraseña son incorrectos.';
            break;
        case 'db_error':
            $error_msg = 'Ha ocurrido un error en la base de datos. Inténtelo de nuevo.';
            break;
        default:
            $error_msg = 'Ha ocurrido un error inesperado.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login de Administrador</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Acceso de Administrador</h2>

        <?php if (!empty($error_msg)): ?>
            <p class="error"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <form action="procesar_login.php" method="POST">
            <div>
                <label for="id_usuario">ID de Usuario:</label>
                <input type="text" id="id_usuario" name="id_usuario" required>
            </div>
            <br>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <br>
            <div>
                <input type="submit" value="Ingresar">
            </div>
        </form>
         <div style="text-align: center; margin-top: 20px;">
            <a href="../index.php">Volver a la página principal</a>
        </div>
    </div>
</body>
</html>
