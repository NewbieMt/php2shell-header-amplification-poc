<?php
declare(strict_types=1);

// Khởi tạo session
if (session_status() === PHP_SESSION_NONE) {
    $currentSavePath = session_save_path();
    if (empty($currentSavePath) || !is_writable($currentSavePath)) {
        @session_save_path(sys_get_temp_dir());
    }
    @session_start();
}

// Cấu hình thông tin ứng dụng
define('APP_NAME', 'NetGuard Portal');
define('APP_VERSION', '2.1.0');
define('BASE_PATH', dirname(__DIR__));
define('VIEWS_PATH', BASE_PATH . '/views');

// Khởi tạo dữ liệu nhật ký mặc định trong session nếu chưa có
if (!isset($_SESSION['activity_logs'])) {
    $_SESSION['activity_logs'] = [
        [
            'time'   => date('H:i:s', time() - 600),
            'type'   => 'SYSTEM',
            'status' => 'success',
            'detail' => 'Khởi động dịch vụ giám sát và nạp cấu hình PHP Core.'
        ],
        [
            'time'   => date('H:i:s', time() - 320),
            'type'   => 'NETWORK',
            'status' => 'info',
            'detail' => 'Mở cổng kết nối HTTP trên giao diện máy chủ (' . ($_SERVER['SERVER_NAME'] ?? 'localhost') . ').'
        ],
        [
            'time'   => date('H:i:s', time() - 90),
            'type'   => 'AUTH',
            'status' => 'success',
            'detail' => 'Khởi tạo phiên làm việc cho client IP: ' . ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1')
        ]
    ];
}

// Khởi tạo danh sách tệp đã tải lên trong session
if (!isset($_SESSION['uploaded_files'])) {
    $_SESSION['uploaded_files'] = [];
}

