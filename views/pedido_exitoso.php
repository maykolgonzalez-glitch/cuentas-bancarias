<?php
/**
 * Views/pedido_exitoso.php
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¡Compra Exitosa!</title>
    <style>
        .container { max-width: 500px; margin: 50px auto; padding: 30px; border-radius: 10px; text-align: center; font-family: sans-serif; border: 2px solid #28a745; }
        .icon { font-size: 50px; color: #28a745; }
        h1 { color: #28a745; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="icon">✓</div>
    <h1>¡Pedido Realizado!</h1>
    <p>Tu pago ha sido procesado exitosamente y el pedido está en camino.</p>
    <p>Gracias por tu compra.</p>
    <a href="index.php" class="btn">Volver a la tienda</a>
</div>

</body>
</html>