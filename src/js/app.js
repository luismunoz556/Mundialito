function pintarEstado(tarjeta, mensaje, esError = false) {
    const estado = tarjeta.querySelector('.registro-partidos__estado-guardado');
    if (!estado) {
        return;
    }
    estado.textContent = mensaje;
    estado.style.color = esError ? '#ff6b6b' : '#7CFC9A';
}

function guardarPronostico({ partidoId, usuarioId, marcadorLocal, marcadorVisitante, tarjeta, boton }) {
    if (boton) {
        boton.disabled = true;
    }

    fetch('/guardar_pronostico', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            partidoId,
            usuarioId,
            marcadorLocal,
            marcadorVisitante
        })
    })
    .then(response => response.json().then(data => ({ okHttp: response.ok, data })))
    .then(data => {
        if (!data.okHttp || !data.data?.ok) {
            pintarEstado(tarjeta, data.data?.mensaje ?? 'No se pudo guardar el pronóstico.', true);
            return;
        }
        pintarEstado(tarjeta, data.data.mensaje || 'Pronóstico guardado correctamente.');
    })
    .catch(() => {
        pintarEstado(tarjeta, 'Error de conexión al guardar el pronóstico.', true);
    })
    .finally(() => {
        if (boton) {
            boton.disabled = false;
        }
    });
}

function marcarResultados() {
    const boton = document.querySelector('.btn-marcar-resultados');
    const destino = boton?.dataset?.url || '/marcar_resultados';
    window.location.href = destino;
}

function actualizarMarcadores() {
    const boton = document.querySelector('.btn-actualizar-marcadores');
    const destino = boton?.dataset?.url || '/actualizar_marcadores';
    window.location.href = destino;
}

//window.guardarPronostico = guardarPronostico;


