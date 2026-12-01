<?php
require_once __DIR__ . '/cpersonal_utils.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/mpersonal.php';
require_once __DIR__ . '/../models/mcarnet.php';

$modelo = new mpersonal();
$modeloCarnet = new mcarnet();

$idUsuario = (int)($_SESSION['id_usuario'] ?? 0);
$idRol = (int)($_SESSION['id_rol'] ?? 0);
$accion = $_POST['accion'] ?? ($_GET['accion'] ?? '');

function carnetResponder($datos)
{
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function carnetExigirSesion()
{
    if ((int)($_SESSION['id_usuario'] ?? 0) <= 0) {
        http_response_code(403);
        carnetResponder(['ok' => false, 'msg' => 'Debes iniciar sesión.']);
    }
}

function carnetExigirAdmin()
{
    carnetExigirSesion();

    if ((int)($_SESSION['id_rol'] ?? 0) !== 1) {
        http_response_code(403);
        carnetResponder(['ok' => false, 'msg' => 'No tienes permisos para realizar esta acción.']);
    }
}

try {
    /* =====================================================
       MI CARNE (trabajador / conductor autenticado)
       ===================================================== */
    if ($accion === 'mi_carnet') {
        carnetExigirSesion();

        $trabajador = $modelo->obtenerTrabajadorPorUsuario($idUsuario);

        if (!$trabajador) {
            carnetResponder([
                'ok'  => false,
                'msg' => 'Tu cuenta aún no está vinculada a una ficha de trabajador. Contacta al administrador.'
            ]);
        }

        $carnet = $modeloCarnet->obtenerCarnetPorTrabajador($trabajador['id_trabajador']);
        $solicitud = $modelo->ultimaSolicitudPorTrabajador($trabajador['id_trabajador']);
        $asistencia = $modeloCarnet->ultimaAsistencia($trabajador['id_trabajador']);

        carnetResponder([
            'ok'         => true,
            'trabajador' => $trabajador,
            'carnet'     => $carnet ?: null,
            'solicitud'  => $solicitud ?: null,
            'asistencia' => $asistencia ?: null
        ]);
    }

    /* =====================================================
       SUBIR FOTO PARA REVISION (trabajador autenticado)
       ===================================================== */
    if ($accion === 'subir_foto') {
        carnetExigirSesion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new Exception('Método no permitido.');
        }

        $trabajador = $modelo->obtenerTrabajadorPorUsuario($idUsuario);

        if (!$trabajador) {
            throw new Exception('Tu cuenta no está vinculada a una ficha de trabajador.');
        }

        $foto = simuGuardarImagenCarnet($_FILES['foto'] ?? null, 'solicitud_' . $trabajador['id_trabajador']);

        if (!$foto) {
            throw new Exception('Selecciona una imagen para enviar a revisión.');
        }

        $modelo->crearSolicitudFoto($trabajador['id_trabajador'], $foto);

        carnetResponder([
            'ok'  => true,
            'msg' => 'Foto enviada. Queda pendiente de revisión por el administrador.'
        ]);
    }

    /* =====================================================
       ESCANEO / ASISTENCIA (solo administrador)
       ===================================================== */
    carnetExigirAdmin();

    if ($accion === 'buscar') {
        $codigo = trim($_GET['codigo'] ?? $_POST['codigo'] ?? '');

        if ($codigo === '') {
            throw new Exception('Ingresa o escanea el número de carné.');
        }

        $carnet = $modeloCarnet->buscarPorCodigo($codigo);

        if (!$carnet) {
            throw new Exception('No se encontró un carné con ese código.');
        }

        if ($carnet['estado'] !== 'activo') {
            throw new Exception('El carné se encuentra anulado.');
        }

        $ultima = $modeloCarnet->ultimaAsistencia($carnet['id_trabajador']);

        // Sugerencia: si la última fue entrada, el siguiente movimiento es salida.
        $sugerido = 'entrada';

        if ($ultima && $ultima['tipo'] === 'entrada') {
            $sugerido = 'salida';
        }

        carnetResponder([
            'ok'        => true,
            'carnet'    => $carnet,
            'asistencia'=> $ultima ?: null,
            'sugerido'  => $sugerido
        ]);
    }

    if ($accion === 'asistencia') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new Exception('Método no permitido.');
        }

        $codigo = trim($_POST['codigo'] ?? '');
        $tipo = ($_POST['tipo'] ?? '') === 'salida' ? 'salida' : 'entrada';
        $observacion = trim($_POST['observacion'] ?? '');

        $carnet = $modeloCarnet->buscarPorCodigo($codigo);

        if (!$carnet) {
            throw new Exception('No se encontró un carné con ese código.');
        }

        if ($carnet['estado'] !== 'activo') {
            throw new Exception('El carné se encuentra anulado.');
        }

        if ($carnet['trabajador_estado'] !== 'activo') {
            throw new Exception('El trabajador está inactivo; no se registra asistencia.');
        }

        $idAsistencia = $modeloCarnet->registrarAsistencia(
            $carnet['id_carnet'],
            $carnet['id_trabajador'],
            $tipo,
            $idUsuario,
            $observacion
        );

        if (!$idAsistencia) {
            throw new Exception('No fue posible registrar la asistencia.');
        }

        $registro = $modeloCarnet->obtenerAsistencia($idAsistencia);

        carnetResponder([
            'ok'         => true,
            'msg'        => 'Asistencia registrada correctamente.',
            'asistencia' => $registro
        ]);
    }

    if ($accion === 'asistencias') {
        carnetResponder([
            'ok'   => true,
            'data' => $modeloCarnet->asistenciasRecientes(12)
        ]);
    }

    throw new Exception('Acción no válida.');

} catch (Throwable $e) {
    carnetResponder([
        'ok'  => false,
        'msg' => $e->getMessage()
    ]);
}
