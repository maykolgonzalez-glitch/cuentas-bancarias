<?php
/**
 * Clase para gestionar la lógica de cuentas y usuarios
 * Ruta: /models/CuentaModel.php
 */

class CuentaModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obtiene el saldo de un usuario específico
     */
    public function getSaldo($id_usuario) {
        $stmt = $this->pdo->prepare("SELECT saldo FROM Cuentas_Bancarias WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $resultado ? $resultado['saldo'] : 0.00;
    }

    /**
     * Registra un usuario y crea su cuenta bancaria automáticamente
     * Utiliza una transacción para asegurar la integridad de los datos
     */
    public function registrarUsuarioConCuenta($nombre, $saldoInicial = 0) {
        try {
            // Iniciamos una transacción para asegurar que ambos pasos se completen
            $this->pdo->beginTransaction();

            // 1. Insertar el nuevo usuario
            $stmtUsuario = $this->pdo->prepare("INSERT INTO Usuarios (nombre) VALUES (?)");
            $stmtUsuario->execute([$nombre]);
            
            // Obtenemos el ID que se acaba de generar para este usuario
            $idUsuario = $this->pdo->lastInsertId();

            // 2. Insertar su cuenta bancaria asociada
            $stmtCuenta = $this->pdo->prepare("INSERT INTO Cuentas_Bancarias (id_usuario, saldo) VALUES (?, ?)");
            $stmtCuenta->execute([$idUsuario, $saldoInicial]);

            // Guardamos los cambios en la base de datos
            $this->pdo->commit();
            return $idUsuario;
            
        } catch (Exception $e) {
            // Si algo falla, revertimos cualquier cambio realizado
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza el saldo de un usuario
     */
    public function actualizarSaldo($id_usuario, $monto) {
        $stmt = $this->pdo->prepare("UPDATE Cuentas_Bancarias SET saldo = saldo + ? WHERE id_usuario = ?");
        $stmt->execute([$monto, $id_usuario]);
    }
}
?>