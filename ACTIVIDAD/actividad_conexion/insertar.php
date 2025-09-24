<form method="post" action="">
    Nombre: <input type="text" name="nombre" required>
    Email: <input type="email" name="email" required>
    <button type="submit">Guardar</button>
</form>

<?php
include 'conexion.php';

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nombre' => $nombre, 'email' => $email]);

    echo "Usuario agregado con éxito";
}
?>
