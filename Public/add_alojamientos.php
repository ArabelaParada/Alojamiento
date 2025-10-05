<?php
session_start();

// Validar que el usuario está logueado y es admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Si pasa la validación, continúa el contenido de la página
include 'includes/header.php';
?>

<h1>Bienvenido al panel de administrador</h1>
<!-- Aquí va el formulario o la lógica para agregar alojamientos -->

<?php include 'includes/footer.php'; ?>
