<?php
declare(strict_types=1);

final class Setting extends Model
{
    protected string $table = 'settings';

    public static function get(string $key, string $default = ''): string
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            foreach (Database::get()->query('SELECT setting_key, setting_value FROM settings') as $row) {
                $cache[$row['setting_key']] = (string)$row['setting_value'];
            }
        }
        return $cache[$key] !== '' && isset($cache[$key]) ? $cache[$key] : ($cache[$key] ?? $default);
    }

    public static function set(string $key, string $value): void
    {
        $stmt = Database::get()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        $stmt->execute([$key, $value]);
    }
}
