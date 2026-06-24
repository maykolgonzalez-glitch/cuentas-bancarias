<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Cliente</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background: #f4f7f6; }
        form { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 350px; display: flex; flex-direction: column; gap: 10px; }
    </style>
</head>
<body>
    <form action="index.php?controller=banco&action=registro" method="POST">
        <h2>Nuevo Cliente</h2>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <button type="submit">Registrar Cliente</button>
    </form>
</body>
</html>