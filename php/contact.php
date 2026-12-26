<?php
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'db_conn.php';
mysqli_set_charset($conn, 'utf8mb4');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit();
}

$name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    header('Location: ../contact.html?error=1');
    exit();
}

if ($message === '' || strlen($message) > 2000) {
    header('Location: ../contact.html?error=1');
    exit();
}

$stmt = mysqli_prepare($conn, 'INSERT INTO contacts (full_name, email, message) VALUES (?, ?, ?)');
if (!$stmt) {
    header('Location: ../contact.html?error=1');
    exit();
}

mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
$saved = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($saved) {
    header('Location: ../contact.html?sent=1');
    exit();
}

header('Location: ../contact.html?error=1');
exit();
