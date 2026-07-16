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
            app_redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['admin'])) {
                app_redirect('/pronosticos');
            }

            $formAccion = $_POST['form_accion'] ?? 'jornadas';

            if ($formAccion === 'usuarios') {
                self::guardarGestionUsuarios();
                app_redirect('/pronosticos?usuarios=1');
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
            app_redirect('/pronosticos?jornadas=1');
        }

        $ganador = PointsUsers::GanaPremio();
        $usuario = Usuario::find($ganador['id_user']);
        if (!$usuario) {
            $ganador = null;
        }
        $jornadaFinal = Matches::jornadaFinal();


        $router->render('Pronosticos/index', [
            'jornadas' => $jornadas,
            'grupos' => Groups::datosParaVista(),
            'bolsaPremio' => Usuario::estadisticasBolsaPremio(),
            'usuariosInscritos' => !empty($_SESSION['admin']) ? Usuario::inscritos() : [],
            'marcadoresActualizados' => isset($_GET['actualizado']) && $_GET['actualizado'] === '1',
            'usuariosGuardados' => isset($_GET['usuarios']) && $_GET['usuarios'] === '1',
            'jornadasGuardadas' => isset($_GET['jornadas']) && $_GET['jornadas'] === '1',
            'jornadaFinal' => $jornadaFinal,
            'ganador' => $ganador,
            'usuario' => $usuario,
        ], 'layaout_home');
    }

    private static function guardarGestionUsuarios(): void
    {
        $ids = isset($_POST['usuarios_ids']) ? (array) $_POST['usuarios_ids'] : [];
        $aprobados = isset($_POST['usuario_aprobado']) ? array_map('intval', (array) $_POST['usuario_aprobado']) : [];
        $pagos = isset($_POST['usuario_pago']) ? array_map('intval', (array) $_POST['usuario_pago']) : [];
        $montos = isset($_POST['usuario_monto']) ? array_map('floatval', (array) $_POST['usuario_monto']) : [];


        foreach ($ids as $index => $idRaw) {
           // $index = $ids;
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
            $usuario->monto = $montos[$index] ?? 0;
            $usuario->guardar();
        }
    }

    public static function registro_pronosticos(Router $router) {
        if (empty($_SESSION['id'])) {
            app_redirect('/login');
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
                'mensaje' => 'Datos del pronstico inválidos'
            ]);
            return;
        }

        if ($usuarioPayload > 0 && $usuarioPayload !== $usuarioSesion) {
            http_response_code(403);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Usuario inválido'
            ]);
            return;
        }

        $partido = Matches::find($partidoId);
        if (!$partido || (int) ($partido->libera ?? 0) !== 1) {
            http_response_code(404);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Partido no disponible para pronósticos'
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
                    ? "El plazo para registrar o editar este pronóstico cerró el {$detalle} (1 h antes del partido)."
                    : 'No se pudo validar el horario del partido para este pronóstico.'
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
                'mensaje' => 'No se pudo guardar el pronóstico'
            ]);
            return;
        }

        echo json_encode([
            'ok' => true,
            'mensaje' => 'Pronóstico guardado correctamente',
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
            app_redirect('/login');
        }

        $participantes = PointsUsers::tablaGeneral();

        $router->render('Pronosticos/tablaPuntos', [
            'participantes' => $participantes
        ], 'layaout_home');
    }

    public static function marcar_resultados(Router $router) {
        if (empty($_SESSION['id'])) {
            app_redirect('/login');
        }

        if (empty($_SESSION['admin'])) {
            app_redirect('/registro_pronosticos');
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

                $partido->mar_Lo = $local;
                $partido->mar_V = $visitante;
                $partido->guardar();
            }
/*
            Groups::recalcularDesdePartidos();
*/
            app_redirect('/marcar_resultados?ok=1');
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
            app_redirect('/login');
        }

        if (empty($_SESSION['admin'])) {
            app_redirect('/registro_pronosticos');
        }

        MatchesPointsUser::borrarTodos();

        $partidosPorId = [];
        foreach (Matches::conResultadoOficial() as $partido) {
            $partidosPorId[(int) $partido->id] = $partido;
        }

        $usuarios = Usuario::allUsuarios();
        $ranking = [];

        foreach ($usuarios as $usuario) {
            $idUsuario = (int) $usuario->id;
            $pronosticos = MatchesUsers::where('id_user', $idUsuario);

            foreach ($pronosticos as $pronostico) {
                $idPartido = (int) $pronostico->id_match;
                $partido = $partidosPorId[$idPartido] ?? null;
                if (!$partido) {
                    continue;
                }

                $puntos = MatchesPointsUser::calcularPuntosPronostico($partido, $pronostico);
                if ($puntos === null) {
                    continue;
                }

                $matchPoint = new MatchesPointsUser([
                    'id_user' => $idUsuario,
                    'id_match' => $idPartido,
                    'points' => $puntos,
                ]);
                $matchPoint->guardar();
            }

            $punSuma = (int) (MatchesPointsUser::sumarPuntos($idUsuario) ?? 0);
            $pointsUser = PointsUsers::where('id_user', $idUsuario);
            if ($pointsUser) {
                $pointsUser->ant_points = (int) $pointsUser->points;
                $pointsUser->points = $punSuma;
                $pointsUser->guardar();
            } else {
                $pointsUser = new PointsUsers([
                    'id_user' => $idUsuario,
                    'points' => $punSuma,
                    'position' => 0,
                    'ant_points' => 0,
                    'ant_position' => 0,
                ]);
                $pointsUser->guardar();
            }

            $ranking[] = $pointsUser;
        }

        foreach ($ranking as $fila) {
            $fila->ant_position = (int) ($fila->position ?? 0);
            $fila->guardar();
        }

        $stats = MatchesPointsUser::estadisticasPorUsuarios();
        usort($ranking, function ($a, $b) use ($stats) {
            $puntosA = (int) ($a->points ?? 0);
            $puntosB = (int) ($b->points ?? 0);
            if ($puntosA !== $puntosB) {
                return $puntosB <=> $puntosA;
            }
            $aciertosA = (int) ($stats[(int) $a->id_user]['aciertos'] ?? 0);
            $aciertosB = (int) ($stats[(int) $b->id_user]['aciertos'] ?? 0);
            if ($aciertosA !== $aciertosB) {
                return $aciertosB <=> $aciertosA;
            }
            return (int) $a->id_user <=> (int) $b->id_user;
        });

        $posicion = 1;
        foreach ($ranking as $fila) {
            $fila->position = $posicion;
            $fila->guardar();
            $posicion++;
        }

        app_redirect('/pronosticos?actualizado=1');
    }
}