<?php
session_start();
include '../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $desc   = $_POST['descripcion'];
    $img    = $_POST['imagen_url'];
    $admin_id = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO alojamientos (nombre, descripcion, imagen_url, creado_por) VALUES ('$nombre', '$desc', '$img', $admin_id)");
    header("Location: admin.php");
}
?>

<h1>Panel de Administrador</h1>
<form method="POST">
    <input name="nombre" placeholder="Nombre del alojamiento">
    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <input name="imagen_url" placeholder="URL de la imagen">
    <button type="submit">Agregar Alojamiento</button>
</form>
