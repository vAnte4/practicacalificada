<?php
$host = 'localhost';
$dbname = 'prueba';
$username = 'root';   // cambia según tu usuario
$password = '';       // cambia según tu contraseña

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa";
    echo "<br>";
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
