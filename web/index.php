<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/UploadService.php';

$flashMessage = '';
$flashStatus  = '';

// Xử lý upload tệp tin từ form POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_FILES['attachment'])) {
    $note = (string) ($_POST['note'] ?? '');
    $res  = UploadService::handleUpload($_FILES['attachment'], $note);
    $flashMessage = $res['message'];
    $flashStatus  = $res['status'];
}

$specs         = getServerSpecs();
$uploadedFiles = $_SESSION['uploaded_files'] ?? [];
$activityLogs  = $_SESSION['activity_logs'] ?? [];

$flashBanner = '';
if (!empty($flashMessage)) {
    $flashBanner = '<div class="banner banner-' . htmlspecialchars($flashStatus, ENT_QUOTES, 'UTF-8') . '">'
                 . htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8')
                 . '</div>';
}

$dashboardData = array_merge($specs, [
    'UPLOAD_COUNT' => count($uploadedFiles),
    'LOG_COUNT'    => count($activityLogs),
]);

$uploadData = [
    'UPLOADED_FILES_ROWS' => buildUploadedFilesRows($uploadedFiles),
];

$logsData = [
    'ACTIVITY_LOGS_ROWS' => buildActivityLogsRows($activityLogs),
];

$dashboardView = renderView('dashboard', $dashboardData);
$uploadView    = renderView('upload', $uploadData);
$logsView      = renderView('logs', $logsData);

$layoutData = [
    'APP_NAME'       => APP_NAME,
    'APP_VERSION'    => APP_VERSION,
    'SERVER_NAME'    => $specs['SERVER_NAME'],
    'FLASH_BANNER'   => $flashBanner,
    'DASHBOARD_VIEW' => $dashboardView,
    'UPLOAD_VIEW'    => $uploadView,
    'LOGS_VIEW'      => $logsView,
    'YEAR'           => date('Y'),
];

echo renderView('layout', $layoutData);
