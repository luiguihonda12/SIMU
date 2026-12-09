<?php
header('Content-Type: application/json; charset=utf-8');

$res = array('ok' => false, 'msg' => '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// El registro público siempre crea cuentas Cliente (id_rol = 3).
// Solo un administrador autenticado puede elegir otro rol desde el menú.
$esAdmin = isset($_SESSION['id_usuario']) && (int)($_SESSION['id_rol'] ?? 0) === 1;

function claveCumpleCriterios($pass)
{
    if (strlen($pass) < 6) {
        return false;
    }
    if (!preg_match('/[A-ZÁÉÍÓÚÜÑ]/u', $pass)) {
        return false;
    }
    if (preg_match_all('/\d/', $pass) < 2) {
        return false;
    }
    if (!preg_match('/[!@#$%]/', $pass) && !preg_match('/[^A-Za-z0-9ÁÉÍÓÚÜÑáéíóúüñ]/u', $pass)) {
        return false;
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rol = $esAdmin ? (int)($_POST['rol'] ?? 0) : 3;

    if ($rol <= 0) {
        $res['msg'] = 'Debes seleccionar un rol válido.';
    } else {
        require_once(__DIR__ . "/../models/mUsuario.php");
        $mUsuario = new mUsuario();

        if (!$mUsuario->existeRol($rol)) {
            $res['msg'] = 'El rol seleccionado no es válido.';
        } elseif ($esAdmin && $rol === 2) {
            // Registro específico para rol Conductor
            $nombreCompleto = trim($_POST['nombre_completo'] ?? '');
            if ($nombreCompleto === '') {
                $nombreCompleto = trim(($_POST['nombre'] ?? '') . ' ' . ($_POST['apellidos'] ?? ''));
            }
            $documento      = trim($_POST['documento'] ?? '');
            $telefono       = trim($_POST['telefono'] ?? '');
            $correo         = trim($_POST['email'] ?? '');
            $idUsuarioVinc  = trim($_POST['id_usuario_vinculado'] ?? '');
            $licencia       = trim($_POST['licencia'] ?? '');
            $tipoLicencia   = trim($_POST['tipo_licencia'] ?? 'Servicio Público');
            $estadoCond     = trim($_POST['estado_conductor'] ?? 'Activo');
            $jornada        = trim($_POST['jornada'] ?? 'Mañana');

            if ($nombreCompleto === '' || $documento === '' || $telefono === '' || $correo === '') {
                $res['msg'] = 'Todos los campos obligatorios del conductor deben estar diligenciados.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $res['msg'] = 'El correo electrónico no es válido.';
            } elseif ($idUsuarioVinc !== '' && !$mUsuario->esUsuarioConductor((int)$idUsuarioVinc)) {
                $res['msg'] = 'El usuario vinculado seleccionado no tiene rol Conductor.';
            } else {
                $datosConductor = array(
                    'nombre'        => $nombreCompleto,
                    'documento'     => $documento,
                    'telefono'      => $telefono,
                    'correo'        => $correo,
                    'licencia'      => $licencia !== '' ? $licencia : 'Sin licencia',
                    'tipo_licencia' => $tipoLicencia !== '' ? $tipoLicencia : 'Servicio Público',
                    'estado'        => $estadoCond !== '' ? $estadoCond : 'Activo',
                    'jornada'       => $jornada !== '' ? $jornada : 'Mañana',
                    'id_usuario'    => $idUsuarioVinc !== '' ? (int)$idUsuarioVinc : null
                );

                if ($mUsuario->setConductor($datosConductor)) {
                    $res['ok']                = true;
                    $res['skip_verification'] = true;
                    $res['msg']               = 'El conductor ' . $nombreCompleto . ' fue registrado correctamente en el sistema.';
                } else {
                    $res['msg'] = 'Ocurrió un error al guardar el conductor en la base de datos.';
                }
            }
        } else {
            // Registro para Cliente (id_rol = 3) o Admin (id_rol = 1)
            $nombre      = trim($_POST['nombre'] ?? '');
            $apellidos   = trim($_POST['apellidos'] ?? '');
            $correo      = trim($_POST['email'] ?? '');
            $telefono    = trim($_POST['telefono'] ?? '');
            $pass        = $_POST['pass'] ?? '';
            $documento   = trim($_POST['documento'] ?? '');
            $nivelAcceso = trim($_POST['nivel_acceso'] ?? '');

            if ($nombre === '' || $apellidos === '' || $correo === '' || $pass === '') {
                $res['msg'] = 'Todos los campos obligatorios deben estar diligenciados.';
            } elseif ($esAdmin && $rol === 1 && ($documento === '' || $telefono === '' || $nivelAcceso !== 'super_admin')) {
                $res['msg'] = 'Para el rol Administrador debes completar documento, teléfono y nivel Super Administrador.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $res['msg'] = 'El correo electrónico no es válido.';
            } elseif (!claveCumpleCriterios($pass)) {
                $res['msg'] = 'La contraseña no cumple con todos los criterios de seguridad.';
            } elseif ($mUsuario->existeCorreo($correo)) {
                $res['msg'] = 'Ya existe un usuario registrado con ese correo.';
            } else {
                /* Código de verificación de 6 dígitos */
                $codigo = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

                $datos = array(
                    'nombre'              => $nombre,
                    'apellidos'           => $apellidos,
                    'correo'              => $correo,
                    'telefono'            => $telefono === '' ? null : $telefono,
                    'contrasena'          => password_hash($pass, PASSWORD_DEFAULT),
                    'codigo_verificacion' => $codigo,
                    'estado'              => 0, // 0 = pendiente de verificación
                    'id_rol'              => $rol
                );

                /* Se guarda en la base de datos */
                if ($mUsuario->setUsuario($datos)) {

                    require_once(__DIR__ . '/ccorreo.php');

                    $asunto = 'Código de verificación SIMU';
                    $mensajeHtml = '<h3>Hola ' . htmlspecialchars($nombre) . '</h3>'
                        . '<p>Este es tu código para la creación de cuenta SIMU:</p>'
                        . '<h2 style="font-size:2rem;letter-spacing:6px;">' . $codigo . '</h2>'
                        . '<p>Ingrésalo en la aplicación para activar tu cuenta.</p>';

                    $enviado = enviarCorreoSimu($correo, $asunto, $mensajeHtml);

                    $res['ok']             = true;
                    $res['msg']            = 'Usuario creado. Ingresa el código enviado a tu correo para activar la cuenta.';
                    $res['correo']         = $correo;
                    $res['correo_enviado'] = $enviado;
                    /* Respaldo mientras configuras PHPMailer */
                    $res['codigo_debug']   = $enviado ? '' : $codigo;
                    $res['error_correo']   = $enviado ? '' : errorCorreoSimu();
                } else {
                    $res['msg'] = 'Ocurrió un error al guardar el usuario en la base de datos.';
                }
            }
        }
    }
} else {
    $res['msg'] = 'Método no permitido.';
}

echo json_encode($res);