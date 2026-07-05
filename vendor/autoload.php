<?php
spl_autoload_register(function ($class) {
    $prefixes = [
        'Dompdf\\'        => __DIR__ . '/dompdf/dompdf/src/',
        'FontLib\\'       => __DIR__ . '/dompdf/php-font-lib/src/FontLib/',
        'Svg\\'           => __DIR__ . '/dompdf/php-svg-lib/src/Svg/',
        'Sabberworm\\CSS\\' => __DIR__ . '/sabberworm/php-css-parser/src/',
        'Masterminds\\'   => __DIR__ . '/masterminds/html5/src/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) === 0) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});


spl_autoload_register(function ($class) {
    if ($class === 'Dompdf\\Cpdf') {
        $file = __DIR__ . '/dompdf/dompdf/lib/Cpdf.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});
