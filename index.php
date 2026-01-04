<?php
require_once 'includes/db_connect.php';

// Silenciar errores temporalmente para la verificación inicial
error_reporting(0);
ini_set('display_errors', 0);

// Verificar si la tabla SERVICIOS existe antes de interactuar con ella
$table_exists_check = $conn->query("SHOW TABLES LIKE 'SERVICIOS'");
$table_exists = $table_exists_check && $table_exists_check->num_rows == 1;

if ($table_exists) {
    // Verificar si la tabla de servicios está vacía y, si es así, llenarla con datos iniciales.
    $check_sql = "SELECT COUNT(*) as count FROM SERVICIOS";
    $result = $conn->query($check_sql);
    if ($result && $result->fetch_assoc()['count'] == 0) {
        $seed_sql = "
        INSERT INTO SERVICIOS (id_servicio, Nombre_servicio, Descripcion, Precio) VALUES
        (1, 'Consulta General', 'Revisión completa de la salud de su mascota, ideal para chequeos anuales.', 50000),
        (2, 'Vacunación', 'Aplicación de vacunas esenciales para proteger a su mascota de enfermedades comunes.', 80000),
        (3, 'Cirugía', 'Procedimientos quirúrgicos de baja complejidad con anestesia local o general según se requiera.', 250000);
        ";
        $conn->multi_query($seed_sql);
        // Es necesario "limpiar" los resultados de multi_query para hacer nuevas consultas
        while ($conn->next_result()) {;}
    }

    // Obtener los servicios de la base de datos para mostrarlos
    $servicios_sql = "SELECT * FROM SERVICIOS";
    $servicios_result = $conn->query($servicios_sql);
}

// Reactivar el reporte de errores normal
error_reporting(E_ALL);
ini_set('display_errors', 1);

$agendamiento_exitoso = isset($_GET['agendamiento']) && $_GET['agendamiento'] === 'exitoso';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria K-ninos</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .servicio { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; display: flex; align-items: center; transition: box-shadow 0.3s ease; }
        .servicio:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .servicio img { max-width: 150px; margin-right: 20px; border-radius: 5px; }
        .servicio-info { flex-grow: 1; }
        .servicio-info h3 { margin-top: 0; color: #0056b3; }
        .agendar-btn { background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s ease; }
        .agendar-btn:hover { background-color: #218838; }
        .error-msg { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success-msg { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-size: 1.1em; }
    </style>
</head>
<body>
    <header>
        <img src="Imagenes/LOGO.png" alt="Logo K-ninos">
        <h1>Veterinaria K-ninos</h1>
    </header>

    <div class="container" id="servicios">

        <?php if ($agendamiento_exitoso): ?>
            <div class="success-msg">
                <strong>¡Cita agendada con éxito!</strong> Nos pondremos en contacto contigo para confirmar los detalles.
            </div>
        <?php endif; ?>

        <h2>Nuestros Servicios</h2>
        <p>A continuación encontrará los servicios que ofrecemos. Haga clic en "Agendar" para reservar una cita.</p>
        
        <?php if (!$table_exists): ?>
            <div class="error-msg">
                <strong>Error de configuración:</strong> La tabla `SERVICIOS` no se encuentra en la base de datos `AgendamientoKN`. Por favor, asegúrese de que la base de datos y las tablas se hayan creado correctamente.
            </div>
        <?php elseif ($servicios_result && $servicios_result->num_rows > 0): ?>
            <?php while($servicio = $servicios_result->fetch_assoc()): ?>
                <div class="servicio">
                    <img src="Imagenes/<?php echo strtolower(explode(' ', $servicio['Nombre_servicio'])[0]); ?>.jpg" alt="<?php echo htmlspecialchars($servicio['Nombre_servicio']); ?>">
                    <div class="servicio-info">
                        <h3><?php echo htmlspecialchars($servicio['Nombre_servicio']); ?></h3>
                        <p><?php echo htmlspecialchars($servicio['Descripcion']); ?></p>
                        <p><strong>Precio:</strong> $<?php echo number_format($servicio['Precio']); ?></p>
                    </div>
                    <a href="agendar.php?servicio_id=<?php echo $servicio['id_servicio']; ?>" class="agendar-btn">Agendar</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay servicios disponibles en este momento. Por favor, intente más tarde.</p>
        <?php endif; ?>

    </div>

    <footer>
        <p>&copy; 2026 Veterinaria K-ninos | <a href="admin/login.php">Panel de Administrador</a></p>
    </footer>
</body>
</html>
<?php
// Cerrar la conexión solo si se estableció y la tabla existía
if ($table_exists) {
    $conn->close();
}
?>
