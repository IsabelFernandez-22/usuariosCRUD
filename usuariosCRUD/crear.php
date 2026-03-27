<?php
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $celular = trim($_POST['celular'] ?? '');

    if (empty($nombre) || empty($apellido) || empty($correo)) {
        $error = 'Los campos nombre, apellido y correo son obligatorios';
    } else {
        try {
            $db = new Database();
            $pdo = $db->getConnection();
            
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido, correo, celular) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $correo, $celular]);
            
            header('Location: index.php?mensaje=Usuario+creado+correctamente');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'El correo ya está registrado';
            } else {
                $error = 'Error al crear usuario: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Nuevo Usuario</h1>
        <a href="index.php" class="btn btn-secondary">Volver</a>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido *</label>
                <input type="text" id="apellido" name="apellido" required>
            </div>

            <div class="form-group">
                <label for="correo">Correo *</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <div class="form-group">
                <label for="celular">Celular</label>
                <input type="text" id="celular" name="celular">
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
</body>
</html>