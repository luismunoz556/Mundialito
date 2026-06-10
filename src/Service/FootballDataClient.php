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
     * @param  string  $path  Ruta relativa a la v4, p. ej. "competitions/WC/matches"
     * @param  array<string, string|int|float|bool|null>  $query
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

        [$status, $raw, $error] = $this->request($url);

        if ($raw === false || $raw === '') {
            throw new RuntimeException(
                'No se pudo conectar con football-data.org.' . ($error !== '' ? ' ' . $error : '')
            );
        }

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
     * @return array<string, mixed>
     */
    public function worldCupMatches(): array
    {
        return $this->get('competitions/WC/matches');
    }

    public function worldCupMatchesforIdMatch(int $idMatch): array
    {
        return $this->get('matches/' . $idMatch);
    }

    /**
     * @return array{0: int, 1: string|false, 2: string}
     */
    private function request(string $url): array
    {
        if (function_exists('curl_init')) {
            return $this->requestWithCurl($url);
        }

        return $this->requestWithStream($url);
    }

    /**
     * @return array{0: int, 1: string|false, 2: string}
     */
    private function requestWithCurl(string $url): array
    {
        $headers = [
            'X-Auth-Token: ' . FootballData::token(),
            'Accept: application/json',
        ];

        $ch = curl_init($url);
        if ($ch === false) {
            return [0, false, 'No se pudo iniciar cURL.'];
        }

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => true,
        ];

        if (FootballData::sslVerify()) {
            $options[CURLOPT_SSL_VERIFYPEER] = true;
            $options[CURLOPT_SSL_VERIFYHOST] = 2;
            $caBundle = FootballData::caBundle();
            if ($caBundle !== '') {
                $options[CURLOPT_CAINFO] = $caBundle;
            }
        } else {
            $options[CURLOPT_SSL_VERIFYPEER] = false;
            $options[CURLOPT_SSL_VERIFYHOST] = 0;
        }

        curl_setopt_array($ch, $options);

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        return [$status, is_string($raw) ? $raw : false, $error];
    }

    /**
     * @return array{0: int, 1: string|false, 2: string}
     */
    private function requestWithStream(string $url): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", [
                    'X-Auth-Token: ' . FootballData::token(),
                    'Accept: application/json',
                ]),
                'timeout' => 20,
            ],
            'ssl' => [
                'verify_peer' => FootballData::sslVerify(),
                'verify_peer_name' => FootballData::sslVerify(),
            ],
        ]);

        $raw = @file_get_contents($url, false, $context);

        return [$this->statusFromHeaders($http_response_header ?? []), $raw, ''];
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
