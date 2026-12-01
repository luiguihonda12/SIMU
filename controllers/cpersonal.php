<?php
require_once __DIR__ . '/cseguridad_api.php';
require_once __DIR__ . '/cpersonal_utils.php';

simuExigirAdmin();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/mpersonal.php';
require_once __DIR__ . '/../models/mcarnet.php';

$modelo = new mpersonal();
$modeloCarnet = new mcarnet();
$idAdmin = (int)($_SESSION['id_usuario'] ?? 0);

function responder($datos)
{
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function leerDatosTrabajador()
{
    return [
        'id_usuario'      => (int)($_POST['id_usuario'] ?? 0),
        'id_empresa'      => (int)($_POST['id_empresa'] ?? 0),
        'id_cargo'        => (int)($_POST['id_cargo'] ?? 0),
        'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
        'tipo_documento'  => trim($_POST['tipo_documento'] ?? 'CC'),
        'documento'       => trim($_POST['documento'] ?? ''),
        'telefono'        => trim($_POST['telefono'] ?? ''),
        'correo'          => trim($_POST['correo'] ?? ''),
        'grupo_sanguineo' => trim($_POST['grupo_sanguineo'] ?? ''),
        'factor_rh'       => trim($_POST['factor_rh'] ?? ''),
        'direccion'       => trim($_POST['direccion'] ?? ''),
        'estado'          => ($_POST['estado'] ?? 'activo') === 'inactivo' ? 'inactivo' : 'activo'
    ];
}

function validarTrabajador($datos)
{
    if ($datos['nombre_completo'] === '') {
        throw new Exception('Escribe el nombre completo del trabajador.');
    }

    if ($datos['documento'] === '') {
        throw new Exception('Escribe el número de documento.');
    }

    if ($datos['id_empresa'] <= 0) {
        throw new Exception('Selecciona una empresa.');
    }

    if ($datos['id_cargo'] <= 0) {
        throw new Exception('Selecciona un cargo.');
    }

    if ($datos['correo'] !== '' && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('El correo electrónico no es válido.');
    }
}

try {
    $accion = $_POST['accion'] ?? ($_GET['accion'] ?? '');

    /* ============================ CONSULTAS ============================ */

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if ($accion === 'trabajador') {
            $trabajador = $modelo->obtenerTrabajador((int)($_GET['id'] ?? 0));

            if (!$trabajador) {
                throw new Exception('Trabajador no encontrado.');
            }

            responder(['ok' => true, 'data' => $trabajador]);
        }

        if ($accion === 'solicitudes') {
            responder([
                'ok'   => true,
                'data' => $modelo->listarSolicitudes($_GET['estado'] ?? ''),
                'resumen' => $modelo->resumen()
            ]);
        }

        responder([
            'ok'          => true,
            'data'        => $modelo->listarTrabajadores(
                trim($_GET['buscar'] ?? ''),
                (int)($_GET['empresa'] ?? 0),
                trim($_GET['estado'] ?? '')
            ),
            'resumen'     => $modelo->resumen(),
            'cargos'      => $modelo->listarCargos(),
            'empresas'    => $modelo->listarEmpresas(),
            'conductores' => $modelo->listarConductoresDisponibles()
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }

    /* ============================ CREAR / EDITAR ============================ */

    if ($accion === 'crear' || $accion === 'editar') {
        $datos = leerDatosTrabajador();
        validarTrabajador($datos);

        $id = (int)($_POST['id_trabajador'] ?? 0);

        if ($modelo->documentoExiste($datos['documento'], $id)) {
            throw new Exception('Ya existe un trabajador con ese documento.');
        }

        if ($datos['id_usuario'] > 0 && $modelo->usuarioVinculado($datos['id_usuario'], $id)) {
            throw new Exception('Esa cuenta de usuario ya está vinculada a otro trabajador.');
        }

        if ($accion === 'crear') {
            $id = $modelo->crearTrabajador($datos);

            if (!$id) {
                throw new Exception('No fue posible registrar el trabajador.');
            }
        } else {
            if ($id <= 0) {
                throw new Exception('Trabajador inválido.');
            }

            if (!$modelo->actualizarTrabajador($id, $datos)) {
                throw new Exception('No fue posible actualizar el trabajador.');
            }
        }

        $foto = simuGuardarImagenCarnet($_FILES['foto'] ?? null, 'trabajador_' . $id);

        if ($foto) {
            $modelo->crearSolicitudAprobada($id, $foto, $idAdmin);
            // Si ya tiene carné, la nueva foto aprobada pasa a ser la oficial.
            $modeloCarnet->actualizarFotoOficial($id, $foto);
        }

        responder([
            'ok'  => true,
            'msg' => $accion === 'crear'
                ? 'Trabajador registrado correctamente.'
                : 'Trabajador actualizado correctamente.',
            'id'  => $id
        ]);
    }

    /* ============================ ELIMINAR ============================ */

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id_trabajador'] ?? 0);

        if ($id <= 0) {
            throw new Exception('Trabajador inválido.');
        }

        if (!$modelo->eliminarTrabajador($id)) {
            throw new Exception('No fue posible eliminar el trabajador.');
        }

        responder(['ok' => true, 'msg' => 'Trabajador eliminado correctamente.']);
    }

    /* ============================ SOLICITUDES DE FOTO ============================ */

    if ($accion === 'aprobar_foto') {
        $idSolicitud = (int)($_POST['id_solicitud'] ?? 0);
        $solicitud = $modelo->obtenerSolicitud($idSolicitud);

        if (!$solicitud) {
            throw new Exception('Solicitud de foto no encontrada.');
        }

        if (!$modelo->aprobarSolicitud($idSolicitud, $idAdmin)) {
            throw new Exception('No fue posible aprobar la foto.');
        }

        // Se refleja de inmediato como foto oficial del carné existente.
        if (!empty($solicitud['id_carnet'])) {
            $modeloCarnet->actualizarFotoOficial($solicitud['id_trabajador'], $solicitud['ruta_foto']);
        }

        responder(['ok' => true, 'msg' => 'Foto aprobada correctamente.']);
    }

    if ($accion === 'rechazar_foto') {
        $idSolicitud = (int)($_POST['id_solicitud'] ?? 0);
        $motivo = trim($_POST['motivo'] ?? '');

        if ($idSolicitud <= 0) {
            throw new Exception('Solicitud inválida.');
        }

        if ($motivo === '') {
            throw new Exception('Escribe el motivo del rechazo.');
        }

        if (!$modelo->rechazarSolicitud($idSolicitud, $motivo, $idAdmin)) {
            throw new Exception('No fue posible rechazar la foto.');
        }

        responder(['ok' => true, 'msg' => 'Foto rechazada.']);
    }

    if ($accion === 'reemplazar_foto') {
        $idTrabajador = (int)($_POST['id_trabajador'] ?? 0);

        if ($idTrabajador <= 0 || !$modelo->obtenerTrabajador($idTrabajador)) {
            throw new Exception('Trabajador inválido.');
        }

        $foto = simuGuardarImagenCarnet($_FILES['foto'] ?? null, 'oficial_' . $idTrabajador);

        if (!$foto) {
            throw new Exception('Selecciona una imagen para reemplazar la foto oficial.');
        }

        $modelo->crearSolicitudAprobada($idTrabajador, $foto, $idAdmin);
        $modeloCarnet->actualizarFotoOficial($idTrabajador, $foto);

        responder(['ok' => true, 'msg' => 'Foto oficial actualizada correctamente.', 'ruta' => $foto]);
    }

    /* ============================ EMITIR CARNE ============================ */

    if ($accion === 'emitir_carnet') {
        $idTrabajador = (int)($_POST['id_trabajador'] ?? 0);

        if ($idTrabajador <= 0 || !$modelo->obtenerTrabajador($idTrabajador)) {
            throw new Exception('Trabajador inválido.');
        }

        $fechaExpedicion = trim($_POST['fecha_expedicion'] ?? '');

        if ($fechaExpedicion === '') {
            $fechaExpedicion = date('Y-m-d');
        }

        $fechaVigencia = trim($_POST['fecha_vigencia'] ?? '');

        if ($fechaVigencia === '') {
            $fechaVigencia = date('Y-m-d', strtotime('+1 year'));
        }

        $ok = $modeloCarnet->emitirCarnet($idTrabajador, [
            'fecha_expedicion'    => $fechaExpedicion,
            'fecha_vigencia'      => $fechaVigencia,
            'autoridad_nombre'    => trim($_POST['autoridad_nombre'] ?? ''),
            'autoridad_documento' => trim($_POST['autoridad_documento'] ?? '')
        ]);

        if (!$ok) {
            throw new Exception('No fue posible emitir el carné.');
        }

        responder([
            'ok'  => true,
            'msg' => 'Carné emitido correctamente.',
            'carnet' => $modeloCarnet->obtenerCarnetPorTrabajador($idTrabajador)
        ]);
    }

    throw new Exception('Acción no válida.');

} catch (Throwable $e) {
    responder([
        'ok'  => false,
        'msg' => $e->getMessage()
    ]);
}
