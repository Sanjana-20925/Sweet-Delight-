<?php
header('Content-Type: application/json');

$json_file = 'data.json';
if (!file_exists($json_file)) {
    http_response_code(500);
    echo json_encode(["error" => "Data file not found."]);
    exit();
}

$data = json_decode(file_get_contents($json_file), true);
if ($data === null) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid JSON data format."]);
    exit();
}

echo json_encode($data);
?>

