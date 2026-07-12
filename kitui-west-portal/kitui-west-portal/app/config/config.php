<?php
declare(strict_types=1);

/* ===== Kitui West Portal Configuration ===== */
define('DB_HOST', 'localhost');
define('DB_NAME', 'kitui_west_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', '/kitui-west-portal/public'); // adjust to your deployment
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', dirname(__DIR__, 2) . '/public');
define('UPLOAD_DIR', PUBLIC_ROOT . '/uploads');
define('BACKUP_DIR', dirname(__DIR__, 2) . '/storage/backups');

define('MAX_UPLOAD_BYTES', 10 * 1024 * 1024); // 10 MB
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);
define('ALLOWED_DOC_EXT', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv']);

define('SESSION_NAME', 'kwportal_session');
