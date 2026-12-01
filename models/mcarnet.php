<?php
require_once("conexion.php");

/**
 * Modelo de carnes, lectura de codigo de barras y asistencia.
 */
class mcarnet extends Conexion
{
    public function obtenerCarnetPorTrabajador($idTrabajador)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT * FROM carnet WHERE id_trabajador = :id LIMIT 1"
        );
        $st->execute([':id' => (int)$idTrabajador]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Emite o actualiza el carne del trabajador.
     * La foto oficial se toma de la ultima solicitud aprobada.
     */
    public function emitirCarnet($idTrabajador, $datos)
    {
        $con = $this->get_conexion();

        $existente = $this->obtenerCarnetPorTrabajador($idTrabajador);

        // Ultima foto aprobada del trabajador.
        $stFoto = $con->prepare(
            "SELECT ruta_foto FROM foto_solicitud
             WHERE id_trabajador = :id AND estado = 'aprobada'
             ORDER BY id_solicitud DESC LIMIT 1"
        );
        $stFoto->execute([':id' => (int)$idTrabajador]);
        $foto = $stFoto->fetch(PDO::FETCH_ASSOC)['ruta_foto'] ?? null;

        if ($existente) {
            $sql = "
                UPDATE carnet SET
                    foto_oficial = COALESCE(:foto, foto_oficial),
                    fecha_expedicion = :fecha_expedicion,
                    fecha_vigencia = :fecha_vigencia,
                    autoridad_nombre = :autoridad_nombre,
                    autoridad_documento = :autoridad_documento,
                    estado = 'activo'
                WHERE id_carnet = :id
            ";

            $st = $con->prepare($sql);

            return $st->execute([
                ':foto'                => $foto,
                ':fecha_expedicion'    => $datos['fecha_expedicion'],
                ':fecha_vigencia'      => $datos['fecha_vigencia'] ?: null,
                ':autoridad_nombre'    => $datos['autoridad_nombre'] ?: null,
                ':autoridad_documento' => $datos['autoridad_documento'] ?: null,
                ':id'                  => (int)$existente['id_carnet']
            ]);
        }

        $anio = date('Y');
        $consecutivo = str_pad((string)(int)$idTrabajador, 4, '0', STR_PAD_LEFT);
        $numeroInterno = 'CAR-' . $anio . '-' . $consecutivo;
        $codigo = 'SIMU-CAR-' . $consecutivo;

        $sql = "
            INSERT INTO carnet
            (
                id_trabajador, numero_interno, codigo_barras, foto_oficial,
                fecha_expedicion, fecha_vigencia, estado,
                autoridad_nombre, autoridad_documento
            )
            VALUES
            (
                :id_trabajador, :numero_interno, :codigo_barras, :foto,
                :fecha_expedicion, :fecha_vigencia, 'activo',
                :autoridad_nombre, :autoridad_documento
            )
        ";

        $st = $con->prepare($sql);

        return $st->execute([
            ':id_trabajador'       => (int)$idTrabajador,
            ':numero_interno'      => $numeroInterno,
            ':codigo_barras'       => $codigo,
            ':foto'                => $foto,
            ':fecha_expedicion'    => $datos['fecha_expedicion'],
            ':fecha_vigencia'      => $datos['fecha_vigencia'] ?: null,
            ':autoridad_nombre'    => $datos['autoridad_nombre'] ?: null,
            ':autoridad_documento' => $datos['autoridad_documento'] ?: null
        ]);
    }

    public function actualizarFotoOficial($idTrabajador, $ruta)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "UPDATE carnet SET foto_oficial = :ruta WHERE id_trabajador = :id"
        );

        return $st->execute([
            ':ruta' => $ruta,
            ':id'   => (int)$idTrabajador
        ]);
    }

    /* =========================================================
       LECTURA DEL CODIGO / ESCANEO
       ========================================================= */

    /**
     * Busca por el identificador unico del carne (codigo de barras)
     * o por el numero interno escrito manualmente.
     */
    public function buscarPorCodigo($codigo)
    {
        $codigo = trim($codigo);

        if ($codigo === '') {
            return null;
        }

        $con = $this->get_conexion();

        $sql = "
            SELECT
                ca.*,
                t.id_trabajador,
                t.nombre_completo,
                t.documento,
                t.tipo_documento,
                t.telefono,
                t.correo,
                t.grupo_sanguineo,
                t.factor_rh,
                t.estado AS trabajador_estado,
                e.nombre AS empresa,
                e.telefono AS empresa_telefono,
                e.correo AS empresa_correo,
                c.nombre AS cargo
            FROM carnet ca
            INNER JOIN trabajador t ON t.id_trabajador = ca.id_trabajador
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            WHERE (ca.codigo_barras = :codigo OR ca.numero_interno = :codigo)
            LIMIT 1
        ";

        $st = $con->prepare($sql);
        $st->execute([':codigo' => $codigo]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function registrarAsistencia($idCarnet, $idTrabajador, $tipo, $idRegistrador, $observacion = '')
    {
        $con = $this->get_conexion();

        $sql = "
            INSERT INTO asistencia
                (id_trabajador, id_carnet, tipo, fecha_hora, id_registrador, observacion)
            VALUES
                (:id_trabajador, :id_carnet, :tipo, NOW(), :id_registrador, :observacion)
        ";

        $st = $con->prepare($sql);

        $ok = $st->execute([
            ':id_trabajador' => (int)$idTrabajador,
            ':id_carnet'     => (int)$idCarnet,
            ':tipo'          => $tipo,
            ':id_registrador'=> (int)$idRegistrador ?: null,
            ':observacion'   => $observacion ?: null
        ]);

        return $ok ? (int)$con->lastInsertId() : 0;
    }

    public function ultimaAsistencia($idTrabajador)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT * FROM asistencia
             WHERE id_trabajador = :id
             ORDER BY id_asistencia DESC
             LIMIT 1"
        );
        $st->execute([':id' => (int)$idTrabajador]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerAsistencia($id)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT * FROM asistencia WHERE id_asistencia = :id LIMIT 1"
        );
        $st->execute([':id' => (int)$id]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function asistenciasRecientes($limite = 10)
    {
        $con = $this->get_conexion();

        $limite = max(1, (int)$limite);

        $sql = "
            SELECT
                a.*,
                t.nombre_completo,
                c.nombre AS cargo,
                e.nombre AS empresa
            FROM asistencia a
            INNER JOIN trabajador t ON t.id_trabajador = a.id_trabajador
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            ORDER BY a.id_asistencia DESC
            LIMIT $limite
        ";

        $st = $con->prepare($sql);
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
