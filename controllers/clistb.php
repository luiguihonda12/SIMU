<?php
require_once __DIR__ . '/cseguridad_api.php';
simuExigirAdmin();


header(
    'Content-Type: application/json; charset=utf-8'
);

try {

    require_once(
        __DIR__ . '/../models/mlistb.php'
    );

    $m = new mlistb();

    $buscar = trim(
        $_GET['buscar'] ?? ''
    );

    $data = $m->listar($buscar);

    echo json_encode([
        'ok' => true,
        'data' => $data,
        'total' => count($data),
        'resumen' => $m->resumen()
    ]);

} catch (Throwable $e) {

    echo json_encode([
        'ok' => false,
        'msg' => $e->getMessage(),
        'data' => [],
        'total' => 0
    ]);
}
?>
