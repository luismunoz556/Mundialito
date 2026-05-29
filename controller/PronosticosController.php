<?php

namespace Controller;

use MVC\Router;
use Model\Equipos;
use Model\Groups;
use Model\Matches;
use Model\MatchesUsers;
use Model\MatchesPointsUser;
use Model\Usuario;
use Model\PointsUsers;

class PronosticosController {
    public static function index(Router $router) {
        $jornadas = Matches::agrupadoPorJornada();
        if (empty($_SESSION['id'])) {
            header('Location: /login');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['admin'])) {
                header('Location: /pronosticos');
                return;
            }

            $formAccion = $_POST['form_accion'] ?? 'jornadas';

            if ($formAccion === 'usuarios') {
                self::guardarGestionUsuarios();
                header('Location: /pronosticos?usuarios=1');
                return;
            }

            $marcadas = isset($_POST['liberar_jornada']) ? (array) $_POST['liberar_jornada'] : [];
            $marcadas = array_map('strval', $marcadas);
            $todasJornadas = isset($_POST['jornadas']) ? (array) $_POST['jornadas'] : [];

            foreach ($todasJornadas as $jornada) {
                $jornadaKey = trim((string) $jornada);
                if ($jornadaKey === '') {
                    continue;
                }
                $liberar = in_array($jornadaKey, $marcadas, true) ? 1 : 0;
                $partidos = Matches::where('jornada', $jornadaKey);
                foreach ($partidos as $partido) {
                    $partido->libera = $liberar;
                    $partido->guardar();
                }
            }
            header('Location: /pronosticos?jornadas=1');
            return;
        }

        $router->render('Pronosticos/index', [
            'jornadas' => $jornadas,
            'grupos' => Groups::datosParaVista(),
            'bolsaPremio' => Usuario::estadisticasBolsaPremio(),
            'usuariosInscritos' => !empty($_SESSION['admin']) ? Usuario::inscritos() : [],
            'marcadoresActualizados' => isset($_GET['actualizado']) && $_GET['actualizado'] === '1',
            'usuariosGuardados' => isset($_GET['usuarios']) && $_GET['usuarios'] === '1',
            'jornadasGuardadas' => isset($_GET['jornadas']) && $_GET['jornadas'] === '1',
        ], 'layaout_home');
    }

    private static function guardarGestionUsuarios(): void
    {
        $ids = isset($_POST['usuarios_ids']) ? (array) $_POST['usuarios_ids'] : [];
        $aprobados = isset($_POST['usuario_aprobado']) ? array_map('intval', (array) $_POST['usuario_aprobado']) : [];
        $pagos = isset($_POST['usuario_pago']) ? array_map('intval', (array) $_POST['usuario_pago']) : [];
        $montos = isset($_POST['usuario_monto']) ? array_map('floatval', (array) $_POST['usuario_monto']) : [];


        foreach ($ids as $idRaw) {
            $id = (int) $idRaw;
            if ($id <= 0) {
                continue;
            }
            $usuario = Usuario::find($id);
            if (!$usuario || (int) ($usuario->admin ?? 0) === 1) {
                continue;
            }
            $usuario->aprobado = in_array($id, $aprobados, true) ? 1 : 0;
            $usuario->pago = in_array($id, $pagos, true) ? 1 : 0;
            $usuario->monto = $montos[$id] ?? 0;
            $usuario->guardar();
        }
    }

    public static function registro_pronosticos(Router $router) {
        if (empty($_SESSION['id'])) {
            header('Location: /login');
            return;
        }

        $usuario = Usuario::find($_SESSION['id']);

        $partidos = Matches::partidosLiberados();
        $idsEquipos = [];
        $idsPartidos = [];
        foreach ($partidos as $p) {
            if (!empty($p->id)) {
                $idsPartidos[] = (int) $p->id;
            }
            if (!empty($p->id_eqL)) {
                $idsEquipos[] = (int) $p->id_eqL;
            }
            if (!empty($p->id_eqV)) {
                $idsEquipos[] = (int) $p->id_eqV;
            }
        }
        $equiposPorId = [];
        foreach (Equipos::porIds($idsEquipos) as $eq) {
            $equiposPorId[(int) $eq->id] = $eq;
        }
        $pronosticosPorPartido = [];
        foreach (MatchesUsers::findByUserAndMatches((int) $_SESSION['id'], $idsPartidos) as $pronostico) {
            $pronosticosPorPartido[(int) $pronostico->id_match] = $pronostico;
        }
        $puntosPorPartido = [];
        foreach (MatchesPointsUser::findByUserAndMatches((int) $_SESSION['id'], $idsPartidos) as $puntoPartido) {
            $puntosPorPartido[(int) $puntoPartido->id_match] = (int) ($puntoPartido->points ?? 0);
        }

        $router->render('Pronosticos/registros', [
            'partidos' => $partidos,
            'equiposPorId' => $equiposPorId,
            'pronosticosPorPartido' => $pronosticosPorPartido,
            'puntosPorPartido' => $puntosPorPartido,
            'usuario' => $usuario,
        ], 'layaout_home');
    }

    public static function guardar_pronostico(Router $router) {
        header('Content-Type: application/json; charset=UTF-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'M?todo no permitido'
            ]);
            return;
        }

        if (empty($_SESSION['id'])) {
            http_response_code(401);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Sesi?n no v?lida'
            ]);
            return;
        }

        $rawBody = file_get_contents('php://input');
        $payload = json_decode($rawBody ?? '', true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }

        $partidoId = isset($payload['partidoId']) ? (int) $payload['partidoId'] : 0;
        $usuarioPayload = isset($payload['usuarioId']) ? (int) $payload['usuarioId'] : 0;
        $usuarioSesion = (int) $_SESSION['id'];
        $marcadorLocal = isset($payload['marcadorLocal']) ? (int) $payload['marcadorLocal'] : -1;
        $marcadorVisitante = isset($payload['marcadorVisitante']) ? (int) $payload['marcadorVisitante'] : -1;

        if ($partidoId <= 0 || $marcadorLocal < 0 || $marcadorVisitante < 0) {
            http_response_code(422);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Datos del pron?stico inv?lidos'
            ]);
            return;
        }

        if ($usuarioPayload > 0 && $usuarioPayload !== $usuarioSesion) {
            http_response_code(403);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Usuario inv?lido'
            ]);
            return;
        }

        $partido = Matches::find($partidoId);
        if (!$partido || (int) ($partido->libera ?? 0) !== 1) {
            http_response_code(404);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Partido no disponible para pron?sticos'
            ]);
            return;
        }

        if (!$partido->permiteEdicionPronostico()) {
            $limite = $partido->limiteEdicionPronostico();
            $detalle = $limite ? $limite->format('d/m/Y H:i') : '';
            http_response_code(403);
            echo json_encode([
                'ok' => false,
                'mensaje' => $detalle !== ''
                    ? "El plazo para registrar o editar este pron?stico cerr? el {$detalle} (1 h antes del partido)."
                    : 'No se pudo validar el horario del partido para este pron?stico.'
            ]);
            return;
        }

        $pronostico = MatchesUsers::findByUserAndMatch($usuarioSesion, $partidoId);
        if (!$pronostico) {
            $pronostico = new MatchesUsers([
                'id_user' => $usuarioSesion,
                'id_match' => $partidoId,
            ]);
        }

        $pronostico->marcador_local = $marcadorLocal;
        $pronostico->marcador_visitante = $marcadorVisitante;
        $pronostico->fecha_creacion = date('Y-m-d H:i:s');
        $resultado = $pronostico->guardar();

        $ok = is_array($resultado) ? (bool) ($resultado['resultado'] ?? false) : (bool) $resultado;
        if (!$ok) {
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'No se pudo guardar el pron?stico'
            ]);
            return;
        }

        echo json_encode([
            'ok' => true,
            'mensaje' => 'Pron?stico guardado correctamente',
            'data' => [
                'id_partido' => $partidoId,
                'id_usuario' => $usuarioSesion,
                'marcador_local' => $marcadorLocal,
                'marcador_visitante' => $marcadorVisitante
            ]
        ]);
    }

    public static function tabla_puntos(Router $router) {
        if (empty($_SESSION['id'])) {
            header('Location: /login');
            return;
        }

        $participantes = PointsUsers::tablaGeneral();

        $router->render('Pronosticos/tablaPuntos', [
            'participantes' => $participantes
        ], 'layaout_home');
    }

    public static function marcar_resultados(Router $router) {
        if (empty($_SESSION['id'])) {
            header('Location: /login');
            return;
        }

        if (empty($_SESSION['admin'])) {
            header('Location: /registro_pronosticos');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultados = isset($_POST['resultado']) ? (array) $_POST['resultado'] : [];
            foreach ($resultados as $partidoId => $marcadores) {
                $id = (int) $partidoId;
                $local = isset($marcadores['local']) && $marcadores['local'] !== '' ? (int) $marcadores['local'] : null;
                $visitante = isset($marcadores['visitante']) && $marcadores['visitante'] !== '' ? (int) $marcadores['visitante'] : null;

               


                if ($id <= 0 || $local === null || $visitante === null || $local < 0 || $visitante < 0) {
                    continue;
                }

                $partido = Matches::find($id);
                if (!$partido || (int) ($partido->libera ?? 0) !== 1) {
                    continue;
                }

                $eqLo= Equipos::find($partido->id_eqL);
                $eqVi = Equipos::find($partido->id_eqV);

                $groupLo = Groups::findE($eqLo->id_group, $eqLo->id);
                $groupVi = Groups::findE($eqVi->id_group, $eqVi->id);

                if (!$groupLo || !$groupVi) {
                    continue;
                }

                if($local > $visitante){
                    $puntosLo = 3;
                    $puntosVi = 0;
                }
                else if($local < $visitante){
                    $puntosLo = 0;
                    $puntosVi = 3;
                }
                else{
                    $puntosLo = 1;
                    $puntosVi = 1;
                }    


                $groupLo->points += $puntosLo;
                $groupLo->gf += $local;
                $groupLo->gc += $visitante;
                $groupLo->gd += $local - $visitante;
                
                
                
                $groupVi->points += $puntosVi;
                $groupVi->gf += $visitante;
                $groupVi->gc += $local;
                $groupVi->gd += $visitante - $local;


                Groups::actualizaGruposP($groupLo->id, $eqLo->id, $groupLo->points, $groupLo->position, $groupLo->gf, $groupLo->gc, $groupLo->gd);
                Groups::actualizaGruposP($groupVi->id, $eqVi->id, $groupVi->points, $groupVi->position, $groupVi->gf, $groupVi->gc, $groupVi->gd);

                Groups::recalcularPosiciones((int) $eqLo->id_group);


                $partido->mar_Lo = $local;
                $partido->mar_V = $visitante;

                $partido->guardar();

            }

            header('Location: /marcar_resultados?ok=1');
            return;
        }

        $partidos = Matches::partidosLiberados();
        $idsEquipos = [];
        foreach ($partidos as $p) {
            if (!empty($p->id_eqL)) {
                $idsEquipos[] = (int) $p->id_eqL;
            }
            if (!empty($p->id_eqV)) {
                $idsEquipos[] = (int) $p->id_eqV;
            }
        }

        $equiposPorId = [];
        foreach (Equipos::porIds($idsEquipos) as $eq) {
            $equiposPorId[(int) $eq->id] = $eq;
        }

        $router->render('Pronosticos/marcar_resultados', [
            'partidos' => $partidos,
            'equiposPorId' => $equiposPorId,
            'guardadoOk' => isset($_GET['ok']) && $_GET['ok'] === '1'
        ], 'layaout_home');
    }

    public static function actualizar_marcadores(Router $router) {
        if (empty($_SESSION['id'])) {
            header('Location: /login');
            return;
        }

        if (empty($_SESSION['admin'])) {
            header('Location: /registro_pronosticos');
            return;
        }


        $usuarios = Usuario::all();
        //debuguear($usuarios);


        foreach ($usuarios as $usuario) {
            MatchesPointsUser::borrarPuntos($usuario->id);
            $pronosticos = MatchesUsers::where('id_user', $usuario->id);
            foreach ($pronosticos as $pronostico) {
                
                $matchPoint = new MatchesPointsUser([
                    'id_user' => $usuario->id,
                    'id_match' => $pronostico->id_match,
                    'points' => 0,
                ]);
                $partido = Matches::find($pronostico->id_match);
                if (!$partido) {
                    continue;
                }
                if ($pronostico->marcador_local == $partido->mar_Lo && $pronostico->marcador_visitante == $partido->mar_V) {
                    $matchPoint->points = 5;
                }
                $puntos = MatchesPointsUser::validarResultado($partido->mar_Lo, $partido->mar_V, $pronostico->marcador_local, $pronostico->marcador_visitante);
                $matchPoint->points += $puntos;
                $matchPoint->guardar();
            }
            $punSuma = (int) (MatchesPointsUser::sumarPuntos($usuario->id) ?? 0);
            $pointsUser = PointsUsers::where('id_user', $usuario->id);
            if($pointsUser) {
                $pointsUser->ant_points = (int) $pointsUser->points;
                $pointsUser->points = $punSuma;
                $pointsUser->guardar();
            } else{
                $pointsUser = new PointsUsers([
                    'id_user' => $usuario->id,
                    'points' => $punSuma,
                    'position' => 0,
                    'ant_points' => 0
                ]);
                $pointsUser->guardar();
            }
        }

        $ranking = PointsUsers::all();
        foreach ($ranking as $fila) {
            $fila->ant_position = (int) ($fila->position ?? 0);
            $fila->guardar();
        }

        usort($ranking, function ($a, $b) {
            $puntosA = (int) ($a->points ?? 0);
            $puntosB = (int) ($b->points ?? 0);
            if ($puntosA === $puntosB) {
                return (int) $a->id_user <=> (int) $b->id_user;
            }
            return $puntosB <=> $puntosA;
        });

        $posicion = 1;
        foreach ($ranking as $fila) {
            $fila->position = $posicion;
            $fila->guardar();
            $posicion++;
        }
        header('Location: /pronosticos?actualizado=1');
        return;
    }
}