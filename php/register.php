<?php
session_start();
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'db_conn.php';
mysqli_set_charset($conn, 'utf8mb4');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../signup.html');
    exit();
}

$name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass = isset($_POST['password']) ? $_POST['password'] : '';

if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    header('Location: ../signup.html?error=invalid');
    exit();
}

if (strlen($pass) < 6 || strlen($pass) > 72) {
    header('Location: ../signup.html?error=short');
    exit();
}

$hashed_password = password_hash($pass, PASSWORD_DEFAULT);
if ($hashed_password === false) {
    header('Location: ../signup.html?error=invalid');
    exit();
}

$stmt = mysqli_prepare($conn, 'INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
if (!$stmt) {
    header('Location: ../signup.html?error=invalid');
    exit();
}

mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hashed_password);
$saved = mysqli_stmt_execute($stmt);
$error_no = mysqli_errno($conn);
mysqli_stmt_close($stmt);

if ($saved) {
    header('Location: ../login.html?registered=1');
    exit();
}

if ($error_no === 1062) {
    header('Location: ../signup.html?error=exists');
    exit();
}

header('Location: ../signup.html?error=invalid');
exit();
