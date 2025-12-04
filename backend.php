<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

$file = 'data.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($file)) {
        echo file_get_contents($file);
    } else {
        echo "[]";
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    if ($input) {
        file_put_contents($file, $input);
        echo json_encode(["status" => "success"]);
    }
    exit;
}
?>