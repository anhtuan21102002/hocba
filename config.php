<?php
// config.php
// Điều chỉnh nếu server/port khác
$DB_SERVER = "localhost";
$DB_NAME   = "nezteco_collab";
$DB_USER   = "sa";
$DB_PASS   = "tuanprokt21";

try {
    $pdo = new PDO("sqlsrv:Server=$DB_SERVER;Database=$DB_NAME", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    // Hiển thị lỗi rõ ràng khi dev
    die("❌ Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
}
