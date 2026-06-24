<?php
/**
 * Controller/PedidoController.php
 * Orquesta la lógica entre el usuario, el saldo bancario y el pedido.
 */

class PedidoController {
    private $db;
    private $cuentaModel;

    public function __construct($pdo, $cuentaModel) {
        $this->db = $pdo;
        $this->cuentaModel = $cuentaModel;
    }

    /**
     * Procesa la finalización de compra
     * @param int $id_usuario
     * @param float $total_pedido
     */
    public function finalizarCompra($id_usuario, $total_pedido) {
        // 1. Intentar procesar el pago (descontar saldo)
        $resultadoPago = $this->cuentaModel->procesarPago($id_usuario, $total_pedido);

        if (!$resultadoPago['success']) {
            // Si falla el pago, enviamos el error a la vista
            $mensaje = $resultadoPago['mensaje'];
            include 'views/error_pedido.php';
            return;
        }

        // 2. Si el pago fue exitoso, registrar el Pedido en la base de datos
        try {
            $this->db->beginTransaction();

            // Insertar en la tabla Pedidos
            $stmt = $this->db->prepare("INSERT INTO Pedidos (id_usuario, total, estado_pedido) VALUES (?, ?, 'pendiente')");
            $stmt->execute([$id_usuario, $total_pedido]);
            $id_pedido = $this->db->lastInsertId();

            // Aquí deberías iterar tu carrito y mover los productos a Detalle_Pedido
            // ... lógica para insertar en Detalle_Pedido ...

            $this->db->commit();
            
            // 3. Mostrar vista de éxito
            include 'views/pedido_exitoso.php';

        } catch (Exception $e) {
            $this->db->rollBack();
            // Si falla el registro, revertimos el saldo (devolver el dinero)
            $this->cuentaModel->actualizarSaldo($id_usuario, $total_pedido);
            
            $mensaje = "Error al procesar el pedido: " . $e->getMessage();
            include 'views/error_pedido.php';
        }
    }
}