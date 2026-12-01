<?php
require_once __DIR__ . '/cseguridad_api.php';
simuExigirAdmin();


header(
    'Content-Type: application/json; charset=utf-8'
);

try {

    require_once(
        __DIR__ . '/../models/mcameb.php'
    );

    $m = new mcameb();


    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $id = (int)(
            $_GET['id'] ?? 0
        );

        if ($id <= 0) {

            throw new Exception(
                'No se recibió un ID de buseta válido. Selecciona una buseta desde el listado.'
            );
        }

        $buseta = $m->obtener($id);

        if (!$buseta) {

            throw new Exception(
                'La buseta no fue encontrada en el sistema.'
            );
        }

        echo json_encode([
            'ok' => true,
            'buseta' => $buseta
        ]);

        exit;
    }


    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        throw new Exception(
            'Método no permitido.'
        );
    }


    $id = (int)(
        $_POST['id_buseta'] ?? 0
    );

    $estado =
        $_POST['estado'] ?? '';


    if ($id <= 0) {

        throw new Exception(
            'No se recibió un ID de buseta válido.'
        );
    }

    if (
        !in_array(
            $estado,
            [
                'activa',
                'inactiva',
                'mantenimiento'
            ],
            true
        )
    ) {

        throw new Exception(
            'Selecciona un estado válido para la buseta.'
        );
    }


    if (!$m->cambiar($id, $estado)) {

        throw new Exception(
            'No fue posible cambiar el estado.'
        );
    }


    echo json_encode([
        'ok' => true,
        'msg' =>
            'Estado cambiado correctamente.'
    ]);


} catch (Throwable $e) {

    echo json_encode([
        'ok' => false,
        'msg' => $e->getMessage()
    ]);
}
?>
