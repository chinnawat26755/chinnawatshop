<?php
$host = "ep-weathered-sky-a1ial193-pooler.ap-southeast-1.aws.neon.tech";
$port = "5432";
$dbname = "neondb";
$user = "neondb_owner";
$password = "npg_TXZxbAN8Ms5e";

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

try {
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    // echo "Connected successfully"; // ทดสอบเชื่อมต่อ
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
