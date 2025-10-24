<?php
include 'conexion.php';

// Recibir datos del formulario
$tipo_operacion = $_POST['tipo_operacion'];
$fecha_operacion = $_POST['fecha_operacion'];
$direccion = $_POST['direccion'];
$tipo_propiedad = $_POST['tipo_propiedad'];
$metros_cuadrados = $_POST['metros_cuadrados'];
$habitaciones = $_POST['habitaciones'];
$banos = $_POST['banos'];
$precio = $_POST['precio'];
$descripcion = $_POST['descripcion'];
$caracteristicas = $_POST['caracteristicas'];

// Preparar consulta
$sql = "INSERT INTO propiedades
(tipo_operacion, fecha_operacion, direccion, tipo_propiedad, metros_cuadrados, habitaciones, banos, precio, descripcion, caracteristicas)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssiidds",
    $tipo_operacion, 
    $fecha_operacion, 
    $direccion, 
    $tipo_propiedad, 
    $metros_cuadrados, 
    $habitaciones, 
    $banos, 
    $precio, 
    $descripcion, 
    $caracteristicas
);

// Ejecutar y devolver mensaje
if ($stmt->execute()) {
    echo "Propiedad guardada correctamente.";
} else {
    echo "Error al guardar propiedad: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

