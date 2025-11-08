<?php

declare(strict_types=1);

namespace SupplierIntegration\Utils;

use SupplierIntegration\Data\Options;

final class Logger
{
    private const LOG_FILE = 'supplier-integration.log';

    public static function log(string $message, array $context = []): void
    {
        if (! Options::get('enable_debug_logs', false)) {
            return;
        }

        $context = array_map(static function ($value) {
            if (is_array($value) || is_object($value)) {
                $value = wp_json_encode($value);
            }

            if (is_string($value) && strlen($value) > 128) {
                return substr($value, 0, 124) . '...';
            }

            return $value;
        }, $context);

        $line = sprintf('[%s] %s %s%s', gmdate('Y-m-d H:i:s'), strtoupper($_SERVER['REQUEST_METHOD'] ?? 'CLI'), $message, empty($context) ? '' : ' ' . wp_json_encode($context));

        $uploadDir = wp_upload_dir();
        $dir = trailingslashit($uploadDir['basedir']) . 'supplier-integration';
        wp_mkdir_p($dir);

        file_put_contents(trailingslashit($dir) . self::LOG_FILE, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    public static function read(int $limit = 200): array
    {
        $uploadDir = wp_upload_dir();
        $path = trailingslashit($uploadDir['basedir']) . 'supplier-integration/' . self::LOG_FILE;
        if (! file_exists($path)) {
            return [];
        }

        $lines = file($path);
        $lines = array_slice($lines, -1 * $limit);

        return array_map('trim', $lines);
    }

    public static function purge(): void
    {
        $uploadDir = wp_upload_dir();
        $path = trailingslashit($uploadDir['basedir']) . 'supplier-integration/' . self::LOG_FILE;
        if (file_exists($path)) {
            unlink($path);
        }
    }
}
