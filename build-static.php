<?php
declare(strict_types=1);

putenv('VERSI_STATIC_EXPORT=1');
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';

ob_start();
try {
    require __DIR__ . '/index.php';
    $html = ob_get_clean();
} catch (Throwable $error) {
    ob_end_clean();
    throw $error;
}

if (!is_string($html) || strpos($html, 'const isStaticExport = true;') === false) {
    throw new RuntimeException('No se pudo generar la página estática del calendario.');
}

if (file_put_contents(__DIR__ . '/index.html', $html) === false) {
    throw new RuntimeException('No se pudo guardar index.html.');
}

echo "Se generó index.html para GitHub Pages.\n";
