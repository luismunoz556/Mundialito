<?php

namespace Model;

class Groups extends ActiveRecord {
    protected static $tabla = 'gruposc';
    protected static $columnasDB = ['id', 'name', 'description','id_equipo','points','position','gf','gc','gd'];
    public $id;
    public $name;
    public $description;
    public $id_equipo;
    public $points;
    public $position;
    public $gf;
    public $gc;
    public $gd;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->name = $args['name'] ?? '';
        $this->description = $args['description'] ?? '';
        $this->id_equipo = $args['id_equipo'] ?? '';
        $this->points = $args['points'] ?? '';
        $this->position = $args['position'] ?? '';
        $this->gf = $args['gf'] ?? '';
        $this->gc = $args['gc'] ?? '';
        $this->gd = $args['gd'] ?? '';
    }

    public static function porIdGrupo(int $idGrupo): array
    {
        $idGrupo = (int) $idGrupo;
        if ($idGrupo < 1) {
            return [];
        }
        $query = "SELECT * FROM " . static::$tabla
            . " WHERE id = {$idGrupo} ORDER BY position ASC, id_equipo ASC";
        return self::consultarSQL($query);
    }

    public static function idsGrupos(): array
    {
        $query = "SELECT DISTINCT id FROM " . static::$tabla . " ORDER BY id ASC";
        $resultado = self::$db->query($query);
        $ids = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ids[] = (int) $fila['id'];
        }
        $resultado->free();
        return $ids;
    }

    public static function letraDesdeId(int $idGrupo): string
    {
        $idGrupo = max(1, min(26, (int) $idGrupo));
        return chr(64 + $idGrupo);
    }

    public static function imagenGrupo(int $idGrupo): string
    {
        return 'Grupo' . self::letraDesdeId($idGrupo);
    }

    public static function datosParaVista(): array
    {
        $filas = self::all();
        if ($filas === []) {
            $ids = range(1, 12);
        } else {
            $ids = self::idsGrupos();
        }

        $idsEquipos = [];
        foreach ($filas as $fila) {
            $idEq = (int) ($fila->id_equipo ?? 0);
            if ($idEq > 0) {
                $idsEquipos[] = $idEq;
            }
        }
        $equiposPorId = [];
        foreach (Equipos::porIds($idsEquipos) as $equipo) {
            $equiposPorId[(int) $equipo->id] = $equipo;
        }

        $grupos = [];
        foreach ($ids as $idGrupo) {
            $idGrupo = (int) $idGrupo;
            $filasGrupo = array_values(array_filter(
                $filas,
                static fn($f) => (int) ($f->id ?? 0) === $idGrupo
            ));
            if ($filasGrupo === [] && $filas !== []) {
                continue;
            }
            if ($filasGrupo === []) {
                $filasGrupo = self::porIdGrupo($idGrupo);
            }

            $nombreGrupo = '';
            $filasTabla = [];
            foreach ($filasGrupo as $fila) {
                if ($nombreGrupo === '' && trim((string) ($fila->name ?? '')) !== '') {
                    $nombreGrupo = trim((string) $fila->name);
                }
                $idEq = (int) ($fila->id_equipo ?? 0);
                $equipo = $equiposPorId[$idEq] ?? null;
                $filasTabla[] = [
                    'equipo' => $equipo,
                    'nombre' => $equipo->nombre ?? ($fila->description ?? 'Equipo'),
                    'logo' => $equipo->logo ?? '',
                    'points' => (int) ($fila->points ?? 0),
                    'position' => (int) ($fila->position ?? 0),
                    'gf' => (int) ($fila->gf ?? 0),
                    'gc' => (int) ($fila->gc ?? 0),
                    'gd' => (int) ($fila->gd ?? 0),
                ];
            }

            usort($filasTabla, static function ($a, $b) {
                $posA = (int) ($a['position'] ?? 0);
                $posB = (int) ($b['position'] ?? 0);
                if ($posA > 0 && $posB > 0 && $posA !== $posB) {
                    return $posA <=> $posB;
                }
                if ($posA > 0) {
                    return -1;
                }
                if ($posB > 0) {
                    return 1;
                }
                return ($b['points'] ?? 0) <=> ($a['points'] ?? 0);
            });

            $letra = self::letraDesdeId($idGrupo);
            $grupos[$idGrupo] = [
                'id' => $idGrupo,
                'letra' => $letra,
                'nombre' => $nombreGrupo !== '' ? $nombreGrupo : "Grupo {$letra}",
                'imagen' => self::imagenGrupo($idGrupo),
                'filas' => $filasTabla,
            ];
        }

        ksort($grupos);
        return $grupos;
    }

    public static function findE($id, $eq)
    {
        $id = (int) $id;
        $eq = (int) $eq;
        $query = "SELECT * FROM " . static::$tabla . " WHERE id = {$id} AND id_equipo = {$eq}";
        $resultado = self::consultarSQL($query);
        return array_shift($resultado);
    }

   public static function actualizaGrupos($idGrupo,$idEquipo, $points, $position, $gf, $gc, $gd){

        $query = "UPDATE " . static::$tabla . " SET points = {$points}, position = {$position}, gf = {$gf}, gc = {$gc}, gd = {$gd} WHERE id = {$idGrupo} AND id_equipo = {$idEquipo}";
        
        return self::consultarSQL($query);

   }

   public static function recalcularPosiciones(int $idGrupo): void
    {
    $equipos = self::porIdGrupo($idGrupo);
    usort($equipos, static function ($a, $b) {
        if ($a->points !== $b->points) {
            return $b->points <=> $a->points;
        }
        if ($a->gd !== $b->gd) {
            return $b->gd <=> $a->gd;
        }
        return $b->gf <=> $a->gf;
    });
    $posicion = 1;
    foreach ($equipos as $equipo) {
        self::actualizaGruposP(
            $idGrupo,
            (int) $equipo->id_equipo,
            (int) $equipo->points,
            $posicion,
            (int) $equipo->gf,
            (int) $equipo->gc,
            (int) $equipo->gd
        );
        $posicion++;
    }
    }

public static function actualizaGruposP($idGrupo, $idEquipo, $points, $position, $gf, $gc, $gd)
    {
    $idGrupo  = (int) $idGrupo;
    $idEquipo = (int) $idEquipo;
    $points   = (int) $points;
    $position = (int) $position;
    $gf       = (int) $gf;
    $gc       = (int) $gc;
    $gd       = (int) $gd;
    $query = "UPDATE " . static::$tabla
        . " SET points = {$points}, position = {$position}, gf = {$gf}, gc = {$gc}, gd = {$gd}"
        . " WHERE id = {$idGrupo} AND id_equipo = {$idEquipo}";
    self::$db->query($query);
    }

  
   
}