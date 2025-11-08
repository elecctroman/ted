<?php

declare(strict_types=1);

namespace SupplierIntegration\Api;

use SupplierIntegration\Data\Options;
use SupplierIntegration\Utils\Logger;

final class Client
{
    public function request(string $method, string $url, array $args = [], array $headers = []): array
    {
        $timeout = (int) Options::get('timeout_seconds', 20);
        $args = wp_parse_args($args, [
            'method' => strtoupper($method),
            'timeout' => $timeout,
            'headers' => $headers,
        ]);

        $this->throttle();

        $attempts = 0;
        $maxRetry = max(0, (int) Options::get('max_retry', 3));
        do {
            $attempts++;
            $response = wp_remote_request($url, $args);

            if (! is_wp_error($response)) {
                break;
            }

            $delay = min(10, pow(2, $attempts)) + wp_rand(0, 1000) / 1000;
            sleep((int) $delay);
        } while ($attempts <= $maxRetry);

        if (is_wp_error($response)) {
            Logger::log('HTTP request failed', ['url' => $url, 'error' => $response->get_error_message()]);
            return [
                'success' => false,
                'error' => $response->get_error_message(),
                'data' => null,
            ];
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($code >= 200 && $code < 300) {
            return [
                'success' => true,
                'code' => $code,
                'data' => $data,
                'raw' => $body,
            ];
        }

        Logger::log('HTTP request error', ['url' => $url, 'code' => $code, 'body' => $body]);

        return [
            'success' => false,
            'code' => $code,
            'data' => $data,
            'raw' => $body,
        ];
    }

    private function throttle(): void
    {
        $limit = (int) Options::get('rate_limit_per_minute', 60);
        if ($limit <= 0) {
            return;
        }

        $key = 'supplier_integration_rate_' . gmdate('YmdHi');
        $count = (int) get_transient($key);
        if ($count >= $limit) {
            sleep(1);
            $this->throttle();
            return;
        }

        set_transient($key, $count + 1, MINUTE_IN_SECONDS);
    }
}
