<?php
require_once("conexion.php");

/**
 * Modelo del modulo Personal y carnes.
 * Administra trabajadores, cargos, empresas, solicitudes de foto
 * y la emision de carnes.
 */
class mpersonal extends Conexion
{
    /* =========================================================
       CATALOGOS
       ========================================================= */

    public function listarCargos()
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT id_cargo, nombre, requiere_sangre
             FROM cargo
             WHERE estado = 1
             ORDER BY nombre"
        );
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarEmpresas()
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT id_empresa, nombre
             FROM empresa
             ORDER BY nombre"
        );
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Conductores que aun no tienen ficha de trabajador asociada.
     */
    public function listarConductoresDisponibles($idTrabajadorActual = 0)
    {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                c.id_conductor,
                c.nombre,
                c.documento,
                c.telefono,
                c.correo,
                c.id_usuario,
                c.id_empresa,
                e.nombre AS empresa
            FROM conductor c
            LEFT JOIN empresa e ON e.id_empresa = c.id_empresa
            WHERE c.id_usuario IS NOT NULL
              AND NOT EXISTS (
                  SELECT 1 FROM trabajador t
                  WHERE (t.id_usuario = c.id_usuario OR t.documento = c.documento)
                    AND t.id_trabajador <> :id_actual
              )
            ORDER BY c.nombre
        ";

        $st = $con->prepare($sql);
        $st->execute([':id_actual' => (int)$idTrabajadorActual]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================================================
       TRABAJADORES
       ========================================================= */

    public function listarTrabajadores($buscar = '', $idEmpresa = 0, $estado = '')
    {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                t.*,
                e.nombre AS empresa,
                e.telefono AS empresa_telefono,
                e.correo AS empresa_correo,
                c.nombre AS cargo,
                c.requiere_sangre,
                ca.id_carnet,
                ca.numero_interno,
                ca.codigo_barras,
                ca.foto_oficial,
                ca.estado AS carnet_estado,
                ca.fecha_expedicion,
                ca.fecha_vigencia,
                ca.autoridad_nombre,
                ca.autoridad_documento,
                (
                    SELECT fs.estado
                    FROM foto_solicitud fs
                    WHERE fs.id_trabajador = t.id_trabajador
                    ORDER BY fs.id_solicitud DESC
                    LIMIT 1
                ) AS ultima_solicitud,
                (
                    SELECT COUNT(*)
                    FROM foto_solicitud fs
                    WHERE fs.id_trabajador = t.id_trabajador
                      AND fs.estado = 'pendiente'
                ) AS pendientes
            FROM trabajador t
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            LEFT JOIN carnet ca ON ca.id_trabajador = t.id_trabajador
            WHERE 1 = 1
        ";

        $params = [];

        if ($buscar !== '') {
            $sql .= "
                AND (
                    t.nombre_completo LIKE :buscar
                    OR t.documento LIKE :buscar
                    OR ca.numero_interno LIKE :buscar
                    OR ca.codigo_barras LIKE :buscar
                )
            ";
            $params[':buscar'] = '%' . $buscar . '%';
        }

        if ($idEmpresa > 0) {
            $sql .= " AND t.id_empresa = :id_empresa";
            $params[':id_empresa'] = $idEmpresa;
        }

        if ($estado === 'activo' || $estado === 'inactivo') {
            $sql .= " AND t.estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY t.nombre_completo";

        $st = $con->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTrabajador($id)
    {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                t.*,
                e.nombre AS empresa,
                e.telefono AS empresa_telefono,
                e.correo AS empresa_correo,
                c.nombre AS cargo,
                c.requiere_sangre,
                ca.id_carnet,
                ca.numero_interno,
                ca.codigo_barras,
                ca.foto_oficial,
                ca.estado AS carnet_estado,
                ca.fecha_expedicion,
                ca.fecha_vigencia,
                ca.autoridad_nombre,
                ca.autoridad_documento
            FROM trabajador t
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            LEFT JOIN carnet ca ON ca.id_trabajador = t.id_trabajador
            WHERE t.id_trabajador = :id
            LIMIT 1
        ";

        $st = $con->prepare($sql);
        $st->execute([':id' => (int)$id]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTrabajadorPorUsuario($idUsuario)
    {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                t.*,
                e.nombre AS empresa,
                e.telefono AS empresa_telefono,
                e.correo AS empresa_correo,
                c.nombre AS cargo,
                c.requiere_sangre,
                ca.id_carnet,
                ca.numero_interno,
                ca.codigo_barras,
                ca.foto_oficial,
                ca.estado AS carnet_estado,
                ca.fecha_expedicion,
                ca.fecha_vigencia,
                ca.autoridad_nombre,
                ca.autoridad_documento
            FROM trabajador t
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            LEFT JOIN carnet ca ON ca.id_trabajador = t.id_trabajador
            WHERE t.id_usuario = :id_usuario
            LIMIT 1
        ";

        $st = $con->prepare($sql);
        $st->execute([':id_usuario' => (int)$idUsuario]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function documentoExiste($documento, $idTrabajador = 0)
    {
        $con = $this->get_conexion();

        $sql = "SELECT id_trabajador FROM trabajador WHERE documento = :documento";
        $params = [':documento' => $documento];

        if ($idTrabajador > 0) {
            $sql .= " AND id_trabajador <> :id";
            $params[':id'] = (int)$idTrabajador;
        }

        $st = $con->prepare($sql);
        $st->execute($params);

        return (bool)$st->fetch(PDO::FETCH_ASSOC);
    }

    public function usuarioVinculado($idUsuario, $idTrabajador = 0)
    {
        if (!$idUsuario) {
            return false;
        }

        $con = $this->get_conexion();

        $sql = "SELECT id_trabajador FROM trabajador WHERE id_usuario = :id_usuario";
        $params = [':id_usuario' => (int)$idUsuario];

        if ($idTrabajador > 0) {
            $sql .= " AND id_trabajador <> :id";
            $params[':id'] = (int)$idTrabajador;
        }

        $st = $con->prepare($sql);
        $st->execute($params);

        return (bool)$st->fetch(PDO::FETCH_ASSOC);
    }

    public function crearTrabajador($datos)
    {
        $con = $this->get_conexion();

        $sql = "
            INSERT INTO trabajador
            (
                id_usuario, id_empresa, id_cargo, nombre_completo,
                tipo_documento, documento, telefono, correo,
                grupo_sanguineo, factor_rh, direccion, estado
            )
            VALUES
            (
                :id_usuario, :id_empresa, :id_cargo, :nombre_completo,
                :tipo_documento, :documento, :telefono, :correo,
                :grupo_sanguineo, :factor_rh, :direccion, :estado
            )
        ";

        $st = $con->prepare($sql);

        $ok = $st->execute([
            ':id_usuario'      => $datos['id_usuario'] ?: null,
            ':id_empresa'      => (int)$datos['id_empresa'],
            ':id_cargo'        => (int)$datos['id_cargo'],
            ':nombre_completo' => $datos['nombre_completo'],
            ':tipo_documento'  => $datos['tipo_documento'],
            ':documento'       => $datos['documento'],
            ':telefono'        => $datos['telefono'] ?: null,
            ':correo'          => $datos['correo'] ?: null,
            ':grupo_sanguineo' => $datos['grupo_sanguineo'] ?: null,
            ':factor_rh'       => $datos['factor_rh'] ?: null,
            ':direccion'       => $datos['direccion'] ?: null,
            ':estado'          => $datos['estado']
        ]);

        return $ok ? (int)$con->lastInsertId() : 0;
    }

    public function actualizarTrabajador($id, $datos)
    {
        $con = $this->get_conexion();

        $sql = "
            UPDATE trabajador SET
                id_usuario = :id_usuario,
                id_empresa = :id_empresa,
                id_cargo = :id_cargo,
                nombre_completo = :nombre_completo,
                tipo_documento = :tipo_documento,
                documento = :documento,
                telefono = :telefono,
                correo = :correo,
                grupo_sanguineo = :grupo_sanguineo,
                factor_rh = :factor_rh,
                direccion = :direccion,
                estado = :estado
            WHERE id_trabajador = :id
        ";

        $st = $con->prepare($sql);

        return $st->execute([
            ':id_usuario'      => $datos['id_usuario'] ?: null,
            ':id_empresa'      => (int)$datos['id_empresa'],
            ':id_cargo'        => (int)$datos['id_cargo'],
            ':nombre_completo' => $datos['nombre_completo'],
            ':tipo_documento'  => $datos['tipo_documento'],
            ':documento'       => $datos['documento'],
            ':telefono'        => $datos['telefono'] ?: null,
            ':correo'          => $datos['correo'] ?: null,
            ':grupo_sanguineo' => $datos['grupo_sanguineo'] ?: null,
            ':factor_rh'       => $datos['factor_rh'] ?: null,
            ':direccion'       => $datos['direccion'] ?: null,
            ':estado'          => $datos['estado'],
            ':id'              => (int)$id
        ]);
    }

    public function eliminarTrabajador($id)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "DELETE FROM trabajador WHERE id_trabajador = :id"
        );

        return $st->execute([':id' => (int)$id]);
    }

    /* =========================================================
       SOLICITUDES DE FOTO
       ========================================================= */

    public function crearSolicitudFoto($idTrabajador, $ruta)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "INSERT INTO foto_solicitud (id_trabajador, ruta_foto, estado)
             VALUES (:id_trabajador, :ruta, 'pendiente')"
        );

        return $st->execute([
            ':id_trabajador' => (int)$idTrabajador,
            ':ruta'          => $ruta
        ]);
    }

    /**
     * Crea una solicitud ya aprobada. Se usa cuando el administrador
     * reemplaza directamente la foto oficial.
     */
    public function crearSolicitudAprobada($idTrabajador, $ruta, $idRevisor)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "INSERT INTO foto_solicitud
                (id_trabajador, ruta_foto, estado, fecha_revision, id_revisor)
             VALUES
                (:id_trabajador, :ruta, 'aprobada', NOW(), :id_revisor)"
        );

        return $st->execute([
            ':id_trabajador' => (int)$idTrabajador,
            ':ruta'          => $ruta,
            ':id_revisor'    => (int)$idRevisor ?: null
        ]);
    }

    public function listarSolicitudes($estado = '')
    {
        $con = $this->get_conexion();

        $sql = "
            SELECT
                fs.*,
                t.nombre_completo,
                t.documento,
                t.correo,
                t.id_usuario,
                e.nombre AS empresa,
                c.nombre AS cargo,
                ca.id_carnet,
                ca.foto_oficial
            FROM foto_solicitud fs
            INNER JOIN trabajador t ON t.id_trabajador = fs.id_trabajador
            INNER JOIN empresa e ON e.id_empresa = t.id_empresa
            INNER JOIN cargo c ON c.id_cargo = t.id_cargo
            LEFT JOIN carnet ca ON ca.id_trabajador = t.id_trabajador
            WHERE 1 = 1
        ";

        $params = [];

        if (in_array($estado, ['pendiente', 'aprobada', 'rechazada'], true)) {
            $sql .= " AND fs.estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY FIELD(fs.estado, 'pendiente', 'rechazada', 'aprobada'), fs.fecha_solicitud DESC";

        $st = $con->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerSolicitud($id)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT fs.*, t.nombre_completo, ca.id_carnet
             FROM foto_solicitud fs
             INNER JOIN trabajador t ON t.id_trabajador = fs.id_trabajador
             LEFT JOIN carnet ca ON ca.id_trabajador = fs.id_trabajador
             WHERE fs.id_solicitud = :id
             LIMIT 1"
        );

        $st->execute([':id' => (int)$id]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function aprobarSolicitud($id, $idRevisor)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "UPDATE foto_solicitud
             SET estado = 'aprobada', fecha_revision = NOW(),
                 id_revisor = :id_revisor, motivo_rechazo = NULL
             WHERE id_solicitud = :id"
        );

        return $st->execute([
            ':id_revisor' => (int)$idRevisor ?: null,
            ':id'         => (int)$id
        ]);
    }

    public function rechazarSolicitud($id, $motivo, $idRevisor)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "UPDATE foto_solicitud
             SET estado = 'rechazada', fecha_revision = NOW(),
                 id_revisor = :id_revisor, motivo_rechazo = :motivo
             WHERE id_solicitud = :id"
        );

        return $st->execute([
            ':id_revisor' => (int)$idRevisor ?: null,
            ':motivo'     => $motivo,
            ':id'         => (int)$id
        ]);
    }

    public function ultimaSolicitudPorTrabajador($idTrabajador)
    {
        $con = $this->get_conexion();

        $st = $con->prepare(
            "SELECT * FROM foto_solicitud
             WHERE id_trabajador = :id
             ORDER BY id_solicitud DESC
             LIMIT 1"
        );

        $st->execute([':id' => (int)$idTrabajador]);

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    /* =========================================================
       RESUMEN
       ========================================================= */

    public function resumen()
    {
        $con = $this->get_conexion();

        $total = (int)$con->query(
            "SELECT COUNT(*) AS t FROM trabajador"
        )->fetch(PDO::FETCH_ASSOC)['t'];

        $activos = (int)$con->query(
            "SELECT COUNT(*) AS t FROM trabajador WHERE estado = 'activo'"
        )->fetch(PDO::FETCH_ASSOC)['t'];

        $carnets = (int)$con->query(
            "SELECT COUNT(*) AS t FROM carnet WHERE estado = 'activo'"
        )->fetch(PDO::FETCH_ASSOC)['t'];

        $pendientes = (int)$con->query(
            "SELECT COUNT(*) AS t FROM foto_solicitud WHERE estado = 'pendiente'"
        )->fetch(PDO::FETCH_ASSOC)['t'];

        return [
            'trabajadores' => $total,
            'activos'      => $activos,
            'carnets'      => $carnets,
            'pendientes'   => $pendientes
        ];
    }
}
?>
