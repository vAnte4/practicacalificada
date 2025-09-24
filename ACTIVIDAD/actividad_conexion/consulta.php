<?php
include 'conexion.php';

$stmt = $pdo->query("SELECT * FROM usuarios");

while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $fila['id'] . " - Nombre: " . $fila['nombre'] . " - Email: " . $fila['email'] . "<br>";
}
?>
