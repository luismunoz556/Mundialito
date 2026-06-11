<?php

namespace Model;

class MatchesUsers extends ActiveRecord
{
    protected static $tabla = 'matches_users';
    protected static $columnasDB = ['id', 'id_user', 'id_match', 'marcador_local', 'marcador_visitante','fecha_creacion'];

    public $id;
    public $id_user;
    public $id_match;
    public $marcador_local;
    public $marcador_visitante;
    public $fecha_creacion;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->id_user = $args['id_user'] ?? null;
        $this->id_match = $args['id_match'] ?? null;
        $this->marcador_local = $args['marcador_local'] ?? null;
        $this->marcador_visitante = $args['marcador_visitante'] ?? null;
        $this->fecha_creacion = $args['fecha_creacion'] ?? null;
    }

    public static function findByUserAndMatch(int $userId, int $matchId): ?self
    {
        $userId = (int) $userId;
        $matchId = (int) $matchId;
        $query = "SELECT * FROM " . static::$tabla . " WHERE id_user = {$userId} AND id_match = {$matchId} LIMIT 1";
        $resultado = self::consultarSQL($query);
        $registro = array_shift($resultado);
        return $registro instanceof self ? $registro : null;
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

    public static function where($campo, $valor) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE {$campo} = '{$valor}'";
        return self::consultarSQL($query);
    }

    public static function porPartidos(array $matchIds): array
    {
        $matchIds = array_values(array_filter(array_map('intval', $matchIds), static function ($id) {
            return $id > 0;
        }));

        if ($matchIds === []) {
            return [];
        }

        $ids = implode(',', $matchIds);
        $query = "SELECT * FROM " . static::$tabla . " WHERE id_match IN ({$ids})";
        return self::consultarSQL($query);
    }
}
