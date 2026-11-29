<?php

require_once dirname(__DIR__) . '/app/boot.php';

use Lagdo\DbAdmin\Support\Facade\Import;
use Lagdo\DbAdmin\Support\Service\Import\ImportService;

$filename = $_GET['file'] ?? null;
if ($filename === null) {
    send_error('No file to import.');
    return;
}

/** @var ImportService */
$service = Import::instance();
$options = $service->options($filename, ['timeLimit' => 0]);
$outputs = $options === null ? null : $service->import($options);
if ($outputs === null) {
    send_error("Unable to import file $filename.");
    return;
}

header('Content-Type: ' . $options->contentType());
header('Content-Disposition: ' . $options->contentDisposition());
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

foreach ($outputs as $output) {
    echo $output;
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
}
