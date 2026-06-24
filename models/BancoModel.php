<?php
/**
 * Clase para gestionar la lógica del Banco
 * Maneja usuarios, sus cuentas bancarias y operaciones detalladas
 */

class BancoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Registra un cliente nuevo y le abre una cuenta bancaria con saldo 0
     */
    public function registrarClienteCompleto($nombre, $apellido, $email, $password, $telefono) {
        try {
            $this->pdo->beginTransaction();

            $sqlUser = "INSERT INTO Usuarios (nombre, apellido, email, contrasenia, telefono) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sqlUser);
            $stmt->execute([
                $nombre, 
                $apellido, 
                $email, 
                password_hash($password, PASSWORD_DEFAULT),
                $telefono
            ]);
            
            $id_usuario = $this->pdo->lastInsertId();

            $sqlCuenta = "INSERT INTO Cuentas_Bancarias (id_usuario, saldo) VALUES (?, 0.00)";
            $this->pdo->prepare($sqlCuenta)->execute([$id_usuario]);

            $this->pdo->commit();
            return $id_usuario;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene todos los clientes para el listado administrativo
     */
    public function listarClientesConSaldo() {
        $sql = "SELECT u.id_usuario, u.nombre, u.apellido, u.email, c.saldo 
                FROM Usuarios u 
                LEFT JOIN Cuentas_Bancarias c ON u.id_usuario = c.id_usuario";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los datos detallados de un cliente específico
     */
    public function obtenerClientePorId($id_usuario) {
        $sql = "SELECT u.*, c.saldo, c.id_cuenta 
                FROM Usuarios u 
                JOIN Cuentas_Bancarias c ON u.id_usuario = c.id_usuario 
                WHERE u.id_usuario = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Realiza un depósito (suma saldo)
     */
    public function actualizarSaldo($id_usuario, $monto) {
        $sql = "UPDATE Cuentas_Bancarias SET saldo = saldo + ? WHERE id_usuario = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$monto, $id_usuario]);
    }

    /**
     * Realiza un retiro (resta saldo) verificando fondos suficientes
     */
    public function retirarSaldo($id_usuario, $monto) {
        $sqlSaldo = "SELECT saldo FROM Cuentas_Bancarias WHERE id_usuario = ?";
        $stmt = $this->pdo->prepare($sqlSaldo);
        $stmt->execute([$id_usuario]);
        $cuenta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cuenta && $cuenta['saldo'] >= $monto) {
            $sqlRetiro = "UPDATE Cuentas_Bancarias SET saldo = saldo - ? WHERE id_usuario = ?";
            $this->pdo->prepare($sqlRetiro)->execute([$monto, $id_usuario]);
            return true;
        }
        return false;
    }
}