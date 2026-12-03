<?php
if (!defined('PATH_LOG')) {
    return;
}

$logDir = dirname(__DIR__) . '/log';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0775, true);
}
if (!is_dir($logDir)) {
    return;
}

$dt = date('d-m-Y H:i:s');
$page = $_SERVER['REQUEST_URI'] ?? '/';
$ref = $_SERVER['HTTP_REFERER'] ?? '';

// Разделитель | и переводы строк нельзя пускать в значения, иначе поедет формат журнала.
$sanitize = static function (string $value): string {
    return str_replace(['|', "\r", "\n"], ['&#124;', ' ', ' '], $value);
};

$path = $sanitize($dt) . '|' . $sanitize($page) . '|' . $sanitize($ref) . PHP_EOL;

file_put_contents($logDir . '/' . PATH_LOG, $path, FILE_APPEND | LOCK_EX);
