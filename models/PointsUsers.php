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
                  WHERE u.admin = 0 and u.aprobado = 1 and u.pago = 1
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

        $resumenVivo = MatchesPointsUser::calcularResumenEnVivoPorUsuarios();

        $posicionManual = 0;
        foreach ($filas as $idx => &$fila) {
            $posicionManual++;
            $idUser = (int) $fila['id_user'];
            $vivo = $resumenVivo[$idUser] ?? ['puntos' => 0, 'aciertos' => 0, 'total' => 0, 'ultimo' => null];
            $puntos = (int) $vivo['puntos'];
            $posicion = (int) $fila['posicion'];
            if ($posicion <= 0) {
                $posicion = $posicionManual;
            }
            $antPosition = (int) $fila['ant_position'];
            $posicionDb = $posicion;

            $aciertos = (int) $vivo['aciertos'];
            $total = (int) $vivo['total'];
            $efectividad = $total > 0 ? (int) round(($aciertos / $total) * 100) : 0;

            $fila = [
                'id_user' => $idUser,
                'nombre' => $fila['nombre'],
                'puntos' => $puntos,
                'posicion' => $posicion,
                'posicion_db' => $posicionDb,
                'ant_position' => $antPosition,
                'ant_points' => (int) $fila['ant_points'],
                'aciertos' => $aciertos,
                'total_pronosticos' => $total,
                'efectividad' => $efectividad,
                'actividad' => formatear_actividad_reciente($vivo['ultimo'] ?? null),
            ];
        }
        unset($fila);

        usort($filas, static function ($a, $b) {
            if ((int) $b['puntos'] !== (int) $a['puntos']) {
                return (int) $b['puntos'] <=> (int) $a['puntos'];
            }
            if ((int) $b['aciertos'] !== (int) $a['aciertos']) {
                return (int) $b['aciertos'] <=> (int) $a['aciertos'];
            }
            return strcmp($a['nombre'], $b['nombre']);
        });

        foreach ($filas as $idx => &$fila) {
            $nuevaPosicion = $idx + 1;
            $posicionDb = (int) ($fila['posicion_db'] ?? 0);
            $antPosition = (int) ($fila['ant_position'] ?? 0);

            if ($posicionDb > 0 && $posicionDb !== $nuevaPosicion) {
                $referencia = $posicionDb;
            } elseif ($antPosition > 0 && $antPosition !== $nuevaPosicion) {
                $referencia = $antPosition;
            } else {
                $referencia = $posicionDb > 0 ? $posicionDb : $antPosition;
            }

            $mov = etiqueta_movimiento_ranking($nuevaPosicion, $referencia);
            $fila['posicion'] = $nuevaPosicion;
            $fila['movimiento'] = $mov['tipo'];
            $fila['movimiento_texto'] = $mov['texto'];
            $fila['movimiento_corto'] = $mov['texto_corto'];
            $fila['delta_posicion'] = $mov['delta'];
        }
        unset($fila);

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

    public static function detalleJornadaUsuario(int $idUser): array
    {
        $jornada = Matches::jornadaDisponibleActual();
        if ($jornada === null) {
            return [
                'ok' => false,
                'mensaje' => 'No hay una jornada con plazo de pronósticos cerrado aún.',
            ];
        }

        $usuario = Usuario::find($idUser);
        if (!$usuario || (int) ($usuario->admin ?? 0) === 1) {
            return [
                'ok' => false,
                'mensaje' => 'Usuario no encontrado.',
            ];
        }

        $partidos = array_values(array_filter(
            Matches::whereJornada($jornada),
            static fn ($partido) => (int) ($partido->libera ?? 0) === 1
        ));

        if ($partidos === []) {
            return [
                'ok' => false,
                'mensaje' => 'La jornada disponible no tiene partidos liberados.',
                'jornada' => $jornada,
            ];
        }

        $idsPartidos = [];
        $idsEquipos = [];
        foreach ($partidos as $partido) {
            $idsPartidos[] = (int) $partido->id;
            $idsEquipos[] = (int) $partido->id_eqL;
            $idsEquipos[] = (int) $partido->id_eqV;
        }

        $equiposPorId = [];
        foreach (Equipos::porIds($idsEquipos) as $equipo) {
            $equiposPorId[(int) $equipo->id] = $equipo;
        }

        $pronosticosPorPartido = [];
        foreach (MatchesUsers::findByUserAndMatches($idUser, $idsPartidos) as $pronostico) {
            $pronosticosPorPartido[(int) $pronostico->id_match] = $pronostico;
        }

        $assetBase = app_asset_url();
        $partidosRespuesta = [];
        $totalPuntos = 0;
        $pronosticosDisponibles = false;
        $ahora = new \DateTimeImmutable('now', new \DateTimeZone('America/Bogota'));

        foreach ($partidos as $partido) {
            $idPartido = (int) $partido->id;
            $equipoLocal = $equiposPorId[(int) $partido->id_eqL] ?? null;
            $equipoVisitante = $equiposPorId[(int) $partido->id_eqV] ?? null;
            $pronostico = $pronosticosPorPartido[$idPartido] ?? null;
            $plazoCerrado = !$partido->permiteEdicionPronostico($ahora);
            $resultadoOficial = MatchesPointsUser::tieneResultadoOficial($partido);
            $puntos = null;

            if (!$plazoCerrado || $pronostico === null) {
                continue;
            }

            $pronosticosDisponibles = true;

            if ($resultadoOficial) {
                $puntos = MatchesPointsUser::calcularPuntosPronostico($partido, $pronostico);
                $totalPuntos += (int) $puntos;
            }

            $nombreLocal = $equipoLocal?->nombre ?? 'Local';
            $nombreVisitante = $equipoVisitante?->nombre ?? 'Visitante';

            $partidosRespuesta[] = [
                'id' => $idPartido,
                'local' => $nombreLocal,
                'visitante' => $nombreVisitante,
                'escudo_local' => url_escudo_seleccion(
                    $assetBase,
                    $nombreLocal,
                    $equipoLocal?->logo ?? null
                ),
                'escudo_visitante' => url_escudo_seleccion(
                    $assetBase,
                    $nombreVisitante,
                    $equipoVisitante?->logo ?? null
                ),
                'pronostico_local' => (int) $pronostico->marcador_local,
                'pronostico_visitante' => (int) $pronostico->marcador_visitante,
                'resultado_local' => $resultadoOficial ? (int) ($partido->mar_Lo ?? 0) : null,
                'resultado_visitante' => $resultadoOficial ? (int) ($partido->mar_V ?? 0) : null,
                'resultado_oficial' => $resultadoOficial,
                'plazo_cerrado' => true,
                'puntos' => $puntos,
                'fecha_digitacion' => formatear_fecha_digitacion($pronostico->fecha_creacion ?? null),
                'hora' => trim((string) ($partido->hra_partido ?? '')),
            ];
        }

        if (!$pronosticosDisponibles || $partidosRespuesta === []) {
            return [
                'ok' => false,
                'mensaje' => 'Este participante no tiene pronósticos visibles en la jornada.',
                'jornada' => $jornada,
            ];
        }

        return [
            'ok' => true,
            'jornada' => $jornada,
            'usuario' => [
                'id' => $idUser,
                'nombre' => $usuario->nombre ?? '',
            ],
            'partidos' => $partidosRespuesta,
            'total_puntos' => $totalPuntos,
        ];
    }

    public static function GanaPremio(){
        $query = "SELECT MAX(points) as points , id_user FROM " . static::$tabla . " GROUP BY id_user ORDER BY points DESC LIMIT 1";
        $resultado = self::$db->query($query);
        $fila = $resultado->fetch_assoc();
        return $fila;
       
    }
}
