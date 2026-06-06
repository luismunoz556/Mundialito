<?php

namespace Model;

class PointsUsers extends ActiveRecord
{
    protected static $tabla = 'points_users';
    protected static $columnasDB = ['id', 'id_user', 'points', 'position', 'ant_points', 'ant_position'];

    public $id;
    public $id_user;
    public $points;
    public $position;
    public $ant_points;
    public $ant_position;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->id_user = $args['id_user'] ?? null;
        $this->points = $args['points'] ?? null;
        $this->position = $args['position'] ?? null;
        $this->ant_points = $args['ant_points'] ?? null;
        $this->ant_position = $args['ant_position'] ?? null;
    }

    public static function tablaGeneral(): array
    {
        $query = "SELECT 
                    u.id AS id_user,
                    u.nombre,
                    COALESCE(pu.points, 0) AS puntos,
                    COALESCE(pu.position, 0) AS posicion,
                    COALESCE(pu.ant_points, 0) AS ant_points,
                    COALESCE(pu.ant_position, 0) AS ant_position
                  FROM usuarios u
                  LEFT JOIN " . static::$tabla . " pu ON pu.id_user = u.id
                  WHERE u.admin = 0
                  ORDER BY 
                    CASE WHEN COALESCE(pu.points, 0) = 0 AND COALESCE(pu.position, 0) = 0 THEN 1 ELSE 0 END,
                    COALESCE(pu.position, 9999) ASC,
                    puntos DESC,
                    u.nombre ASC";

        $resultado = self::$db->query($query);
        $filas = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $filas[] = $fila;
            }
            $resultado->free();
        }

        $stats = MatchesPointsUser::estadisticasPorUsuarios();
        $ultimos = MatchesPointsUser::ultimosAciertosPorUsuarios();

        $posicionManual = 0;
        foreach ($filas as $idx => &$fila) {
            $posicionManual++;
            $idUser = (int) $fila['id_user'];
            $puntos = (int) $fila['puntos'];
            $posicion = (int) $fila['posicion'];
            if ($posicion <= 0) {
                $posicion = $posicionManual;
            }
            $antPosition = (int) $fila['ant_position'];

            $mov = etiqueta_movimiento_ranking($posicion, $antPosition);
            $userStats = $stats[$idUser] ?? ['aciertos' => 0, 'total' => 0];
            $aciertos = (int) $userStats['aciertos'];
            $total = (int) $userStats['total'];
            $efectividad = $total > 0 ? (int) round(($aciertos / $total) * 100) : 0;

            $fila = [
                'id_user' => $idUser,
                'nombre' => $fila['nombre'],
                'puntos' => $puntos,
                'posicion' => $posicion,
                'ant_position' => $antPosition,
                'ant_points' => (int) $fila['ant_points'],
                'movimiento' => $mov['tipo'],
                'movimiento_texto' => $mov['texto'],
                'movimiento_corto' => $mov['texto_corto'],
                'delta_posicion' => $mov['delta'],
                'aciertos' => $aciertos,
                'total_pronosticos' => $total,
                'efectividad' => $efectividad,
                'actividad' => formatear_actividad_reciente($ultimos[$idUser] ?? null),
            ];
        }
        unset($fila);

        usort($filas, static function ($a, $b) {
            $posA = (int) $a['posicion'];
            $posB = (int) $b['posicion'];
            if ($posA > 0 && $posB > 0 && $posA !== $posB) {
                return $posA <=> $posB;
            }
            if ((int) $b['puntos'] !== (int) $a['puntos']) {
                return (int) $b['puntos'] <=> (int) $a['puntos'];
            }
            return strcmp($a['nombre'], $b['nombre']);
        });

        $puntosLider = 0;
        foreach ($filas as $fila) {
            if ((int) $fila['puntos'] > $puntosLider) {
                $puntosLider = (int) $fila['puntos'];
            }
        }

        foreach ($filas as &$fila) {
            $puntos = (int) $fila['puntos'];
            $fila['diff_lider'] = max(0, $puntosLider - $puntos);
            $fila['progreso_lider'] = $puntosLider > 0
                ? (int) min(100, round(($puntos / $puntosLider) * 100))
                : 0;
        }
        unset($fila);

        return $filas;
    }
}
