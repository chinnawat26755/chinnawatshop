<?php
$host = "ballast.proxy.rlwy.net";
$port = "59680";
$dbname = "railway";
$user = "postgres";
$password = "ZZqgTHVzJDfRbpDraMbgDaTwtbzBHURX";

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

try {
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    // echo "Connected successfully"; // ทดสอบเชื่อมต่อ
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
