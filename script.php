<?php
// Esto es como CONECTARSE 
$conexion = new mysqli("localhost", "root", "", "chichilo");

// Obtener los datos que escribiste en el formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$nro_mesa = $_POST['nro_mesa'];
$fecha = $_POST['fecha'];
$horario = $_POST['horario'];
$telefono = $_POST['telefono'];

// Así agregas registros a la base de datos, hazlo desde html
$sql = "INSERT INTO reserva (nombre, apellido, nro_mesa, fecha, horario, telefono)
        VALUES ('$nombre', '$apellido', '$nro_mesa', '$fecha', '$horario', '$telefono')";
// OPCIONAL verifica si se conecta
if ($conexion->query($sql) === TRUE) {
    header("Location: realizada.html");
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}
?>