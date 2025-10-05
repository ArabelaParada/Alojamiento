<?php
session_start();
include '../config/db.php';

$user_id = $_SESSION['user_id'];
$alojamiento_id = $_GET['id'];

mysqli_query($conn, "DELETE FROM user_alojamientos WHERE user_id = $user_id AND alojamiento_id = $alojamiento_id");
header("Location: dashboard.php");

