<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/diseño.css"> 
    <title>Perfil de <?php echo htmlspecialchars($cliente['nombre']); ?></title>
</head>
<body>
    <div class="container">
        <h1>Perfil de <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></h1>
        <p><strong>N° Cuenta:</strong> <?php echo $cliente['id_cuenta']; ?></p>
        <p><strong>Email:</strong> <?php echo $cliente['email']; ?></p>
        
        <div style="font-size: 1.5em; margin: 20px 0;">
            Saldo: <strong>$<?php echo number_format((float)$cliente['saldo'], 2); ?></strong>
        </div>

        <form action="index.php?controller=cuenta&action=recargar" method="POST">
            <input type="hidden" name="id_usuario" value="<?php echo $cliente['id_usuario']; ?>">
            <input type="number" name="monto" step="0.01" required placeholder="$$">
            <button type="submit" class="btn btn-success">Ingresar Dinero</button>
        </form>

        <form action="index.php?controller=banco&action=retirar" method="POST" style="margin-top: 10px;">
            <input type="hidden" name="id_usuario" value="<?php echo $cliente['id_usuario']; ?>">
            <input type="number" name="monto" step="0.01" required placeholder="$$">
            <button type="submit" class="btn btn-danger">Retirar Dinero</button>
        </form>
        
        <div style="margin-top: 30px;">
            <a href="index.php?controller=banco&action=listar" class="btn btn-secondary" style="background-color: #6c757d; padding: 10px 15px; text-decoration: none; color: white; border-radius: 4px;">
                ← Volver al listado
            </a>
        </div>
    </div>
</body>
</html>