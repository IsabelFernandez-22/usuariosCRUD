<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

$db = new Database();
$pdo = $db->getConnection();

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: index.php?mensaje=Usuario+eliminado+correctamente');
        exit;
    } catch (PDOException $e) {
        $error = 'Error al eliminar usuario: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Eliminar Usuario</h1>
        <a href="index.php" class="btn btn-secondary">Volver</a>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="confirmacion">
            <p>¿Estás seguro de eliminar este usuario?</p>
            <ul>
                <li><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></li>
                <li><strong>Apellido:</strong> <?= htmlspecialchars($usuario['apellido']) ?></li>
                <li><strong>Correo:</strong> <?= htmlspecialchars($usuario['correo']) ?></li>
            </ul>
            
            <form method="POST">
                <button type="submit" class="btn btn-danger">Confirmar Eliminación</button>
            </form>
        </div>
    </div>
</body>
</html>