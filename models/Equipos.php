<?php

namespace Model;

class Equipos extends ActiveRecord {

    protected static $tabla = 'equipos';
    protected static $columnasDB = ['id', 'nombre', 'logo','id_api','id_group'];

    public $id;
    public $nombre;
    public $logo;
    public $id_api;
    public $id_group;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->logo = $args['logo'] ?? '';
        $this->id_api = $args['id_api'] ?? '';
        $this->id_group = $args['id_group'] ?? '';
    }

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