function formatearMoneda(valor) {
    return valor.toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function animarContadoresBolsa() {
    const contadores = document.querySelectorAll('[data-bolsa-contador]');
    if (!contadores.length) {
        return;
    }

    const duracion = 1400;

    contadores.forEach((elemento) => {
        const total = Number.parseFloat(elemento.dataset.bolsaTotal ?? '0');
        if (!Number.isFinite(total)) {
            return;
        }

        const incluyeSimbolo = elemento.classList.contains('bolsa-premio__puesto-monto');
        const inicio = performance.now();

        function tick(ahora) {
            const progreso = Math.min((ahora - inicio) / duracion, 1);
            const ease = 1 - Math.pow(1 - progreso, 3);
            const actual = total * ease;
            const texto = formatearMoneda(actual);
            elemento.textContent = incluyeSimbolo ? `$${texto}` : texto;

            if (progreso < 1) {
                requestAnimationFrame(tick);
            }
        }

        requestAnimationFrame(tick);
    });
}

function formatearBloqueTiempo(valor, siempreDosDigitos = true) {
    const numero = Math.max(0, valor);
    return siempreDosDigitos ? String(numero).padStart(2, '0') : String(numero);
}

function actualizarBloqueTiempo(elemento, valor, siempreDosDigitos = true) {
    if (!elemento) {
        return;
    }
    const texto = formatearBloqueTiempo(valor, siempreDosDigitos);
    if (elemento.textContent !== texto) {
        elemento.textContent = texto;
        elemento.classList.add('is-tick');
        window.setTimeout(() => elemento.classList.remove('is-tick'), 220);
    }
}

function descomponerTiempoRestante(segundosTotales) {
    const dias = Math.floor(segundosTotales / 86400);
    const horas = Math.floor((segundosTotales % 86400) / 3600);
    const minutos = Math.floor((segundosTotales % 3600) / 60);
    const segundos = segundosTotales % 60;

    return { dias, horas, minutos, segundos };
}

function textoTiempoRestante({ dias, horas, minutos, segundos }) {
    const partes = [];

    if (dias > 0) {
        partes.push(dias === 1 ? '1 día' : `${dias} días`);
    }
    if (horas > 0) {
        partes.push(horas === 1 ? '1 hora' : `${horas} horas`);
    }
    if (minutos > 0) {
        partes.push(minutos === 1 ? '1 minuto' : `${minutos} minutos`);
    }

    if (partes.length === 0) {
        return segundos === 1 ? 'Falta 1 segundo' : `Faltan ${segundos} segundos`;
    }

    if (partes.length === 1) {
        const unica = partes[0];
        const esSingular = /^(1 día|1 hora|1 minuto)$/.test(unica);
        return `${esSingular ? 'Falta' : 'Faltan'} ${unica}`;
    }

    const ultima = partes.pop();
    return `Faltan ${partes.join(', ')} y ${ultima}`;
}

function cerrarTarjetaPronostico(tarjeta) {
    if (!tarjeta) {
        return;
    }

    tarjeta.classList.add('registro-partidos__item--cerrado');
    tarjeta.dataset.edicionCerrada = '1';

    tarjeta.querySelectorAll('.registro-partidos__input-marcador').forEach((input) => {
        input.disabled = true;
        input.readOnly = true;
    });

    const boton = tarjeta.querySelector('.btn-guardar');
    if (boton) {
        boton.disabled = true;
    }
}

function actualizarTimerPronostico(timer) {
    const limiteMs = Date.parse(timer.dataset.limite ?? '');
    if (!Number.isFinite(limiteMs)) {
        return null;
    }

    const segundosInicial = Math.max(1, Number.parseInt(timer.dataset.segundosInicial ?? '1', 10));
    const ahora = Date.now();
    const restanteMs = limiteMs - ahora;
    const restanteSeg = Math.max(0, Math.ceil(restanteMs / 1000));
    const progreso = Math.min(1, restanteSeg / segundosInicial);
    const tiempo = descomponerTiempoRestante(restanteSeg);

    const unidadDias = timer.querySelector('[data-timer-unidad-dias]');
    const barra = timer.querySelector('[data-timer-barra]');
    const titulo = timer.querySelector('[data-timer-titulo]');
    const detalle = timer.querySelector('[data-timer-detalle]');
    const badge = timer.querySelector('[data-timer-badge]');
    const frase = timer.querySelector('[data-timer-texto]');

    actualizarBloqueTiempo(timer.querySelector('[data-timer-d]'), tiempo.dias, false);
    actualizarBloqueTiempo(timer.querySelector('[data-timer-h]'), tiempo.horas);
    actualizarBloqueTiempo(timer.querySelector('[data-timer-m]'), tiempo.minutos);
    actualizarBloqueTiempo(timer.querySelector('[data-timer-s]'), tiempo.segundos);

    if (unidadDias) {
        unidadDias.hidden = tiempo.dias <= 0;
    }

    if (barra) {
        barra.style.width = `${progreso * 100}%`;
    }

    timer.classList.remove('pronostico-plazo--urgente', 'pronostico-plazo--critico', 'pronostico-plazo--cerrado');

    if (restanteSeg <= 0 || timer.dataset.expirado === '1') {
        timer.classList.add('pronostico-plazo--cerrado');
        timer.dataset.expirado = '1';
        if (titulo) {
            titulo.textContent = 'Plazo cerrado';
        }
        if (frase) {
            frase.textContent = 'El registro ya no está disponible.';
        }
        if (detalle) {
            detalle.textContent = 'El registro cerró 1 hora antes del inicio del partido.';
        }
        if (badge) {
            badge.hidden = false;
            badge.textContent = 'Cerrado';
        }
        if (unidadDias) {
            unidadDias.hidden = true;
        }
        actualizarBloqueTiempo(timer.querySelector('[data-timer-h]'), 0);
        actualizarBloqueTiempo(timer.querySelector('[data-timer-m]'), 0);
        actualizarBloqueTiempo(timer.querySelector('[data-timer-s]'), 0);
        if (barra) {
            barra.style.width = '0%';
        }
        cerrarTarjetaPronostico(timer.closest('.registro-partidos__item'));
        return null;
    }

    if (frase) {
        frase.textContent = textoTiempoRestante(tiempo);
    }

    if (badge) {
        badge.hidden = false;
    }

    if (restanteSeg <= 600) {
        timer.classList.add('pronostico-plazo--critico');
        if (titulo) {
            titulo.textContent = '¡Últimos minutos!';
        }
        if (badge) {
            badge.textContent = 'Urgente';
        }
    } else if (restanteSeg <= 3600) {
        timer.classList.add('pronostico-plazo--urgente');
        if (titulo) {
            titulo.textContent = 'Última hora';
        }
        if (badge) {
            badge.textContent = 'Cierra pronto';
        }
    } else {
        if (titulo) {
            titulo.textContent = 'Plazo abierto';
        }
        if (badge) {
            badge.textContent = 'Abierto';
        }
    }

    return restanteSeg;
}

function iniciarTimersPronostico() {
    const timers = document.querySelectorAll('[data-pronostico-timer]');
    if (!timers.length) {
        return;
    }

    const tick = () => {
        let activo = false;

        timers.forEach((timer) => {
            const restante = actualizarTimerPronostico(timer);
            if (restante !== null && restante > 0) {
                activo = true;
            }
        });

        if (activo) {
            window.setTimeout(tick, 1000);
        }
    };

    tick();
}

document.addEventListener('DOMContentLoaded', () => {
    animarContadoresBolsa();
    iniciarTimersPronostico();
});

document.addEventListener('click', function (event) {
    const boton = event.target.closest('.btn-guardar');
    const botonMarcarResultados = event.target.closest('.btn-marcar-resultados');
    const botonActualizarMarcadores = event.target.closest('.btn-actualizar-marcadores');

    if (botonMarcarResultados) {
        marcarResultados();
        return;
    }

    if (botonActualizarMarcadores) {
        actualizarMarcadores();
        return;
    }

    if (!boton) {
        return;
    }

    const tarjeta = boton.closest('.registro-partidos__item');
    if (tarjeta?.dataset?.edicionCerrada === '1') {
        pintarEstado(tarjeta, 'El plazo para editar este pronóstico ya cerró.', true);
        return;
    }
    if (!tarjeta) {
        return;
    }

    const inputLocal = tarjeta.querySelector('[data-marcador="local"]');
    const inputVisitante = tarjeta.querySelector('[data-marcador="visitante"]');

    const marcadorLocal = Number.parseInt(inputLocal?.value ?? '', 10);
    const marcadorVisitante = Number.parseInt(inputVisitante?.value ?? '', 10);
    const partidoId = Number.parseInt(tarjeta.dataset.partidoId ?? boton.dataset.partidoId ?? '0', 10);
    const usuarioId = Number.parseInt(tarjeta.dataset.usuarioId ?? boton.dataset.usuarioId ?? '0', 10);

    if (!Number.isInteger(marcadorLocal) || marcadorLocal < 0 || !Number.isInteger(marcadorVisitante) || marcadorVisitante < 0) {
        pintarEstado(tarjeta, 'Debes ingresar ambos marcadores con valores iguales o mayores a 0.', true);
        return;
    }

    guardarPronostico({
        partidoId,
        usuarioId,
        marcadorLocal,
        marcadorVisitante,
        tarjeta,
        boton
    });


});