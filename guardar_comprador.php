<?php
include 'conexion.php';

// Recibir datos del formulario
$nombre = $_POST['nombre_comprador'];
$apellido_paterno = $_POST['apellido_paterno_comprador'];
$apellido_materno = $_POST['apellido_materno_comprador'];
$dni = $_POST['dni_comprador'];
$telefono = $_POST['telefono_comprador'];
$direccion = $_POST['direccion_comprador'];
$email = $_POST['email_comprador'];
$observaciones = $_POST['observaciones_comprador'];

// Preparar consulta
$sql = "INSERT INTO compradores
(nombre, apellido_paterno, apellido_materno, dni, telefono, direccion, email, observaciones)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $nombre, $apellido_paterno, $apellido_materno, $dni, $telefono, $direccion, $email, $observaciones);

// Ejecutar y devolver mensaje
if ($stmt->execute()) {
    echo "Comprador guardado correctamente.";
} else {
    echo "Error al guardar comprador: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

