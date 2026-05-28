<div class="contenedor-principal">
    <?php $marcadoresActualizados = $marcadoresActualizados ?? false; ?>
    <div class="pronosticos-encabezado">
        <h2>Pronósticos</h2>
        <?php if (!empty($_SESSION['admin'])): ?>
            <p>Desde aquí podrás gestionar la configuración del sistema.</p>
        <?php else: ?>
            <p>Desde aquí podrás registrar tus pronósticos.</p>
        <?php endif; ?>
        <?php if ($marcadoresActualizados): ?>
            <p class="registro-partidos__estado-guardado">Se actualizaron los marcadores correctamente.</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($_SESSION['admin'])): ?>
        <section class="config-jornadas" aria-labelledby="config-jornadas-titulo">
            <div class="config-jornadas__cabecera">
                <h3 id="config-jornadas-titulo" class="config-jornadas__titulo">Liberación por jornada</h3>
                <p class="config-jornadas__descripcion">
                    Marca <strong>Liberar</strong> cuando los pronósticos de esa jornada puedan registrarse o visualizarse según tus reglas.
                </p>
            </div>

            <?php if (empty($jornadas)): ?>
                <p class="config-jornadas__vacio">No hay jornadas cargadas en la base de datos.</p>
            <?php else: ?>
                <form method="POST" class="config-jornadas__formulario">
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
                                foreach ($jornadas as $fila):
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

                    <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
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