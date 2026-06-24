<?php
/**
 * Punto de entrada principal (Front Controller)
 * Gestiona el flujo bancario completo.
 */

require_once 'config/conexion.php';
require_once 'models/BancoModel.php';

$bancoModel = new BancoModel($pdo);

// Obtenemos los parámetros de la URL
$controller = $_GET['controller'] ?? 'banco';
$action = $_GET['action'] ?? 'listar';

switch ($controller) {

    case 'banco':
        // Acción: Registro de nuevo cliente
        if ($action === 'registro') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    $bancoModel->registrarClienteCompleto(
                        $_POST['nombre'], $_POST['apellido'], $_POST['email'], 
                        $_POST['password'], $_POST['telefono']
                    );
                    header("Location: index.php?controller=banco&action=listar&mensaje=registro_exitoso");
                } catch (Exception $e) {
                    echo "Error al registrar: " . $e->getMessage();
                }
            } else {
                include 'views/formulario_registro.php';
            }
        } 
        // Acción: Listar clientes (Panel Administrativo)
        elseif ($action === 'listar') {
            $clientes = $bancoModel->listarClientesConSaldo();
            include 'views/lista_clientes.php';
        }
        // Acción: Ver detalle de cliente individual
        elseif ($action === 'detalle') {
            $id_usuario = $_GET['id'];
            $cliente = $bancoModel->obtenerClientePorId($id_usuario);
            include 'views/detalle_usuario.php';
        }
        // Acción: Retirar saldo
        elseif ($action === 'retirar') {
            $id_usuario = $_POST['id_usuario'];
            $monto = $_POST['monto'];
            
            if ($bancoModel->retirarSaldo($id_usuario, $monto)) {
                header("Location: index.php?controller=banco&action=detalle&id=$id_usuario&mensaje=exito");
            } else {
                header("Location: index.php?controller=banco&action=detalle&id=$id_usuario&mensaje=error_saldo");
            }
            exit;
        }
        break;

    case 'cuenta':
        // Acción: Recargar (Sumar) saldo
        if ($action === 'recargar') {
            $id_usuario = $_POST['id_usuario'];
            $monto = $_POST['monto'];
            $bancoModel->actualizarSaldo($id_usuario, $monto);
            header("Location: index.php?controller=banco&action=detalle&id=$id_usuario&mensaje=exito");
            exit;
        }
        break;

    default:
        header("Location: index.php?controller=banco&action=listar");
        break;
}
?>