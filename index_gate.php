<?php
require_once __DIR__ . '/auth_common.php';
require_login();

$html = file_get_contents(__DIR__ . '/index.html');
if ($html === false) {
    error_log('File index.html tidak dapat dibaca.');
    http_response_code(500);
    exit('Halaman utama belum dapat ditampilkan.');
}

$html = str_replace(
    ['{{USER_NAME}}', '{{CSRF_TOKEN}}'],
    [
        escape_html($_SESSION['user']['nama_lengkap']),
        escape_html(csrf_token()),
    ],
    $html
);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, private');
echo $html;