<?php
/**
 * Script khởi tạo / Reset cơ sở dữ liệu db_quan_ly_ngoai_ngu
 */
require_once __DIR__ . '/app/config/database.php';

try {
    $host = "127.0.0.1";
    $port = "3306";
    $username = "root";
    $password = "";

    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $sqlFile = __DIR__ . '/database/schema.sql';
    if (!file_exists($sqlFile)) {
        die("Không tìm thấy tệp database/schema.sql");
    }

    $sql = file_get_contents($sqlFile);
    $pdo->exec($sql);

    echo "<h2 style='color: #5E9CAE; font-family: sans-serif;'>✅ Khởi tạo và nạp dữ liệu Database thành công!</h2>";
    echo "<p style='font-family: sans-serif;'>Database: <strong>db_quan_ly_ngoai_ngu</strong> đã sẵn sàng hoạt động với 18 bảng dữ liệu chuẩn hóa (bao gồm bảng <code>mon_hoc</code>, <code>dang_ky_mon_hoc</code>, <code>phan_cong_giang_day</code> và view tương thích ngược <code>ngon_ngu</code>).</p>";
    echo "<p><a href='index.php' style='display:inline-block; padding:10px 20px; background:#5E9CAE; color:white; text-decoration:none; border-radius:8px; font-family:sans-serif;'>Đi đến trang chủ</a></p>";
} catch (PDOException $e) {
    echo "<h2 style='color: red; font-family: sans-serif;'>❌ Lỗi khởi tạo:</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
