<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/UploadService.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'ping':
        $payload = (string) ($_GET['payload'] ?? 'ping');
        addActivityLog('PING', 'info', 'Kiểm tra kết nối API với payload: ' . substr($payload, 0, 40));

        echo json_encode([
            'ok'          => true,
            'status'      => '200 OK',
            'echo'        => htmlspecialchars($payload, ENT_QUOTES, 'UTF-8'),
            'server_time' => date('Y-m-d H:i:s'),
            'session_id'  => substr(session_id() ?: 'none', 0, 16) . '...',
        ]);
        break;

    case 'specs':
        echo json_encode([
            'ok'    => true,
            'specs' => getServerSpecs(),
        ]);
        break;

    case 'upload':
        $note   = (string) ($_POST['note'] ?? '');
        $result = UploadService::handleUpload($_FILES['attachment'] ?? [], $note);

        $result['files_html']   = buildUploadedFilesRows($_SESSION['uploaded_files']);
        $result['logs_html']    = buildActivityLogsRows($_SESSION['activity_logs']);
        $result['upload_count'] = count($_SESSION['uploaded_files']);
        $result['log_count']    = count($_SESSION['activity_logs']);

        echo json_encode($result);
        break;

    case 'clear_logs':
        $_SESSION['activity_logs'] = [];
        addActivityLog('SYSTEM', 'warning', 'Người dùng đã làm mới danh sách nhật ký.');

        echo json_encode([
            'ok'        => true,
            'logs_html' => buildActivityLogsRows($_SESSION['activity_logs']),
            'log_count' => count($_SESSION['activity_logs']),
        ]);
        break;

    default:
        http_response_code(400);
        echo json_encode([
            'ok'      => false,
            'message' => 'Hành động (action) không hợp lệ.',
        ]);
        break;
}

