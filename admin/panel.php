<?php
session_start();

// Si el admin no está logueado, redirigir al login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db_connect.php';

// Consulta para obtener todas las citas con información del usuario y servicio
$sql = "SELECT
            cs.id_cita,
            cs.FECHA_CITA,
            u.Nombre AS nombre_usuario,
            u.Apellido AS apellido_usuario,
            u.Correo AS correo_usuario,
            s.Nombre_servicio
        FROM CITA_SERVICIO cs
        JOIN USUARIO u ON cs.id_usuario = u.Id_usuario
        JOIN SERVICIOS s ON cs.id_servicio = s.id_servicio
        ORDER BY cs.FECHA_CITA DESC";

$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .logout-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Panel de Administración</h1>
    </header>
    <div class="container">
        <h2>Citas Agendadas</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Cita</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Correo</th>
                        <th>Servicio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id_cita']); ?></td>
                            <td><?php echo htmlspecialchars($row['FECHA_CITA']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_usuario'] . ' ' . $row['apellido_usuario']); ?></td>
                            <td><?php echo htmlspecialchars($row['correo_usuario']); ?></td>
                            <td><?php echo htmlspecialchars($row['Nombre_servicio']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay citas agendadas por el momento.</p>
        <?php endif; ?>

        <a href="logout.php" class="logout-link">Cerrar Sesión</a>
    </div>
</body>
</html>
<?php
$conn->close();
?>
