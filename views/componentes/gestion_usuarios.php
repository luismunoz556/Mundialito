<?php
$usuariosInscritos = $usuariosInscritos ?? [];
$usuariosGuardados = $usuariosGuardados ?? false;
?>
<section class="gestion-usuarios" id="gestion-usuarios" aria-labelledby="gestion-usuarios-titulo">
    <div class="gestion-usuarios__cabecera">
        <h3 id="gestion-usuarios-titulo" class="gestion-usuarios__titulo">Gestión de usuarios inscritos</h3>
        <p class="gestion-usuarios__descripcion">
            Valida el <strong>ingreso</strong> y confirma si el participante ya realizó el <strong>pago</strong> de inscripción.
        </p>
    </div>

    <?php if ($usuariosGuardados) : ?>
        <p class="gestion-usuarios__ok">Los datos de los usuarios se guardaron correctamente.</p>
    <?php endif; ?>

    <?php if (empty($usuariosInscritos)) : ?>
        <p class="gestion-usuarios__vacio">No hay usuarios inscritos por el momento.</p>
    <?php else : ?>
        <form method="POST" class="gestion-usuarios__formulario">
            <input type="hidden" name="form_accion" value="usuarios">
            <div class="gestion-usuarios__tabla-wrap">
                <table class="gestion-usuarios__tabla">
                    <thead>
                        <tr>
                            <th class="gestion-usuarios__th gestion-usuarios__th--num" scope="col">#</th>
                            <th class="gestion-usuarios__th" scope="col">Nombre</th>
                            <th class="gestion-usuarios__th" scope="col">Email</th>
                            <th class="gestion-usuarios__th gestion-usuarios__th--check" scope="col">Ingreso aprobado</th>
                            <th class="gestion-usuarios__th gestion-usuarios__th--check" scope="col">Pago realizado</th>
                            <th class="gestion-usuarios__th gestion-usuarios__th--check" scope="col">Monto pagado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuariosInscritos as $i => $usuario) : ?>
                        <?php
                        $id = (int) $usuario->id;
                        $aprobado = (int) ($usuario->aprobado ?? 0) === 1;
                        $pago = (int) ($usuario->pago ?? 0) === 1;
                        $idAprob = 'usuario-aprobado-' . $id;
                        $idPago = 'usuario-pago-' . $id;
                        ?>
                        <tr class="gestion-usuarios__fila">
                            <td class="gestion-usuarios__td gestion-usuarios__td--num"><?php echo $i + 1; ?></td>
                            <td class="gestion-usuarios__td"><?php echo s($usuario->nombre); ?></td>
                            <td class="gestion-usuarios__td gestion-usuarios__td--email"><?php echo s($usuario->email); ?></td>
                            <td class="gestion-usuarios__td gestion-usuarios__td--check">
                                <input type="hidden" name="usuarios_ids[]" value="<?php echo $id; ?>">
                                <label class="gestion-usuarios__check" for="<?php echo s($idAprob); ?>">
                                    <input
                                        type="checkbox"
                                        class="gestion-usuarios__checkbox"
                                        id="<?php echo s($idAprob); ?>"
                                        name="usuario_aprobado[]"
                                        value="<?php echo $id; ?>"
                                        <?php echo $aprobado ? 'checked' : ''; ?>
                                    >
                                    <span class="gestion-usuarios__check-ui" aria-hidden="true"></span>
                                    <span class="gestion-usuarios__check-texto">Aprobado</span>
                                </label>
                            </td>
                            <td class="gestion-usuarios__td gestion-usuarios__td--check">
                                <label class="gestion-usuarios__check gestion-usuarios__check--pago" for="<?php echo s($idPago); ?>">
                                    <input
                                        type="checkbox"
                                        class="gestion-usuarios__checkbox"
                                        id="<?php echo s($idPago); ?>"
                                        name="usuario_pago[]"
                                        value="<?php echo $id; ?>"
                                        <?php echo $pago ? 'checked' : ''; ?>
                                    >
                                    <span class="gestion-usuarios__check-ui" aria-hidden="true"></span>
                                    <span class="gestion-usuarios__check-texto">Pagó</span>
                                </label>
                            </td>
                            <td class="gestion-usuarios__td gestion-usuarios__td--check">
                                <input type="text" name="usuario_monto[]" value="<?php echo $usuario->monto ?? 0; ?>">
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="gestion-usuarios__acciones">
                <button type="submit" class="btn btn--principal">Guardar usuarios</button>
            </div>
        </form>
    <?php endif; ?>
</section>
