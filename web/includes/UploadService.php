<?php
declare(strict_types=1);

class UploadService
{
    /**
     * Xử lý tệp tải lên từ form hoặc AJAX
     */
    public static function handleUpload(array $fileData, string $note = ''): array
    {
        if (!isset($fileData['error']) || is_array($fileData['error'])) {
            return [
                'ok'      => false,
                'status'  => 'danger',
                'message' => 'Tham số tệp tải lên không hợp lệ.'
            ];
        }

        if ($fileData['error'] === UPLOAD_ERR_NO_FILE) {
            return [
                'ok'      => false,
                'status'  => 'warning',
                'message' => 'Vui lòng chọn một tệp tin trước khi tải lên.'
            ];
        }

        if ($fileData['error'] !== UPLOAD_ERR_OK) {
            addActivityLog('UPLOAD', 'danger', "Tải tệp thất bại (Mã lỗi: {$fileData['error']})");
            return [
                'ok'      => false,
                'status'  => 'danger',
                'message' => "Lỗi khi tải tệp tin lên máy chủ (Mã lỗi: {$fileData['error']})."
            ];
        }

        $safeName = htmlspecialchars(basename((string) $fileData['name']), ENT_QUOTES, 'UTF-8');
        $sizeText = formatBytes((int) $fileData['size']);
        $mimeType = htmlspecialchars((string) ($fileData['type'] ?: 'application/octet-stream'), ENT_QUOTES, 'UTF-8');
        $cleanNote = htmlspecialchars(trim($note) ?: 'Không có ghi chú', ENT_QUOTES, 'UTF-8');

        $record = [
            'name' => $safeName,
            'size' => $sizeText,
            'mime' => $mimeType,
            'note' => $cleanNote,
            'time' => date('H:i:s d/m/Y'),
        ];

        array_unshift($_SESSION['uploaded_files'], $record);
        $_SESSION['uploaded_files'] = array_slice($_SESSION['uploaded_files'], 0, 15);

        addActivityLog('UPLOAD', 'success', "Đã nhận tệp '{$safeName}' ({$sizeText})");

        return [
            'ok'      => true,
            'status'  => 'success',
            'message' => "Tải lên thành công: {$safeName} ({$sizeText})",
            'file'    => $record,
        ];
    }
}

