<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/diseño.css">
    <title>Banco - Clientes</title>
</head>
<body>
    <div class="container">
        <h1>Panel Administrativo de Clientes</h1>

        <?php if (isset($_GET['mensaje'])): ?>
            <div class="mensaje <?php echo (strpos($_GET['mensaje'], 'exito') !== false) ? 'exito' : 'error'; ?>">
                <?php echo (strpos($_GET['mensaje'], 'exito') !== false) ? "Operación realizada con éxito." : "Error: Acción no permitida."; ?>
            </div>
        <?php endif; ?>

        <a href="index.php?controller=banco&action=registro" class="btn btn-success">+ Registrar Nuevo Cliente</a>

        <table>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Saldo Actual</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><strong>$<?php echo number_format((float)$c['saldo'], 2); ?></strong></td>
                <td>
                    <a href="index.php?controller=banco&action=detalle&id=<?php echo $c['id_usuario']; ?>" class="btn btn-primary">Más información</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>