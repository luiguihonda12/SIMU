<?php
require_once("conexion.php");

class mlistb extends Conexion {

    public function listar($filtro = '') {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                b.id_buseta,
                b.placa,
                b.capacidad,
                b.estado,
                r.nombre AS ruta,
                e.nombre AS empresa

            FROM buseta b

            INNER JOIN ruta r
                ON r.id_ruta = b.id_ruta

            INNER JOIN empresa e
                ON e.id_empresa = b.id_empresa
        ";

        $params = [];

        if ($filtro !== '') {
            $sql .= "
                WHERE
                    b.placa LIKE :buscar
                    OR b.estado LIKE :buscar
                    OR r.nombre LIKE :buscar
                    OR e.nombre LIKE :buscar
            ";
            $params = [':buscar' => "%{$filtro}%"];
        }

        $sql .= "
            ORDER BY b.id_buseta DESC
        ";

        $st = $con->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Totales de la flota para el dashboard superior de la vista.
     */
    public function resumen() {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(CASE WHEN estado = 'activa' THEN 1 ELSE 0 END), 0) AS activas,
                COALESCE(SUM(CASE WHEN estado = 'inactiva' THEN 1 ELSE 0 END), 0) AS inactivas,
                COALESCE(SUM(CASE WHEN estado = 'mantenimiento' THEN 1 ELSE 0 END), 0) AS mantenimiento
            FROM buseta
        ";

        $row = $con->query($sql)->fetch(PDO::FETCH_ASSOC);

        return [
            'total'         => (int)($row['total'] ?? 0),
            'activas'       => (int)($row['activas'] ?? 0),
            'inactivas'     => (int)($row['inactivas'] ?? 0),
            'mantenimiento' => (int)($row['mantenimiento'] ?? 0)
        ];
    }
}
?>
