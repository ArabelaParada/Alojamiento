<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    mysqli_query($conn, $query);
    header("Location: login.php");
}
?>

<form method="POST">
    <input name="username" placeholder="Usuario">
    <input name="email" placeholder="Email">
    <input name="password" placeholder="Contraseña" type="password">
    <button type="submit">Registrarse</button>
</form>
