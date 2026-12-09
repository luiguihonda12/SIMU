<?php
require_once __DIR__ . '/cseguridad_api.php';
simuExigirAdmin();

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../models/meditarusu.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido.');
    }

    $id        = (int)($_POST['id_usuario'] ?? 0);
    $nombre    = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $idRol     = (int)($_POST['id_rol'] ?? 0);
    $estado    = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;

    if ($id <= 0) {
        throw new Exception('ID de usuario inválido.');
    }
    if ($nombre === '' || $apellidos === '' || $correo === '') {
        throw new Exception('Nombre, apellidos y correo son obligatorios.');
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('El correo electrónico no es válido.');
    }
    if (!in_array($estado, [0, 1], true)) {
        throw new Exception('Estado de usuario inválido.');
    }

    $modelo = new meditarusu();

    if (!$modelo->obtenerUsuario($id)) {
        throw new Exception('El usuario no existe.');
    }
    if (!$modelo->existeRol($idRol)) {
        throw new Exception('El rol seleccionado no es válido.');
    }
    if ($modelo->existeCorreoOtroUsuario($correo, $id)) {
        throw new Exception('Ya existe otro usuario registrado con ese correo.');
    }

    $actualizado = $modelo->actualizarUsuarioAdmin([
        'id_usuario' => $id,
        'nombre'     => $nombre,
        'apellidos'  => $apellidos,
        'correo'     => $correo,
        'telefono'   => $telefono === '' ? null : $telefono,
        'id_rol'     => $idRol,
        'estado'     => $estado
    ]);

    if (!$actualizado) {
        throw new Exception('No fue posible actualizar el usuario.');
    }

    // Si el administrador editó su propia cuenta, refrescar datos básicos de sesión.
    if ((int)($_SESSION['id_usuario'] ?? 0) === $id) {
        $_SESSION['usuario'] = $nombre;
        $_SESSION['correo']  = $correo;
    }

    echo json_encode([
        'ok'  => true,
        'msg' => 'Usuario actualizado correctamente.'
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode([
        'ok'  => false,
        'msg' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
