<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $total = (int)db()->query('SELECT COUNT(*) FROM sach')->fetchColumn();
    echo json_encode(['status' => 'ok', 'books' => $total]);
} catch (Throwable $exception) {
    http_response_code(503);
    echo json_encode(['status' => 'error']);
}
