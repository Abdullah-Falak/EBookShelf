<?php
session_start();
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'db_conn.php';
mysqli_set_charset($conn, 'utf8mb4');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.html');
    exit();
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass = isset($_POST['password']) ? $_POST['password'] : '';

if ($email === '' || $pass === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../login.html?error=invalid');
    exit();
}

$stmt = mysqli_prepare($conn, 'SELECT id, full_name, password FROM users WHERE email = ? LIMIT 1');
if (!$stmt) {
    header('Location: ../login.html?error=invalid');
    exit();
}

mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if ($row && password_verify($pass, $row['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['user_name'] = $row['full_name'];
    header('Location: ../index.html');
    exit();
}

header('Location: ../login.html?error=invalid');
exit();
