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
     //   debuguear($puntos);
        return $puntos['PUNTOS'];
       
    }
    public static function borrarPuntos($id_user) {
    
        $query = "DELETE FROM " . static::$tabla . " WHERE id_user = {$id_user}";
        self::$db->query($query);
        $query = "ALTER TABLE " . static::$tabla . " AUTO_INCREMENT = 1";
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
}