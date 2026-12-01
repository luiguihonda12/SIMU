<?php
require_once("conexion.php");

class mcameb extends Conexion {

    public function obtener($id) {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                b.id_buseta,
                b.placa,
                b.estado,
                r.nombre AS ruta
            FROM buseta b
            LEFT JOIN ruta r
                ON r.id_ruta = b.id_ruta
            WHERE b.id_buseta = :id
        ";

        $st = $con->prepare($sql);
        $st->execute([':id' => $id]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function cambiar($id, $estado) {
        $con = $this->get_conexion();

        $sql = "
            UPDATE buseta
            SET estado = :estado
            WHERE id_buseta = :id
        ";

        $st = $con->prepare($sql);

        return $st->execute([
            ':estado' => $estado,
            ':id'     => $id
        ]);
    }
}
?>
