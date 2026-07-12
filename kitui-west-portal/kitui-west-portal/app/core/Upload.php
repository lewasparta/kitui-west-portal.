<?php
declare(strict_types=1);

final class Upload
{
    /**
     * Validates and stores an uploaded file. Returns web-relative path or null.
     * @param string[] $allowedExt
     */
    public static function store(string $inputName, string $subDir, array $allowedExt): ?string
    {
        if (empty($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) return null;
        $f = $_FILES[$inputName];
        if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (error ' . $f['error'] . ').');
        if ($f['size'] > MAX_UPLOAD_BYTES) throw new RuntimeException('File exceeds the 10 MB limit.');

        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) throw new RuntimeException('File type .' . $ext . ' is not allowed.');

        // MIME validation
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($f['tmp_name']);
        $allowedMimes = [
            'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'webp' => ['image/webp'],
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword'], 'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'xls' => ['application/vnd.ms-excel'], 'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
            'csv' => ['text/csv', 'text/plain', 'application/csv'],
        ];
        if (isset($allowedMimes[$ext]) && !in_array($mime, $allowedMimes[$ext], true)) {
            throw new RuntimeException('File content does not match its extension.');
        }

        $dir = UPLOAD_DIR . '/' . $subDir;
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        $name = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
            throw new RuntimeException('Could not save the uploaded file.');
        }
        return 'uploads/' . $subDir . '/' . $name;
    }
}
