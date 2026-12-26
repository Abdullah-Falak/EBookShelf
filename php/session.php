<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!empty($_SESSION['user_id']) && !empty($_SESSION['user_name'])) {
    echo json_encode(array(
        'ok' => true,
        'name' => $_SESSION['user_name']
    ));
    exit();
}

echo json_encode(array('ok' => false));
