<?php

namespace Model;


class MatchesPointsUser extends ActiveRecord
{
    protected static $tabla = 'matches_points_users';
    protected static $columnasDB = ['id', 'id_user', 'id_match', 'points'];

    public $id;
    public $id_user;
    public $id_match;
    public $points;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;    
        $this->id_user = $args['id_user'] ?? null;
        $this->id_match = $args['id_match'] ?? null;
        $this->points = $args['points'] ?? null;
    }

    public static function tieneResultadoOficial($partido): bool
    {
        if (!$partido) {
            return false;
        }

        $local = $partido->mar_Lo;
        $visitante = $partido->mar_V;

        return $local !== null && $local !== '' && $visitante !== null && $visitante !== '';
    }

    public static function calcularPuntosPronostico($partido, $pronostico): ?int
    {
        if (!self::tieneResultadoOficial($partido)) {
            return null;
        }

        $marLo = (int) $partido->mar_Lo;
        $marVi = (int) $partido->mar_V;
        $pronLo = (int) $pronostico->marcador_local;
        $pronVi = (int) $pronostico->marcador_visitante;

        $puntos = self::validarResultado($marLo, $marVi, $pronLo, $pronVi);
        if ($pronLo === $marLo && $pronVi === $marVi) {
            $puntos += 5;
        }

        return $puntos;
    }

    public static function validarResultado($marLocal, $marVisitante, $pronosticoLocal, $pronosticoVisitante) :int {
        $ganoLocal = $marLocal > $marVisitante;
        $ganoVisitante = $marVisitante > $marLocal;
        $empato = $marLocal == $marVisitante;
        //return 0;
        if ($ganoLocal) {
            if ($pronosticoLocal > $pronosticoVisitante) {
                return 5;
            }
        }
        elseif ($ganoVisitante) {
            if ($pronosticoVisitante > $pronosticoLocal) {
                return 5;
            }
        }
        elseif ($empato) {
            if ($pronosticoLocal == $pronosticoVisitante) {
                return 5;
            }
        }
        return 0;
    }

    public static function sumarPuntos($id_user) :int{
        $query = "SELECT SUM(points) PUNTOS FROM " . static::$tabla . " WHERE id_user = {$id_user}";
        $resultado = self::$db->query($query);
        $puntos = $resultado->fetch_assoc();
        if ($puntos['PUNTOS'] === null) {
            return 0;
        }
        else
        {
            return $puntos['PUNTOS'];
        }
    }
    public static function borrarPuntos($id_user) {
        $id_user = (int) $id_user;
        if ($id_user <= 0) {
            return;
        }
        $query = "DELETE FROM " . static::$tabla . " WHERE id_user = {$id_user}";
        self::$db->query($query);
    }

    public static function borrarTodos(): void
    {
        $query = "DELETE FROM " . static::$tabla;
        self::$db->query($query);
    }

    public static function findByUserAndMatches(int $userId, array $matchIds): array
    {
        $userId = (int) $userId;
        $matchIds = array_values(array_filter(array_map('intval', $matchIds), static function ($id) {
            return $id > 0;
        }));

        if ($userId <= 0 || empty($matchIds)) {
            return [];
        }

        $ids = implode(',', $matchIds);
        $query = "SELECT * FROM " . static::$tabla . " WHERE id_user = {$userId} AND id_match IN ({$ids})";
        return self::consultarSQL($query);
    }

    public static function estadisticasPorUsuarios(): array
    {
        $query = "SELECT 
                    mpu.id_user,
                    SUM(CASE WHEN mpu.points > 0 THEN 1 ELSE 0 END) AS aciertos,
                    COUNT(*) AS total
                  FROM " . static::$tabla . " mpu
                  GROUP BY mpu.id_user";

        $resultado = self::$db->query($query);
        $mapa = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $mapa[(int) $fila['id_user']] = [
                    'aciertos' => (int) $fila['aciertos'],
                    'total' => (int) $fila['total'],
                ];
            }
            $resultado->free();
        }

        return $mapa;
    }

    private static function ordenFechaPartido($partido): string
    {
        $jornada = str_pad((string) (int) ($partido->jornada ?? 0), 10, '0', STR_PAD_LEFT);
        $hora = (string) ($partido->hra_partido ?? '');

        return $jornada . '_' . $hora . '_' . str_pad((string) (int) ($partido->id ?? 0), 10, '0', STR_PAD_LEFT);
    }

    public static function calcularResumenEnVivoPorUsuarios(): array
    {
        $partidosPorId = [];
        foreach (Matches::conResultadoOficial() as $partido) {
            $partidosPorId[(int) $partido->id] = $partido;
        }

        if ($partidosPorId === []) {
            return [];
        }

        $pronosticos = MatchesUsers::porPartidos(array_keys($partidosPorId));
        $mapa = [];
        $ultimoPartidoPorUsuario = [];

        foreach ($pronosticos as $pronostico) {
            $idUser = (int) $pronostico->id_user;
            $idPartido = (int) $pronostico->id_match;
            $partido = $partidosPorId[$idPartido] ?? null;
            if (!$partido) {
                continue;
            }

            $puntos = self::calcularPuntosPronostico($partido, $pronostico);
            if ($puntos === null) {
                continue;
            }

            if (!isset($mapa[$idUser])) {
                $mapa[$idUser] = [
                    'puntos' => 0,
                    'aciertos' => 0,
                    'total' => 0,
                    'ultimo' => null,
                ];
            }

            $mapa[$idUser]['puntos'] += $puntos;
            $mapa[$idUser]['total']++;

            if ($puntos > 0) {
                $mapa[$idUser]['aciertos']++;
                $orden = self::ordenFechaPartido($partido);
                if (
                    !isset($ultimoPartidoPorUsuario[$idUser])
                    || $orden > $ultimoPartidoPorUsuario[$idUser]['orden']
                ) {
                    $ultimoPartidoPorUsuario[$idUser] = [
                        'orden' => $orden,
                        'partido' => $partido,
                        'puntos' => $puntos,
                    ];
                }
            }
        }

        if ($ultimoPartidoPorUsuario === []) {
            return $mapa;
        }

        $idsEquipos = [];
        foreach ($ultimoPartidoPorUsuario as $item) {
            $partido = $item['partido'];
            $idsEquipos[] = (int) $partido->id_eqL;
            $idsEquipos[] = (int) $partido->id_eqV;
        }

        $equiposPorId = [];
        foreach (Equipos::porIds(array_values(array_unique($idsEquipos))) as $equipo) {
            $equiposPorId[(int) $equipo->id] = $equipo;
        }

        foreach ($ultimoPartidoPorUsuario as $idUser => $item) {
            $partido = $item['partido'];
            $equipoLocal = $equiposPorId[(int) $partido->id_eqL] ?? null;
            $equipoVisitante = $equiposPorId[(int) $partido->id_eqV] ?? null;

            $mapa[$idUser]['ultimo'] = [
                'local' => $equipoLocal->nombre ?? 'Local',
                'visitante' => $equipoVisitante->nombre ?? 'Visitante',
                'mar_l' => (int) $partido->mar_Lo,
                'mar_v' => (int) $partido->mar_V,
                'puntos' => (int) $item['puntos'],
                'fecha' => $partido->hra_partido,
                'jornada' => $partido->jornada,
            ];
        }

        return $mapa;
    }

    public static function ultimosAciertosPorUsuarios(): array
    {
        $query = "SELECT 
                    mpu.id_user,
                    mpu.points AS puntos,
                    m.mar_Lo AS mar_l,
                    m.mar_V AS mar_v,
                    m.hra_partido AS fecha,
                    el.nombre AS nombre_local,
                    ev.nombre AS nombre_visitante
                  FROM " . static::$tabla . " mpu
                  INNER JOIN matches m ON m.id = mpu.id_match
                  INNER JOIN equipos el ON el.id = m.id_eqL
                  INNER JOIN equipos ev ON ev.id = m.id_eqV
                  WHERE mpu.points > 0
                  ORDER BY CAST(m.jornada AS UNSIGNED) DESC, m.jornada DESC, m.hra_partido DESC, mpu.id DESC";

        $resultado = self::$db->query($query);
        $mapa = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $idUser = (int) $fila['id_user'];
                if (isset($mapa[$idUser])) {
                    continue;
                }
                $mapa[$idUser] = [
                    'local' => $fila['nombre_local'],
                    'visitante' => $fila['nombre_visitante'],
                    'mar_l' => (int) $fila['mar_l'],
                    'mar_v' => (int) $fila['mar_v'],
                    'puntos' => (int) $fila['puntos'],
                    'fecha' => $fila['fecha'],
                ];
            }
            $resultado->free();
        }

        return $mapa;
    }
}