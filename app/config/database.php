<?php
/**
 * Database Configuration & Connection
 * Hỗ trợ tự động tạo Database và nạp dữ liệu mẫu nếu chưa có
 */

class Database {
    private static $host = "127.0.0.1";
    private static $port = "3306";
    private static $db_name = "db_quan_ly_ngoai_ngu";
    private static $username = "root";
    private static $password = "";
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            try {
                // Thử kết nối trực tiếp vào database
                $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$db_name . ";charset=utf8mb4";
                self::$conn = new PDO($dsn, self::$username, self::$password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);

                // Tự động kiểm tra nếu bảng mon_hoc chưa có (do cấu trúc database cũ), tự động chạy nạp schema mới
                $checkTable = self::$conn->query("SHOW TABLES LIKE 'mon_hoc'")->fetch();
                if (!$checkTable) {
                    self::autoInitializeDatabase();
                }
            } catch (PDOException $e) {
                // Nếu lỗi do database chưa tồn tại (mã lỗi 1049 Unknown database)
                if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
                    self::autoInitializeDatabase();
                } else {
                    // Nếu lỗi do MySQL chưa khởi động hoặc sai thông tin
                    die(self::renderConnectionError($e->getMessage()));
                }
            }
        }
        return self::$conn;
    }

    /**
     * Tự động khởi tạo database từ schema.sql khi chưa tồn tại
     */
    public static function autoInitializeDatabase() {
        try {
            $rootDsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";charset=utf8mb4";
            $rootPdo = new PDO($rootDsn, self::$username, self::$password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);

            $sqlFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $rootPdo->exec($sql);
            } else {
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `" . self::$db_name . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            }

            // Kết nối lại sau khi đã tạo xong
            $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$db_name . ";charset=utf8mb4";
            self::$conn = new PDO($dsn, self::$username, self::$password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $ex) {
            die(self::renderConnectionError($ex->getMessage()));
        }
    }

    /**
     * Giao diện thông báo lỗi kết nối trực quan theo tone Xanh Pastel
     */
    private static function renderConnectionError($errorMessage) {
        return '<!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Lỗi kết nối CSDL - E-Learning</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
            <style>
                body { font-family: "Plus Jakarta Sans", sans-serif; background-color: #F7FAFC; }
            </style>
        </head>
        <body class="flex items-center justify-center min-h-screen p-4 text-[#223344]">
            <div class="max-w-lg w-full bg-white rounded-2xl shadow-sm border border-[#E6F4F7] p-8 text-center">
                <div class="w-16 h-16 bg-[#FFCCD5]/50 text-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl font-bold">
                    ⚠️
                </div>
                <h1 class="text-2xl font-bold text-[#223344] mb-2">Chưa kết nối được MySQL</h1>
                <p class="text-[#6B7C96] text-sm mb-6 leading-relaxed">
                    Hệ thống không thể kết nối tới cơ sở dữ liệu MySQL trên máy chủ Laragon.
                </p>
                <div class="bg-[#F7FAFC] p-4 rounded-xl text-left border border-slate-100 text-xs font-mono text-red-600 mb-6 break-all">
                    ' . htmlspecialchars($errorMessage) . '
                </div>
                <div class="bg-[#E6F4F7] p-4 rounded-xl text-left text-sm text-[#223344] mb-6">
                    <p class="font-semibold mb-2 text-[#5E9CAE]">💡 Hướng dẫn xử lý nhanh:</p>
                    <ol class="list-decimal list-inside space-y-1.5 text-xs text-[#223344]/80">
                        <li>Mở ứng dụng <strong>Laragon</strong> trên máy tính.</li>
                        <li>Bấm nút <strong>"Start All"</strong> để chạy dịch vụ Apache & MySQL.</li>
                        <li>Tải lại (F5) trang web này.</li>
                    </ol>
                </div>
                <button onclick="window.location.reload()" class="w-full py-3 bg-[#5E9CAE] hover:bg-[#4d8697] text-white font-medium rounded-xl transition shadow-sm">
                    Tải lại trang (F5)
                </button>
            </div>
        </body>
        </html>';
    }
}
