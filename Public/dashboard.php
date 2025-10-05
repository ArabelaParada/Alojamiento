<?php
session_start();
include '../config/db.php';
$user_id = $_SESSION['user_id'];

$all = mysqli_query($conn, "SELECT * FROM alojamientos");
$mine = mysqli_query($conn, "
    SELECT a.* FROM alojamientos a
    INNER JOIN user_alojamientos ua ON a.id = ua.alojamiento_id
    WHERE ua.user_id = $user_id
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $a_id = $_POST['alojamiento_id'];
    mysqli_query($conn, "INSERT INTO user_alojamientos (user_id, alojamiento_id) VALUES ($user_id, $a_id)");
    header("Location: dashboard.php");
}
?>

<h1>Mis Alojamientos</h1>
<?php while ($row = mysqli_fetch_assoc($mine)): ?>
    <div><?= $row['nombre'] ?> 
        <a href="delete_alojamiento.php?id=<?= $row['id'] ?>">Eliminar</a>
    </div>
<?php endwhile; ?>

<h2>Seleccionar nuevos:</h2>
<form method="POST">
    <select name="alojamiento_id">
        <?php while ($row = mysqli_fetch_assoc($all)): ?>
            <option value="<?= $row['id'] ?>"><?= $row['nombre'] ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Agregar</button>
</form>