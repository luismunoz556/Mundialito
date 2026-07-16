<?php

namespace Model;

class Matches extends ActiveRecord {
    protected static $tabla = 'matches';
    protected static $columnasDB = ['id', 'id_eqL', 'id_eqV', 'mar_Lo', 'mar_V', 'jornada', 'hra_partido','libera','api'];
    public $id;
    public $id_eqL;
    public $id_eqV;
    public $mar_Lo;
    public $mar_V;
    public $jornada;
    public $hra_partido;
    public $libera;
    public $partidos;
    public $api;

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
        $this->api = $args['api'] ?? null;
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

    public static function whereJornada($jornada) {
        $query = "SELECT * FROM matches WHERE jornada = '{$jornada}' AND libera = 1 ORDER BY id DESC";
        return self::consultarSQL($query);
    }

    public static function partidosLiberados(): array
    {
        $query = "SELECT * FROM matches WHERE COALESCE(libera, 0) = 1
            ORDER BY CAST(jornada AS UNSIGNED), jornada, hra_partido, id";
        return self::consultarSQL($query);
    }

    public static function conResultadoOficial(): array
    {
        $query = "SELECT * FROM matches
            WHERE mar_Lo IS NOT NULL AND mar_V IS NOT NULL
            ORDER BY CAST(jornada AS UNSIGNED), jornada, hra_partido, id";
        return self::consultarSQL($query);
    }

    
    private static function zonaHorariaColombia(): \DateTimeZone
    {
        return new \DateTimeZone('America/Bogota');
    }

    public function limiteEdicionPronostico(): ?\DateTimeImmutable
    {
        $raw = $this->hra_partido ?? null;
        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }
        try {
            $inicio = new \DateTimeImmutable(trim((string) $raw), self::zonaHorariaColombia());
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
        $ahora = $ahora ?? new \DateTimeImmutable('now', self::zonaHorariaColombia());
        return $ahora->getTimestamp() <= $limite->getTimestamp();
    }

    public static function jornadaDisponibleActual(): ?string
    {
        $ahora = new \DateTimeImmutable('now', self::zonaHorariaColombia());
        $jornadas = [];

        foreach (self::partidosLiberados() as $partido) {
            if ($partido->permiteEdicionPronostico($ahora)) {
                continue;
            }

            $jornada = trim((string) ($partido->jornada ?? ''));
            if ($jornada !== '') {
                $jornadas[$jornada] = true;
            }
        }

        if ($jornadas === []) {
            return null;
        }

        $lista = array_keys($jornadas);
        usort($lista, static function ($a, $b) {
            $cmp = (int) $b <=> (int) $a;
            return $cmp !== 0 ? $cmp : strcmp($b, $a);
        });

        return $lista[0];
    }

    private const MINUTOS_PRIMER_TIEMPO = 45;
    private const MINUTOS_DESCANSO = 14;
    private const MINUTOS_SEGUNDO_TIEMPO = 45;
    private const MINUTOS_TIEMPO_ANADIDO = 6;
    private const DURACION_PARTIDO_MINUTOS =
        self::MINUTOS_PRIMER_TIEMPO
        + self::MINUTOS_DESCANSO
        + self::MINUTOS_SEGUNDO_TIEMPO
        + self::MINUTOS_TIEMPO_ANADIDO;

    public static function PartidomasReciente(): ?self
    {
        $ahora = new \DateTimeImmutable('now', self::zonaHorariaColombia());
        $query = "SELECT * FROM matches
            WHERE api IS NOT NULL AND TRIM(api) <> ''
            ORDER BY hra_partido ASC";
        $partidos = self::consultarSQL($query);

        $proximo = null;

        foreach ($partidos as $partido) {
            $inicio = self::parsearHraPartido($partido->hra_partido);
            if ($inicio === null) {
                continue;
            }

            $finEstimado = $inicio->modify('+' . self::DURACION_PARTIDO_MINUTOS . ' minutes');

            if ($inicio <= $ahora && $ahora < $finEstimado) {
                return $partido;
            }

            if ($inicio > $ahora && $proximo === null) {
                $proximo = $partido;
            }
        }

        return $proximo;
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

    public static function jornadaFinal(){
        $query = "SELECT * FROM matches WHERE id = 104";
        $resultado = self::consultarSQL($query);
        return $resultado[0];
    }
}