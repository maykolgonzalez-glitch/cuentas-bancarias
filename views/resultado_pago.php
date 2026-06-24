<?php
/**
 * Views/resultado_pago.php
 * Vista de respuesta tras intentar realizar el pago.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Pedido</title>
    <style>
        .container { max-width: 600px; margin: 50px auto; padding: 20px; text-align: center; font-family: sans-serif; border: 1px solid #ddd; border-radius: 8px; }
        .success { color: #155724; background-color: #d4edda; padding: 15px; border-radius: 5px; }
        .error { color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <?php if (isset($resultado['success']) && $resultado['success']): ?>
        <div class="success">
            <h1>¡Pedido Realizado!</h1>
            <p><?php echo htmlspecialchars($resultado['mensaje']); ?></p>
        </div>
    <?php else: ?>
        <div class="error">
            <h1>Error en el Proceso</h1>
            <p><?php echo htmlspecialchars($resultado['mensaje'] ?? 'Ocurrió un problema desconocido.'); ?></p>
        </div>
    <?php endif; ?>

    <a href="index.php" class="btn">Volver a la tienda</a>
</div>

</body>
</html>