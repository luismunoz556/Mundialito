<?php

declare(strict_types=1);

namespace LuisMunoz\Mundialito\Service;

use LuisMunoz\Mundialito\Config\FootballData;
use RuntimeException;


final class FootballDataClient
{
    private string $cacheDir;

    public function __construct(?string $cacheDir = null)
    {
        $this->cacheDir = $cacheDir ?? dirname(__DIR__, 2) . '/storage/cache/football-data';
    }

    /**
     * @param  string  $path  Ruta relativa a la v4, p. ej. "teams/5/matches"
     * @param  array<string, string|int|float|bool>  $query  Parámetros de consulta opcionales
     * @return array<string, mixed>
     */
    public function get(string $path, array $query = []): array
    {
        if (!FootballData::isConfigured()) {
            throw new RuntimeException('Configura FOOTBALL_DATA_TOKEN en includes/.env');
        }

        $path = '/' . ltrim($path, '/');
        $url = FootballData::baseUrl() . $path;
        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        $cached = $this->readCache($url);
        if ($cached !== null) {
            return $cached;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", [
                    'X-Auth-Token: ' . FootballData::token(),
                    'User-Agent: ' . FootballData::userAgent(),
                    'Accept: application/json',
                ]),
                'timeout' => 20,
            ],
        ]);

        $raw = @file_get_contents($url, false, $context);
        if ($raw === false) {
            throw new RuntimeException('No se pudo conectar con football-data.org.');
        }

        $status = $this->statusFromHeaders($http_response_header ?? []);
        if ($status >= 400) {
            throw new RuntimeException(
                'football-data.org respondió HTTP ' . $status . ': ' . mb_substr($raw, 0, 300)
            );
        }

        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new RuntimeException('Respuesta JSON inválida de football-data.org.', 0, $e);
        }

        if (!is_array($data)) {
            throw new RuntimeException('Respuesta inesperada de football-data.org.');
        }

        $this->writeCache($url, $raw);

        return $data;
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function statusFromHeaders(array $headers): int
    {
        $first = $headers[0] ?? '';
        if (preg_match('#HTTP/\S+\s+(\d{3})#', $first, $m)) {
            return (int) $m[1];
        }

        return 0;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function readCache(string $url): ?array
    {
        $file = $this->cacheFile($url);
        if (!is_readable($file)) {
            return null;
        }

        $age = time() - (int) filemtime($file);
        if ($age >= FootballData::cacheTtlSeconds()) {
            return null;
        }

        $raw = file_get_contents($file);
        if ($raw === false || $raw === '') {
            return null;
        }

        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        return is_array($data) ? $data : null;
    }

    private function writeCache(string $url, string $raw): void
    {
        if (!is_dir($this->cacheDir)) {
            if (!@mkdir($this->cacheDir, 0775, true) && !is_dir($this->cacheDir)) {
                return;
            }
        }

        $file = $this->cacheFile($url);
        @file_put_contents($file, $raw);
    }

    private function cacheFile(string $url): string
    {
        return $this->cacheDir . '/' . hash('sha256', $url) . '.json';
    }
}
