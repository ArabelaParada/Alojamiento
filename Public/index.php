<?php
include '../config/db.php';

$query = "SELECT * FROM alojamientos";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Alojamientos</title>
</head>
<body>
    <h1>Lista de Alojamientos</h1>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div style="border:1px solid #ccc; margin:10px; padding:10px;">
            <h2><?= htmlspecialchars($row['nombre']) ?></h2>
            <p><?= htmlspecialchars($row['descripcion']) ?></p>
            <?php if ($row['imagen_url']): ?>
                <img src="<?= $row['imagen_url'] ?>" width="200">
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</body>
</html>
