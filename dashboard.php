<?php
$host = '127.0.0.1';
$db   = 'attendance_tracker';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $status = 'PDO OK - Kết nối MySQL thành công';
} catch (PDOException $e) {
    $status = 'PDO FAIL: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Dashboard - quiz-management</title></head>
<body>
  <h1>Dashboard (quiz-management)</h1>
  <p><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>
