<?php
require_once __DIR__ . '/cseguridad_api.php';
simuExigirAdmin();


header('Content-Type: application/json; charset=utf-8');

$res = [
    'ok' => false,
    'msg' => ''
];

try {

    require_once(__DIR__ . '/../models/mregisb.php');

    $m = new mregisb();

    // Cargar rutas y empresas
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $res['ok'] = true;
        $res['rutas'] = $m->listarRutas();
        $res['empresas'] = $m->listarEmpresas();

        echo json_encode($res);
        exit;
    }

    // Solo permitir POST para registrar
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        throw new Exception('Método no permitido.');
    }

    $placa = strtoupper(
        trim($_POST['placa'] ?? '')
    );

    $capacidad = (int)(
        $_POST['capacidad'] ?? 0
    );

    $estado = $_POST['estado'] ?? 'activa';

    $id_ruta = (int)(
        $_POST['id_ruta'] ?? 0
    );

    $id_empresa = (int)(
        $_POST['id_empresa'] ?? 0
    );

    // Validaciones individuales con campo específico
    if ($placa === '') {
        $res['campo'] = 'placa';
        $res['msg'] = 'Ingresa la placa de la buseta.';
        echo json_encode($res);
        exit;
    }

    if (!preg_match('/^[A-Z0-9-]{3,20}$/', $placa)) {
        $res['campo'] = 'placa';
        $res['msg'] = 'La placa solo admite letras, números y guiones (3-20 caracteres).';
        echo json_encode($res);
        exit;
    }

    if ($capacidad <= 0) {
        $res['campo'] = 'capacidad';
        $res['msg'] = 'La capacidad debe ser un número mayor a 0.';
        echo json_encode($res);
        exit;
    }

    if (
        !in_array(
            $estado,
            ['activa', 'inactiva', 'mantenimiento'],
            true
        )
    ) {
        $res['campo'] = 'estado';
        $res['msg'] = 'Selecciona un estado válido.';
        echo json_encode($res);
        exit;
    }

    if ($id_empresa <= 0) {
        $res['campo'] = 'id_empresa';
        $res['msg'] = 'Selecciona la empresa.';
        echo json_encode($res);
        exit;
    }

    // Verificar placa duplicada
    if ($m->existePlaca($placa)) {
        $res['campo'] = 'placa';
        $res['msg'] = 'Ya existe una buseta registrada con la placa ' . $placa . '.';
        echo json_encode($res);
        exit;
    }

    // Registrar (id_ruta es opcional, puede ser 0/null)
    $ok = $m->registrar([
        'placa' => $placa,
        'capacidad' => $capacidad,
        'estado' => $estado,
        'id_ruta' => $id_ruta > 0 ? $id_ruta : null,
        'id_empresa' => $id_empresa
    ]);

    if (!$ok) {
        throw new Exception(
            'No fue posible registrar la buseta.'
        );
    }

    $res = [
        'ok' => true,
        'msg' => 'Buseta registrada correctamente.'
    ];

} catch (Throwable $e) {

    $res['msg'] = $e->getMessage();
}

echo json_encode($res);
?>
