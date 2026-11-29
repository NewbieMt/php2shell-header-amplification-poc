<?php
declare(strict_types=1);

/**
 * Render một file template HTML thuần (.html) với danh sách biến truyền vào
 */
function renderView(string $templateName, array $data = []): string
{
    $filePath = VIEWS_PATH . '/' . $templateName . '.html';
    if (!file_exists($filePath)) {
        return "<!-- Không tìm thấy view: {$templateName} -->";
    }

    $content = file_get_contents($filePath);
    foreach ($data as $key => $value) {
        $content = str_replace('{{' . $key . '}}', (string) $value, $content);
    }

    return $content;
}

/**
 * Định dạng kích thước byte sang KB / MB
 */
function formatBytes(int $bytes): string
{
    if ($bytes <= 0) {
        return '0 B';
    }
    $units = ['B', 'KB', 'MB', 'GB'];
    $power = (int) floor(log($bytes, 1024));
    $power = min($power, count($units) - 1);

    return round($bytes / (1024 ** $power), 2) . ' ' . $units[$power];
}

/**
 * Ghi thêm một bản ghi vào nhật ký hoạt động trong session
 */
function addActivityLog(string $type, string $status, string $detail): void
{
    if (!isset($_SESSION['activity_logs'])) {
        $_SESSION['activity_logs'] = [];
    }

    array_unshift($_SESSION['activity_logs'], [
        'time'   => date('H:i:s'),
        'type'   => htmlspecialchars($type, ENT_QUOTES, 'UTF-8'),
        'status' => htmlspecialchars($status, ENT_QUOTES, 'UTF-8'),
        'detail' => htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'),
    ]);

    // Giới hạn tối đa 25 bản ghi gần nhất
    $_SESSION['activity_logs'] = array_slice($_SESSION['activity_logs'], 0, 25);
}

/**
 * Thu thập thông tin môi trường máy chủ
 */
function getServerSpecs(): array
{
    $uploadProgress = ini_get('session.upload_progress.enabled');
    $isProgressOn   = ($uploadProgress === '1' || strtolower((string) $uploadProgress) === 'on');

    return [
        'SERVER_NAME'            => htmlspecialchars($_SERVER['SERVER_NAME'] ?? 'localhost', ENT_QUOTES, 'UTF-8'),
        'CLIENT_IP'              => htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', ENT_QUOTES, 'UTF-8'),
        'PHP_VERSION'            => PHP_VERSION,
        'SERVER_SOFTWARE'        => htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'PHP Built-in / Web Server', ENT_QUOTES, 'UTF-8'),
        'MEMORY_LIMIT'           => ini_get('memory_limit') ?: 'N/A',
        'UPLOAD_MAX_FILESIZE'    => ini_get('upload_max_filesize') ?: 'N/A',
        'POST_MAX_SIZE'          => ini_get('post_max_size') ?: 'N/A',
        'UPLOAD_PROGRESS_STATUS' => $isProgressOn ? 'Enabled (On)' : 'Disabled (Off)',
        'UPLOAD_PROGRESS_CLASS'  => $isProgressOn ? 'badge-success' : 'badge-danger',
        'SESSION_ID_SHORT'       => substr(session_id() ?: 'no-session', 0, 16) . '...',
        'SESSION_ID_FULL'        => session_id() ?: 'no-session',
        'CURRENT_TIME'           => date('d/m/Y H:i:s'),
    ];
}

/**
 * Tạo danh sách dòng bảng HTML cho các tệp đã tải lên
 */
function buildUploadedFilesRows(array $files): string
{
    if (empty($files)) {
        return '<tr><td colspan="4" class="empty-row">Chưa có tệp tin nào được tải lên trong phiên này.</td></tr>';
    }

    $html = '';
    foreach ($files as $f) {
        $html .= sprintf(
            '<tr><td><strong>%s</strong></td><td><code>%s</code></td><td>%s</td><td>%s</td></tr>',
            $f['name'],
            $f['size'],
            $f['note'],
            $f['time']
        );
    }
    return $html;
}

/**
 * Tạo danh sách dòng bảng HTML cho nhật ký hoạt động
 */
function buildActivityLogsRows(array $logs): string
{
    if (empty($logs)) {
        return '<tr><td colspan="3" class="empty-row">Không có nhật ký hoạt động nào.</td></tr>';
    }

    $html = '';
    foreach ($logs as $log) {
        $badgeClass = 'badge-info';
        if ($log['status'] === 'success') {
            $badgeClass = 'badge-success';
        } elseif ($log['status'] === 'warning') {
            $badgeClass = 'badge-warning';
        } elseif ($log['status'] === 'danger') {
            $badgeClass = 'badge-danger';
        }

        $html .= sprintf(
            '<tr><td><code>%s</code></td><td><span class="badge %s">%s</span></td><td>%s</td></tr>',
            $log['time'],
            $badgeClass,
            $log['type'],
            $log['detail']
        );
    }
    return $html;
}

