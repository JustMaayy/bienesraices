<?php
include 'conexion.php';

// Recibir datos del formulario
$nombre = $_POST['nombre_promotor'];
$apellido_paterno = $_POST['apellido_paterno_promotor'];
$apellido_materno = $_POST['apellido_materno_promotor'];
$dni = $_POST['dni_promotor'];
$telefono = $_POST['telefono_promotor'];
$empresa = $_POST['empresa_promotor'];
$email = $_POST['email_promotor'];
$licencia = $_POST['licencia_promotor'];

// Preparar la consulta
$sql = "INSERT INTO promotores 
(nombre, apellido_paterno, apellido_materno, dni, telefono, empresa, email, licencia)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $nombre, $apellido_paterno, $apellido_materno, $dni, $telefono, $empresa, $email, $licencia);

// Ejecutar y devolver mensaje
if ($stmt->execute()) {
    echo "Promotor guardado correctamente.";
} else {
    echo "Error al guardar promotor: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
