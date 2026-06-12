<?php

declare(strict_types=1);

namespace LuisMunoz\Mundialito\Config;

final class FootballData
{
    public static function isConfigured(): bool
    {
        return self::token() !== '';
    }

    public static function token(): string
    {
        $token = $_ENV['FOOTBALL_DATA_TOKEN'] ?? $_SERVER['FOOTBALL_DATA_TOKEN'] ?? '';
        if ($token === '') {
            $token = $_ENV['API_FOOTBALL_KEY'] ?? $_SERVER['API_FOOTBALL_KEY'] ?? '';
        }

        return trim((string) $token);
    }

    public static function baseUrl(): string
    {
        $url = trim((string) ($_ENV['FOOTBALL_DATA_BASE_URL'] ?? $_SERVER['FOOTBALL_DATA_BASE_URL'] ?? ''));

        if ($url === '') {
            $url = 'https://api.football-data.org/v4';
        }

        return rtrim($url, '/');
    }

    public static function userAgent(): string
    {
        return trim((string) (
            $_ENV['FOOTBALL_DATA_USER_AGENT'] ?? $_SERVER['FOOTBALL_DATA_USER_AGENT'] ?? 'Mundialito/1.0'
        ));
    }

    public static function cacheTtlSeconds(): int
    {
        $value = $_ENV['FOOTBALL_DATA_CACHE_TTL'] ?? $_SERVER['FOOTBALL_DATA_CACHE_TTL'] ?? 300;

        if ($value === '' || $value === null) {
            $value = $_ENV['API_FOOTBALL_CACHE_TTL'] ?? $_SERVER['API_FOOTBALL_CACHE_TTL'] ?? 300;
        }

        return max(60, (int) $value);
    }

    public static function sslVerify(): bool
    {
        $value = $_ENV['FOOTBALL_DATA_SSL_VERIFY'] ?? $_SERVER['FOOTBALL_DATA_SSL_VERIFY'] ?? 'true';

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function caBundle(): string
    {
        return trim((string) (
            $_ENV['FOOTBALL_DATA_CA_BUNDLE'] ?? $_SERVER['FOOTBALL_DATA_CA_BUNDLE'] ?? ''
        ));
    }

    public static function requestTimeoutSeconds(): int
    {
        $value = $_ENV['FOOTBALL_DATA_REQUEST_TIMEOUT'] ?? $_SERVER['FOOTBALL_DATA_REQUEST_TIMEOUT'] ?? 5;

        return max(2, min(20, (int) $value));
    }

    public static function apiMatchesLogEnabled(): bool
    {
        $value = $_ENV['API_MATCHES_LOG'] ?? $_SERVER['API_MATCHES_LOG'] ?? 'true';

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
