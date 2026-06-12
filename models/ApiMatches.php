<?php

namespace Model;

use LuisMunoz\Mundialito\Config\FootballData;
use LuisMunoz\Mundialito\Service\FootballDataClient;

class ApiMatches extends ActiveRecord {
    protected static $tabla = 'api_matches';
    protected static $columnasDB = ['id', 'id_match', 'api', 'response', 'fecha_creacion', 'fecha_actualizacion', 'estado'];
    public $id;
    public $id_match;
    public $api;
    public $response;
    public $fecha_creacion;
    public $fecha_actualizacion;
    public $estado;

    private const MINUTOS_ACTUALIZACION_MEDIO_TIEMPO = 50;
    private const MINUTOS_ACTUALIZACION_TIEMPO_FINAL = 70;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->id_match = $args['id_match'] ?? null;
        $this->api = $args['api'] ?? null;
        $this->response = $args['response'] ?? null;
        $this->fecha_creacion = $args['fecha_creacion'] ?? null;
        $this->fecha_actualizacion = $args['fecha_actualizacion'] ?? null;
        $this->estado = $args['estado'] ?? null;
    }


    public static function buscarPorIdApi(int $idApi, Matches $partido): ?array
    {
        $inicioTotal = microtime(true);
        $idMatch = (int) ($partido->id ?? 0);
        $registro = self::registroPorIdApi($idApi);
        $ahora = new \DateTimeImmutable('now', self::zonaHorariaColombia());

        if ($registro !== null && !self::debeConsultarApi($registro, $partido, $ahora)) {
            $datos = self::decodificarResponse($registro->response);
            if ($datos !== null) {
                self::logEvento('origen=cache_db', $idApi, $idMatch, $inicioTotal, [
                    'motivo' => 'vigente_en_api_matches',
                ]);
                return $datos;
            }

            self::logEvento('origen=cache_db_invalida', $idApi, $idMatch, $inicioTotal, [
                'motivo' => 'json_invalido_en_api_matches',
            ]);
        } elseif ($registro === null) {
            self::logEvento('decision=consultar_api', $idApi, $idMatch, $inicioTotal, [
                'motivo' => 'sin_registro_en_api_matches',
            ]);
        } else {
            self::logEvento('decision=consultar_api', $idApi, $idMatch, $inicioTotal, [
                'motivo' => 'reglas_actualizacion',
            ]);
        }

        try {
            $inicioApi = microtime(true);
            $client = new FootballDataClient(
                null,
                FootballData::requestTimeoutSeconds()
            );
            $datos = $client->worldCupMatchesforIdMatch($idApi);
            self::logEvento('origen=api_externa', $idApi, $idMatch, $inicioApi, [
                'ok' => '1',
            ]);
            self::guardarDatosApi($registro, $idApi, $partido, $datos, $ahora);
            self::logEvento('origen=api_externa_guardada', $idApi, $idMatch, $inicioTotal, [
                'ok' => '1',
            ]);
            return $datos;
        } catch (\Throwable $e) {
            self::logEvento('origen=api_externa_fallo', $idApi, $idMatch, $inicioTotal, [
                'ok' => '0',
                'error' => $e->getMessage(),
            ]);

            if ($registro !== null) {
                $datos = self::decodificarResponse($registro->response);
                if ($datos !== null) {
                    self::logEvento('origen=cache_db_stale', $idApi, $idMatch, $inicioTotal, [
                        'motivo' => 'fallback_por_fallo_api',
                    ]);
                    return $datos;
                }
            }

            return null;
        }
    }

    private static function registroPorIdApi(int $idApi): ?self
    {
        $query = "SELECT * FROM " . static::$tabla . " WHERE api = {$idApi} LIMIT 1";
        $resultado = self::consultarSQL($query);
        return $resultado[0] ?? null;
    }

    private static function guardarDatosApi(
        ?self $registro,
        int $idApi,
        Matches $partido,
        array $datos,
        \DateTimeImmutable $ahora
    ): void {
        $json = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $fecha = $ahora->format('Y-m-d H:i:s');
        if ($registro === null) {
            $registro = new self([
                'id_match' => $partido->id,
                'api' => $idApi,
                'response' => $json,
                'estado' => 1,
                'fecha_creacion' => $fecha,
                'fecha_actualizacion' => $fecha,
            ]);
        } else {
            $registro->response = $json;
            $registro->fecha_actualizacion = $fecha;
            if (empty($registro->id_match)) {
                $registro->id_match = $partido->id;
            }
        }
        $registro->guardar();
    }

    private static function debeConsultarApi(self $registro, Matches $partido, \DateTimeImmutable $ahora): bool
    {
        $datos = self::decodificarResponse($registro->response);
        if ($datos === null) {
            return true;
        }

        $inicioPartido = self::parsearHraPartido($partido->hra_partido);
        if ($inicioPartido === null) {
            return false;
        }

        $minutosDesdeInicio = ($ahora->getTimestamp() - $inicioPartido->getTimestamp()) / 60;

        if (
            self::faseMarcadorIncompleta($datos, 'halfTime')
            && $minutosDesdeInicio >= self::MINUTOS_ACTUALIZACION_MEDIO_TIEMPO
        ) {
            return true;
        }

        if (!self::faseMarcadorIncompleta($datos, 'fullTime')) {
            return false;
        }

        $ultimaActualizacion = self::parsearFecha($registro->fecha_actualizacion);
        if ($ultimaActualizacion === null) {
            return false;
        }
        $minutosDesdeActualizacion = ($ahora->getTimestamp() - $ultimaActualizacion->getTimestamp()) / 60;
        return $minutosDesdeActualizacion >= self::MINUTOS_ACTUALIZACION_TIEMPO_FINAL;
    }

    private static function faseMarcadorIncompleta(?array $datos, string $fase): bool
    {
        if ($datos === null) {
            return true;
        }

        $score = $datos['score'] ?? null;
        if (!is_array($score)) {
            return true;
        }

        $faseData = $score[$fase] ?? null;
        if (!is_array($faseData)) {
            return true;
        }
        return $faseData['home'] === null || $faseData['away'] === null;
    }


    private static function decodificarResponse(?string $response): ?array
    {
        if ($response === null || trim($response) === '') {
            return null;
        }

        try {
            $datos = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        return is_array($datos) ? $datos : null;
    }

    private static function parsearHraPartido(?string $hraPartido): ?\DateTimeImmutable
    {
        if ($hraPartido === null || trim($hraPartido) === '') {
            return null;
        }
        try {
            return new \DateTimeImmutable(trim($hraPartido), self::zonaHorariaColombia());
        } catch (\Throwable) {
            return null;
        }
    }

    private static function parsearFecha(?string $fecha): ?\DateTimeImmutable
    {
        if ($fecha === null || trim($fecha) === '') {
            return null;
        }

        try {
            return new \DateTimeImmutable(trim($fecha), self::zonaHorariaColombia());
        } catch (\Throwable) {
            return null;
        }
    }

    private static function zonaHorariaColombia(): \DateTimeZone
    {
        return new \DateTimeZone('America/Bogota');
    }

   
    private static function logEvento(
        string $evento,
        int $idApi,
        int $idMatch,
        float $inicio,
        array $contexto = []
    ): void {
        if (!FootballData::apiMatchesLogEnabled()) {
            return;
        }

        $duracionMs = (int) round((microtime(true) - $inicio) * 1000);
        $partes = [
            date('Y-m-d H:i:s'),
            $evento,
            'id_api=' . $idApi,
            'id_match=' . $idMatch,
            'duracion_ms=' . $duracionMs,
        ];

        foreach ($contexto as $clave => $valor) {
            $partes[] = $clave . '=' . str_replace(["\r", "\n"], ' ', (string) $valor);
        }

        $dir = dirname(__DIR__) . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        @file_put_contents($dir . '/api_matches.log', implode(' ', $partes) . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

}

