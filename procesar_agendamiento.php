<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// 2. Recoger y sanitizar datos del formulario
$servicio_id = filter_input(INPUT_POST, 'servicio_id', FILTER_SANITIZE_NUMBER_INT);
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$apellido = filter_input(INPUT_POST, 'apellido', FILTER_SANITIZE_STRING);
$correo = filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL);
$telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$direccion = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_STRING);
$nombre_mascota = filter_input(INPUT_POST, 'nombre_mascota', FILTER_SANITIZE_STRING);
$especie = filter_input(INPUT_POST, 'especie', FILTER_SANITIZE_STRING);
$fecha_nacimiento = filter_input(INPUT_POST, 'fecha_nacimiento', FILTER_SANITIZE_STRING);
$sexo = filter_input(INPUT_POST, 'sexo', FILTER_SANITIZE_STRING);
$fecha_cita = filter_input(INPUT_POST, 'fecha_cita', FILTER_SANITIZE_STRING);

// 3. Validar campos obligatorios
$required_fields = [$servicio_id, $nombre, $apellido, $correo, $telefono, $direccion, $nombre_mascota, $especie, $fecha_nacimiento, $sexo, $fecha_cita];
foreach ($required_fields as $field) {
    if (empty($field)) {
        // Redirigir con error si un campo está vacío
        header("Location: agendar.php?error=missing_fields&" . http_build_query($_POST));
        exit;
    }
}

// 4. Construir URL de redirección en caso de error para no perder datos
$redirect_url = "agendar.php?servicio_id=$servicio_id&" . http_build_query(array_slice($_POST, 1));

// 5. Verificar disponibilidad de la fecha
$stmt = $conn->prepare("SELECT id_cita FROM CITA_SERVICIO WHERE FECHA_CITA = ?");
$stmt->bind_param("s", $fecha_cita);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    header("Location: $redirect_url&error=date_taken");
    exit;
}
$stmt->close();

// 6. Iniciar transacción para garantizar la integridad de los datos
$conn->begin_transaction();

try {
    // 7. Buscar si el usuario ya existe por su correo, sino crearlo
    $id_usuario = null;
    $stmt = $conn->prepare("SELECT Id_usuario FROM USUARIO WHERE Correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows > 0) {
        $user = $user_result->fetch_assoc();
        $id_usuario = $user['Id_usuario'];
    } else {
        $stmt_insert_user = $conn->prepare("INSERT INTO USUARIO (Nombre, Apellido, tipo_usuario, Correo, Telefono, Direccion, Fecha_registro) VALUES (?, ?, 'cliente', ?, ?, ?, CURDATE())");
        $stmt_insert_user->bind_param("sssss", $nombre, $apellido, $correo, $telefono, $direccion);
        $stmt_insert_user->execute();
        $id_usuario = $conn->insert_id;
        $stmt_insert_user->close();
    }
    $stmt->close();

    // 8. Insertar la mascota
    $stmt_insert_mascota = $conn->prepare("INSERT INTO MASCOTAS (id_usuario, nombre_mascota, especie, fecha_nacimiento, sexo) VALUES (?, ?, ?, ?, ?)");
    $stmt_insert_mascota->bind_param("issss", $id_usuario, $nombre_mascota, $especie, $fecha_nacimiento, $sexo);
    $stmt_insert_mascota->execute();
    $stmt_insert_mascota->close();

    // 9. Insertar la cita (Asumiendo que id_cita es AUTO_INCREMENT)
    $stmt_insert_cita = $conn->prepare("INSERT INTO CITA_SERVICIO (id_usuario, id_servicio, FECHA_CITA) VALUES (?, ?, ?)");
    $stmt_insert_cita->bind_param("iis", $id_usuario, $servicio_id, $fecha_cita);
    $stmt_insert_cita->execute();
    $stmt_insert_cita->close();

    // 10. Si todo fue bien, confirmar los cambios
    $conn->commit();

    // Redirigir a una página de éxito
    header("Location: index.php?agendamiento=exitoso");
    exit;

} catch (mysqli_sql_exception $exception) {
    // 11. Si algo falló, revertir los cambios
    $conn->rollback();
    
    // Redirigir con error
    header("Location: $redirect_url&error=db_error");
    exit;
} finally {
    $conn->close();
}
?>