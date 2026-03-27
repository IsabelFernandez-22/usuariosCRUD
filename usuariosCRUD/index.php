<?php
require_once 'config/database.php';

$db = new Database();
$pdo = $db->getConnection();

$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - CRUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Reset básico */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body { background: #f0f2f5; color: #333; }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 20px;
            font-weight: 700;
            color: #2c3e50;
            text-align: center;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-primary { background-color: #27ae60; }
        .btn-primary:hover { background-color: #219150; }

        .btn-secondary { background-color: #2980b9; }
        .btn-secondary:hover { background-color: #2573a6; }

        .btn-danger { background-color: #c0392b; }
        .btn-danger:hover { background-color: #a33224; }

        .mensaje {
            padding: 12px 20px;
            background-color: #dff0d8;
            border-left: 6px solid #27ae60;
            border-radius: 6px;
            margin: 15px 0;
            color: #2c662d;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
        }

        th {
            background-color: #34495e;
            color: #fff;
            font-weight: 500;
        }

        tr:nth-child(even) { background-color: #f8f9fa; }
        tr:hover { background-color: #ecf0f1; }

        td.acciones a {
            margin-right: 6px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .container { padding: 20px; }
            th, td { padding: 10px; font-size: 0.9em; }
            .btn { padding: 6px 12px; font-size: 0.85em; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de Usuarios</h1>
        <a href="crear.php" class="btn btn-primary">Nuevo Usuario</a>
        
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="mensaje"><?= htmlspecialchars($_GET['mensaje']) ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Celular</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                    <td><?= htmlspecialchars($usuario['correo']) ?></td>
                    <td><?= htmlspecialchars($usuario['celular'] ?? '-') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($usuario['creado_en'])) ?></td>
                    <td class="acciones">
                        <a href="editar.php?id=<?= $usuario['id'] ?>" class="btn btn-secondary">Editar</a>
                        <a href="eliminar.php?id=<?= $usuario['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($usuarios)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No hay usuarios registrados</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>