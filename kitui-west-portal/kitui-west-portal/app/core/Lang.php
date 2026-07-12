<?php
declare(strict_types=1);

final class Lang
{
    private static array $strings = [];
    private static string $current = 'en';

    public static function init(): void
    {
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'sw'], true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }
        self::$current = $_SESSION['lang'] ?? 'en';
        $file = APP_ROOT . '/lang/' . self::$current . '.php';
        self::$strings = is_file($file) ? require $file : [];
    }

    public static function get(string $key): string
    {
        return self::$strings[$key] ?? $key;
    }

    public static function current(): string
    {
        return self::$current;
    }
}

function __t(string $key): string { return Lang::get($key); }
