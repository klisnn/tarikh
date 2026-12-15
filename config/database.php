<?php
$host = 'localhost';
$db   = 'tarikh_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];
try { $pdo = new PDO($dsn, $user, $pass, $options); }
catch (PDOException $e) {
  http_response_code(500);
  die('<div style="font-family:Arial;padding:30px"><h2>Дерекқорға қосылу мүмкін болмады</h2><p>phpMyAdmin арқылы <b>database/tarikh_db.sql</b> файлын импорттаңыз. Қажет болса config/database.php ішіндегі логин мен құпиясөзді өзгертіңіз.</p></div>');
}
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>