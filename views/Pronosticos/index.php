<?php
$grupos = $grupos ?? [];
$jornadas = $jornadas ?? [];
$usuariosInscritos = $usuariosInscritos ?? [];
$marcadoresActualizados = $marcadoresActualizados ?? false;
$usuariosGuardados = $usuariosGuardados ?? false;
$jornadasGuardadas = $jornadasGuardadas ?? false;
$bolsaPremio = $bolsaPremio ?? [];
$esAdmin = !empty($_SESSION['admin']);
?>
<div class="contenedor-principal pronosticos-panel">
    <div class="pronosticos-encabezado">
        <h2>Pronósticos</h2>
        <?php if ($esAdmin) : ?>
            <p>Gestiona los grupos del mundial y la configuración de jornadas.</p>
        <?php else : ?>
            <p>Consulta las tablas de grupos y registra tus pronósticos de cada partido.</p>
        <?php endif; ?>
        <?php if ($marcadoresActualizados) : ?>
            <p class="registro-partidos__estado-guardado">Se actualizaron los marcadores correctamente.</p>
        <?php endif; ?>
        <?php if ($jornadasGuardadas) : ?>
            <p class="registro-partidos__estado-guardado">Jornadas actualizadas correctamente.</p>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../componentes/bolsa_premio.php'; ?>
    <?php 
        if($jornadaFinal->mar_Lo != null && $jornadaFinal->mar_V != null){
            include __DIR__ . '/../componentes/revelPremio.php';
        }
       
      ?> 
        
   
    <?php
    $modoNav = 'cards';
    $claseExtra = 'pronosticos-grupos';
    $tituloSeccion = 'Grupos del Mundial 2026';
    $introSeccion = 'Elige un grupo para ver la tabla con escudos, goles y puntos de cada selección.';
    include __DIR__ . '/../componentes/seccion_grupos.php';
    ?>

    <?php if ($esAdmin) : ?>
        <?php include __DIR__ . '/../componentes/gestion_usuarios.php'; ?>

        <section class="config-jornadas" aria-labelledby="config-jornadas-titulo">
            <div class="config-jornadas__cabecera">
                <h3 id="config-jornadas-titulo" class="config-jornadas__titulo">Liberación por jornada</h3>
                <p class="config-jornadas__descripcion">
                    Marca <strong>Liberar</strong> cuando los pronósticos de esa jornada puedan registrarse o visualizarse según tus reglas.
                </p>
            </div>

            <?php if (empty($jornadas)) : ?>
                <p class="config-jornadas__vacio">No hay jornadas cargadas en la base de datos.</p>
            <?php else : ?>
                <form method="POST" class="config-jornadas__formulario">
                    <input type="hidden" name="form_accion" value="jornadas">
                    <div class="config-jornadas__tabla-wrap">
                        <table class="config-jornadas__tabla">
                            <thead>
                                <tr>
                                    <th class="config-jornadas__th config-jornadas__th--num" scope="col">#</th>
                                    <th class="config-jornadas__th" scope="col">Jornada</th>
                                    <th class="config-jornadas__th config-jornadas__th--centro" scope="col">Partidos</th>
                                    <th class="config-jornadas__th config-jornadas__th--accion" scope="col">Liberar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($jornadas as $fila) :
                                    $i++;
                                    $numJornada = $fila->jornada ?? '';
                                    $liberada = (int) ($fila->libera ?? 0) === 1;
                                    $nPartidos = (int) ($fila->partidos ?? 0);
                                    $idCheck = 'liberar-jornada-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $numJornada);
                                ?>
                                    <tr class="config-jornadas__fila">
                                        <td class="config-jornadas__td config-jornadas__td--num"><?php echo (int) $i; ?></td>
                                        <td class="config-jornadas__td">
                                            <input type="hidden" name="jornadas[]" value="<?php echo s((string) $numJornada); ?>">
                                            <span class="config-jornadas__badge">Jornada <?php echo s((string) $numJornada); ?></span>
                                        </td>
                                        <td class="config-jornadas__td config-jornadas__td--centro"><?php echo $nPartidos; ?></td>
                                        <td class="config-jornadas__td config-jornadas__td--accion">
                                            <label class="config-jornadas__liberar" for="<?php echo s($idCheck); ?>">
                                                <input
                                                    type="checkbox"
                                                    class="config-jornadas__checkbox"
                                                    id="<?php echo s($idCheck); ?>"
                                                    name="liberar_jornada[]"
                                                    value="<?php echo s((string) $numJornada); ?>"
                                                    <?php echo $liberada ? 'checked' : ''; ?>
                                                >
                                                <span class="config-jornadas__liberar-ui" aria-hidden="true"></span>
                                                <span class="config-jornadas__liberar-texto">Liberar</span>
                                            </label>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="config-jornadas__acciones">
                        <button
                            type="button"
                            class="btn btn--secundario btn-marcar-resultados"
                            data-url="<?php echo s($baseUrl); ?>/marcar_resultados"
                        >
                            Marcar Resultados de Partidos
                        </button>
                        <button type="button" class="btn btn--secundario btn-actualizar-marcadores"
                          data-url="<?php echo s($baseUrl); ?>/actualizar_marcadores"
                        >Actualizar marcadores de usuarios</button>
                        <button type="submit" class="btn btn--principal">Guardar</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
