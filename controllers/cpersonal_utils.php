<?php
/**
 * Utilidades compartidas del modulo Personal y carnes.
 */

/**
 * Guarda una imagen subida y devuelve la ruta relativa al proyecto.
 * Devuelve null si no se envio archivo. Lanza excepcion si es invalida.
 */
function simuGuardarImagenCarnet($archivo, $prefijo = 'foto')
{
    if (!isset($archivo) || !is_array($archivo)) {
        return null;
    }

    if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($archivo['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new Exception('No fue posible subir la imagen. Intenta nuevamente.');
    }

    if (($archivo['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new Exception('La imagen no debe superar los 5 MB.');
    }

    $info = @getimagesize($archivo['tmp_name']);

    if (!$info) {
        throw new Exception('El archivo no es una imagen válida.');
    }

    $mime = $info['mime'] ?? '';
    $extensiones = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensiones[$mime])) {
        throw new Exception('Usa una imagen JPG, PNG o WEBP.');
    }

    $directorio = __DIR__ . '/../uploads/carnets';

    if (!is_dir($directorio)) {
        if (!@mkdir($directorio, 0775, true) && !is_dir($directorio)) {
            throw new Exception('No se pudo crear el directorio de imágenes.');
        }
    }

    $limpio = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$prefijo);
    $nombre = $limpio . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extensiones[$mime];
    $destino = $directorio . '/' . $nombre;

    if (!@move_uploaded_file($archivo['tmp_name'], $destino)) {
        throw new Exception('No se pudo guardar la imagen en el servidor.');
    }

    return 'uploads/carnets/' . $nombre;
}
