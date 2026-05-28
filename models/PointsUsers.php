<?php

namespace Model;


class PointsUsers extends ActiveRecord
{
    protected static $tabla = 'points_users';
    protected static $columnasDB = ['id', 'id_user', 'points', 'position','ant_points'];

    public $id;
    public $id_user;
    public $points;
    public $position;
    public $ant_points;
    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->id_user = $args['id_user'] ?? null;
        $this->points = $args['points'] ?? null;
        $this->position = $args['position'] ?? null;
        $this->ant_points = $args['ant_points'] ?? null;
    }

    public static function tablaGeneral(): array
    {
        $query = "SELECT 
                    u.nombre,
                    COALESCE(pu.points, 0) AS puntos,
                    COALESCE(pu.position, 0) AS posicion,
                    COALESCE(pu.ant_points, 0) AS ant_points
                  FROM usuarios u
                  LEFT JOIN " . static::$tabla . " pu ON pu.id_user = u.id
                  ORDER BY 
                    CASE WHEN pu.position IS NULL THEN 1 ELSE 0 END,
                    pu.position ASC,
                    puntos DESC,
                    u.nombre ASC";
        $resultado = self::$db->query($query);
        $tabla = [];

        if (!$resultado) {
            return $tabla;
        }

        while ($fila = $resultado->fetch_assoc()) {
            $puntosActuales = (int) $fila['puntos'];
            $puntosAnteriores = (int) $fila['ant_points'];
            $movimiento = 'igual';
            if ($puntosActuales > $puntosAnteriores) {
                $movimiento = 'subio';
            } elseif ($puntosActuales < $puntosAnteriores) {
                $movimiento = 'bajo';
            }

            $tabla[] = [
                'nombre' => $fila['nombre'],
                'puntos' => $puntosActuales,
                'posicion' => (int) $fila['posicion'],
                'ant_points' => $puntosAnteriores,
                'movimiento' => $movimiento
            ];
        }
        $resultado->free();

        return $tabla;
    }
}