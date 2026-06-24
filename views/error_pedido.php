<?php
/**
 * Views/error_pedido.php
 * Espera recibir la variable $mensaje desde el controlador
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error en el Pedido</title>
    <style>
        .container { max-width: 500px; margin: 50px auto; padding: 30px; border-radius: 10px; text-align: center; font-family: sans-serif; border: 2px solid #dc3545; }
        .icon { font-size: 50px; color: #dc3545; }
        h1 { color: #dc3545; }
        .msg { background: #f8d7da; padding: 10px; margin: 20px 0; border-radius: 5px; }
        .btn { display: inline-block; margin-top: 10px; padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="icon">⚠</div>
    <h1>Error al procesar</h1>
    <div class="msg">
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    </div>
    <p>Por favor, revisa tu saldo o intenta de nuevo más tarde.</p>
    <a href="index.php" class="btn">Volver al Carrito</a>
</div>

</body>
</html>