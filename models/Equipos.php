<?php

namespace Model;

class Equipos extends ActiveRecord {

    protected static $tabla = 'equipos';
    protected static $columnasDB = ['id', 'nombre', 'logo'];

    public $id;
    public $nombre;
    public $logo;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->logo = $args['logo'] ?? '';
    }

    /** @return static[] */
    public static function porIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return [];
        }
        $in = implode(',', $ids);
        $query = "SELECT * FROM equipos WHERE id IN ({$in})";
        return self::consultarSQL($query);
    }
}

