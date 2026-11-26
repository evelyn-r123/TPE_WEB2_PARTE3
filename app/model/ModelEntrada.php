<?php

require_once './app/model/Model.php';

class ModelEntrada extends Model {

    public function getEntradas($sort = null, $order = 'ASC') {

        $sql = 'SELECT entrada.*, cliente.nombre AS nombre_cliente
                FROM entrada
                JOIN cliente
                ON entrada.CLIENTE_id_cliente = cliente.id_cliente';

        $camposPermitidos = [
            'id_entrada',
            'valor_final',
            'tipo_entrada',
            'descuento_aplicado',
            'CLIENTE_id_cliente'
        ];

        if (in_array($sort, $camposPermitidos, true)) {

            $order = strtoupper($order);

            if ($order !== 'ASC' && $order !== 'DESC') {
                $order = 'ASC';
            }

            $sql .= " ORDER BY entrada.$sort $order";
        }

        $query = $this->db->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getEntrada($id) {
        $query = $this->db->prepare(
            'SELECT entrada.*, cliente.nombre AS nombre_cliente
            FROM entrada
            JOIN cliente
            ON entrada.CLIENTE_id_cliente = cliente.id_cliente
            WHERE entrada.id_entrada = ?'
        );

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function getEntradasByCliente($idCliente) {
        $query = $this->db->prepare(
            'SELECT entrada.*, cliente.nombre AS nombre_cliente
            FROM entrada
            JOIN cliente
            ON entrada.CLIENTE_id_cliente = cliente.id_cliente
            WHERE cliente.id_cliente = ?'
        );

        $query->execute([$idCliente]);

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function insertEntrada($valorFinal, $tipoEntrada, $descuentoAplicado, $idCliente) {
        $query = $this->db->prepare(
            'INSERT INTO entrada
            (valor_final, tipo_entrada, descuento_aplicado, CLIENTE_id_cliente)
            VALUES (?, ?, ?, ?)'
        );

        $query->execute([
            $valorFinal,
            $tipoEntrada,
            $descuentoAplicado,
            $idCliente
        ]);

        return $this->db->lastInsertId();
    }

    public function updateEntrada($id, $valorFinal, $tipoEntrada, $descuentoAplicado, $idCliente) {
        $query = $this->db->prepare(
            'UPDATE entrada
            SET valor_final = ?,
                tipo_entrada = ?,
                descuento_aplicado = ?,
                CLIENTE_id_cliente = ?
            WHERE id_entrada = ?'
        );

        $query->execute([
            $valorFinal,
            $tipoEntrada,
            $descuentoAplicado,
            $idCliente,
            $id
        ]);
         return $id;
    }

    public function deleteEntrada($id) {
        $query = $this->db->prepare(
            'DELETE FROM entrada
            WHERE id_entrada = ?'
        );

        $query->execute([$id]);
    }

    
}