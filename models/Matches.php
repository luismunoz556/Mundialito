<?php

namespace Model;

class Matches extends ActiveRecord {
    protected static $tabla = 'matches';
    protected static $columnasDB = ['id', 'id_eqL', 'id_eqV', 'mar_Lo', 'mar_V', 'jornada', 'hra_partido','libera'];
    public $id;
    public $id_eqL;
    public $id_eqV;
    public $mar_Lo;
    public $mar_V;
    public $jornada;
    public $hra_partido;
    public $libera;
    /** Cantidad de partidos por jornada (solo en consultas agrupadas) */
    public $partidos;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->id_eqL = $args['id_eqL'] ?? null;
        $this->id_eqV = $args['id_eqV'] ?? null;
        $this->mar_Lo = $args['mar_Lo'] ?? null;
        $this->mar_V = $args['mar_V'] ?? null;
        $this->jornada = $args['jornada'] ?? null;
        $this->hra_partido = $args['hra_partido'] ?? null;
        $this->libera = $args['libera'] ?? null;
        $this->partidos = $args['partidos'] ?? null;
    }

    public static function agrupadoPorJornada() {
        $query = "SELECT jornada, MIN(COALESCE(libera, 0)) AS libera, COUNT(*) AS partidos
            FROM matches
            GROUP BY jornada
            ORDER BY CAST(jornada AS UNSIGNED), jornada";
        return self::consultarSQL($query);
    }

    public static function where($campo, $valor) {
        $query = "SELECT * FROM matches WHERE {$campo} = '{$valor}'";
        return self::consultarSQL($query);
    }

    /** Partidos con pronósticos liberados, ordenados por jornada y horario. */
    public static function partidosLiberados(): array
    {
        $query = "SELECT * FROM matches WHERE COALESCE(libera, 0) = 1
            ORDER BY CAST(jornada AS UNSIGNED), jornada, hra_partido, id";
        return self::consultarSQL($query);
    }

    
    public function limiteEdicionPronostico(): ?\DateTimeImmutable
    {
        $raw = $this->hra_partido ?? null;
        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }
        try {
            $inicio = new \DateTimeImmutable(trim((string) $raw));
        } catch (\Throwable $e) {
            return null;
        }
        return $inicio->modify('-1 hour');
    }

    public function permiteEdicionPronostico(?\DateTimeInterface $ahora = null): bool
    {
        $limite = $this->limiteEdicionPronostico();
        if ($limite === null) {
            return false;
        }
        $ahora = $ahora ?? new \DateTimeImmutable('now');
        return $ahora->getTimestamp() <= $limite->getTimestamp();
    }
}