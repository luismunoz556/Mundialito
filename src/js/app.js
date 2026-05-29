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

document.addEventListener('DOMContentLoaded', animarContadoresBolsa);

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