<?php

require_once dirname(__DIR__) . '/app/boot.php';

use Lagdo\DbAdmin\Support\Facade\Export;
use Lagdo\DbAdmin\Support\Service\Export\ExportService;

$filename = $_GET['file'] ?? null;
if ($filename === null) {
    send_error('No file to export.');
    return;
}

/** @var ExportService */
$service = Export::instance();
$options = $service->options($filename, ['timeLimit' => 0]);
$outputs = $options === null ? null : $service->export($options);
if ($outputs === null) {
    send_error("Unable to export file $filename.");
    return;
}

header('Content-Type: ' . $options->contentType());
header('Content-Disposition: ' . $options->contentDisposition());
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

$writer = function(string $output) {
    echo $output;
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
};
// The returned value is a closure.
if (is_a($outputs, Closure::class)) {
    $outputs($writer);
    return;
}
// The returned value is a generator.
foreach ($outputs as $output) {
    $writer($output);
}
