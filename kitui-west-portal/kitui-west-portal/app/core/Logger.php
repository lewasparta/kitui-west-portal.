<?php
declare(strict_types=1);

final class Logger
{
    public static function log(string $action): void
    {
        try {
            $stmt = Database::get()->prepare('INSERT INTO activity_logs (admin_id, action, ip_address) VALUES (?, ?, ?)');
            $stmt->execute([Auth::id(), mb_substr($action, 0, 250), $_SERVER['REMOTE_ADDR'] ?? null]);
        } catch (Throwable $e) { /* never break the request because of logging */ }
    }
}
