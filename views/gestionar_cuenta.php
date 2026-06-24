<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Cuenta Bancaria</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f4f7f6; }
        .container { background: white; padding: 2rem; border-radius: 8px; border: 1px solid #ccc; width: 400px; text-align: center; }
        .saldo-box { background: #f0f7ff; padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 5px; }
        .saldo-valor { font-size: 2.5rem; font-weight: bold; color: #333; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
    </style>
</head>
<body>

<div class="container">
    <h1>Mi Cuenta Bancaria</h1>
    
    <div class="saldo-box">
        <p>Saldo Disponible:</p>
        <div class="saldo-valor">$<?php echo number_format((float)($saldo_actual ?? 0), 2); ?></div>
    </div>

    <form action="index.php?controller=cuenta&action=recargar" method="POST">
        <label for="monto">Ingresar saldo:</label>
        <input type="number" name="monto" id="monto" step="0.01" placeholder="Ej: 50.00" required>
        <button type="submit">Agregar Fondos</button>
    </form>
</div>

</body>
</html>