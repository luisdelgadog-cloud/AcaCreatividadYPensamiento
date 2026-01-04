<?php
session_start();
require_once 'includes/db_connect.php';

// Validar que se haya seleccionado un servicio
if (!isset($_GET['servicio_id']) || !is_numeric($_GET['servicio_id'])) {
    header("Location: index.php");
    exit;
}

$servicio_id = $_GET['servicio_id'];

// Obtener nombre del servicio
$stmt = $conn->prepare("SELECT Nombre_servicio FROM SERVICIOS WHERE id_servicio = ?");
$stmt->bind_param("i", $servicio_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    // Si el servicio no existe, redirigir
    header("Location: index.php");
    exit;
}
$servicio = $result->fetch_assoc();
$nombre_servicio = $servicio['Nombre_servicio'];

// Recuperar datos del formulario si hay un error para no perderlos
$nombre = htmlspecialchars($_GET['nombre'] ?? '');
$apellido = htmlspecialchars($_GET['apellido'] ?? '');
$correo = htmlspecialchars($_GET['correo'] ?? '');
$telefono = htmlspecialchars($_GET['telefono'] ?? '');
$direccion = htmlspecialchars($_GET['direccion'] ?? '');
$nombre_mascota = htmlspecialchars($_GET['nombre_mascota'] ?? '');
$especie = htmlspecialchars($_GET['especie'] ?? '');
$fecha_nacimiento = htmlspecialchars($_GET['fecha_nacimiento'] ?? '');
$sexo = htmlspecialchars($_GET['sexo'] ?? '');

$error_msg = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'date_taken':
            $error_msg = 'La fecha seleccionada ya no está disponible. Por favor, elija otra.';
            break;
        case 'db_error':
            $error_msg = 'Hubo un problema al guardar su cita. Por favor, intente de nuevo.';
            break;
        case 'missing_fields':
            $error_msg = 'Por favor, complete todos los campos requeridos.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-span-2 { grid-column: span 2; }
        .form-group { display: flex; flex-direction: column; }
        label { margin-bottom: 5px; font-weight: bold; }
        input, select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .submit-btn { background-color: #007bff; color: white; font-size: 16px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <header><h1>Agendar Cita para: <?php echo htmlspecialchars($nombre_servicio); ?></h1></header>
    <div class="container">
        <?php if ($error_msg): ?><p class="error"><?php echo $error_msg; ?></p><?php endif; ?>

        <form action="procesar_agendamiento.php" method="POST">
            <input type="hidden" name="servicio_id" value="<?php echo $servicio_id; ?>">

            <fieldset class="form-span-2">
                <legend><h2>Datos del Cliente</h2></legend>
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>" required>
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" value="<?php echo $apellido; ?>" required>
                </div>
                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" value="<?php echo $correo; ?>" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono" value="<?php echo $telefono; ?>" required>
                </div>
                <div class="form-group form-span-2">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo $direccion; ?>" required>
                </div>
            </fieldset>
            
            <fieldset class="form-span-2">
                <legend><h2>Datos de la Mascota</h2></legend>
                <div class="form-group">
                    <label for="nombre_mascota">Nombre de la Mascota:</label>
                    <input type="text" id="nombre_mascota" name="nombre_mascota" value="<?php echo $nombre_mascota; ?>" required>
                </div>
                <div class="form-group">
                    <label for="especie">Especie:</label>
                    <input type="text" id="especie" name="especie" placeholder="Ej: Perro, Gato" value="<?php echo $especie; ?>" required>
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $fecha_nacimiento; ?>" required>
                </div>
                <div class="form-group">
                    <label for="sexo">Sexo:</label>
                    <select id="sexo" name="sexo" required>
                        <option value="macho" <?php echo ($sexo === 'macho') ? 'selected' : ''; ?>>Macho</option>
                        <option value="hembra" <?php echo ($sexo === 'hembra') ? 'selected' : ''; ?>>Hembra</option>
                    </select>
                </div>
            </fieldset>

            <fieldset class="form-span-2">
                <legend><h2>Fecha de la Cita</h2></legend>
                <div class="form-group">
                    <label for="fecha_cita">Seleccione el día:</label>
                    <input type="date" id="fecha_cita" name="fecha_cita" required min="<?php echo date('Y-m-d'); ?>">
                </div>
            </fieldset>

            <div class="form-group form-span-2">
                <input type="submit" value="Confirmar Agendamiento" class="submit-btn">
            </div>
        </form>
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php">Cancelar y volver al inicio</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>