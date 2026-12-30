
<?php

date_default_timezone_set('Asia/Kuala_Lumpur');

header('Content-Type: application/json; charset=utf-8');

$response = [
    'status' => 'success',
    'message' => 'PHP API is working!',
    'php_version' => PHP_VERSION,
    'server_time' => date('d-m-Y H:i:s')
];

echo json_encode($response, JSON_PRETTY_PRINT);

?>
