<?php
declare(strict_types=1);

function json_response(int $status, array $body): never
{
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($body);
    exit;
}
