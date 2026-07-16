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

function escaparHtml(texto) {
    return String(texto ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderizarEscudoDetalle(url, nombre) {
    if (url) {
        return `<img class="ranking-detalle__escudo" src="${escaparHtml(url)}" alt="" width="44" height="44" loading="lazy">`;
    }

    const inicial = escaparHtml((nombre || '?').charAt(0));
    return `<span class="ranking-detalle__escudo ranking-detalle__escudo--placeholder" aria-hidden="true">${inicial}</span>`;
}

function formatearMarcador(valor) {
    return valor === null || valor === undefined ? '—' : String(valor);
}

function partidosRankingCerrados(data) {
    return (Array.isArray(data.partidos) ? data.partidos : [])
        .filter((partido) => partido.plazo_cerrado);
}

function renderizarPartidoRanking(partido) {
    const pronostico = `${formatearMarcador(partido.pronostico_local)} - ${formatearMarcador(partido.pronostico_visitante)}`;
    const tieneOficial = Boolean(partido.resultado_oficial);
    const oficial = tieneOficial
        ? `${partido.resultado_local} - ${partido.resultado_visitante}`
        : 'Pendiente';
    const claseOficial = tieneOficial ? '' : ' ranking-detalle__bloque-valor--sin';
    const puntos = tieneOficial
        ? `${partido.puntos ?? 0} pts`
        : 'Pendiente';
    const clasePuntos = tieneOficial
        ? ' ranking-detalle__bloque-valor--puntos'
        : ' ranking-detalle__bloque-valor--sin';

    const metaPartes = [];
    if (partido.hora) {
        metaPartes.push(escaparHtml(partido.hora));
    }
    if (partido.fecha_digitacion) {
        metaPartes.push(`Registrado el ${escaparHtml(partido.fecha_digitacion)}`);
    }
    const meta = metaPartes.join(' · ');

    return `
        <article class="ranking-detalle__partido">
            ${meta ? `<p class="ranking-detalle__partido-meta">${meta}</p>` : ''}
            <div class="ranking-detalle__partido-fila">
                <div class="ranking-detalle__equipo">
                    ${renderizarEscudoDetalle(partido.escudo_local, partido.local)}
                    <span class="ranking-detalle__equipo-nombre">${escaparHtml(partido.local)}</span>
                </div>
                <div class="ranking-detalle__marcadores">
                    <div class="ranking-detalle__bloque">
                        <span class="ranking-detalle__bloque-label">Pronóstico</span>
                        <span class="ranking-detalle__bloque-valor">${pronostico}</span>
                    </div>
                    <div class="ranking-detalle__bloque">
                        <span class="ranking-detalle__bloque-label">Oficial</span>
                        <span class="ranking-detalle__bloque-valor${claseOficial}">${oficial}</span>
                    </div>
                    <div class="ranking-detalle__bloque">
                        <span class="ranking-detalle__bloque-label">Puntos</span>
                        <span class="ranking-detalle__bloque-valor${clasePuntos}">${puntos}</span>
                    </div>
                </div>
                <div class="ranking-detalle__equipo">
                    ${renderizarEscudoDetalle(partido.escudo_visitante, partido.visitante)}
                    <span class="ranking-detalle__equipo-nombre">${escaparHtml(partido.visitante)}</span>
                </div>
            </div>
        </article>
    `;
}

function renderizarResumenRanking(partidos) {
    const partidosConPuntos = partidos.filter((partido) => partido.resultado_oficial);
    const totalPuntos = partidosConPuntos.reduce((suma, partido) => suma + Number(partido.puntos ?? 0), 0);
    const pendientes = partidos.length - partidosConPuntos.length;
    const resumenTotal = pendientes > 0
        ? `Puntos confirmados: <strong>${totalPuntos} pts</strong> · ${pendientes} partido(s) sin resultado oficial`
        : `Total mostrado: <strong>${totalPuntos} pts</strong>`;

    return `<p class="ranking-detalle__total">${resumenTotal}</p>`;
}

function renderizarDetalleRanking(data) {
    const partidos = partidosRankingCerrados(data);

    if (!partidos.length) {
        return '<p class="ranking-detalle__vacio">Este participante no tiene pronósticos con plazo cerrado.</p>';
    }

    const items = partidos.map((partido) => renderizarPartidoRanking(partido)).join('');

    return `
        <div class="ranking-detalle__resumen">
            ${renderizarResumenRanking(partidos)}
        </div>
        <div class="ranking-detalle__lista">${items}</div>
    `;
}

function cerrarDetalleRanking(modal, filaActiva) {
    if (!modal) {
        return;
    }

    modal.hidden = true;
    document.body.classList.remove('ranking-detalle-abierto');

    if (filaActiva) {
        filaActiva.classList.remove('ranking-tabla__fila--activa');
    }
}

function abrirDetalleRanking(modal, fila, apiUrl, contenido, titulo, subtitulo) {
    const idUser = Number.parseInt(fila.dataset.userId ?? '0', 10);
    const nombre = fila.dataset.userNombre ?? 'Participante';

    if (!modal || !apiUrl || idUser <= 0) {
        return;
    }

    const filaActiva = modal.closest('.ranking-fantasy')?.querySelector('.ranking-tabla__fila--activa');
    if (filaActiva) {
        filaActiva.classList.remove('ranking-tabla__fila--activa');
    }

    fila.classList.add('ranking-tabla__fila--activa');
    modal.hidden = false;
    document.body.classList.add('ranking-detalle-abierto');

    if (titulo) {
        titulo.textContent = `Pronósticos de ${nombre}`;
    }

    if (subtitulo) {
        const jornada = modal.closest('.ranking-fantasy')?.dataset.jornadaActual;
        subtitulo.textContent = jornada
            ? `Jornada ${jornada} · plazo de pronósticos cerrado`
            : 'Plazo de pronósticos cerrado';
    }

    if (contenido) {
        contenido.innerHTML = '<p class="ranking-detalle__cargando">Cargando pronósticos…</p>';
    }

    fetch(`${apiUrl}?id_user=${idUser}`)
        .then((response) => response.json().then((data) => ({ okHttp: response.ok, data })))
        .then(({ okHttp, data }) => {
            if (!contenido) {
                return;
            }

            if (!okHttp || !data?.ok) {
                contenido.innerHTML = `<p class="ranking-detalle__error">${escaparHtml(data?.mensaje ?? 'No se pudo cargar el detalle.')}</p>`;
                if (subtitulo && data?.jornada) {
                    subtitulo.textContent = `Jornada ${data.jornada}`;
                }
                return;
            }

            if (subtitulo) {
                subtitulo.textContent = `Jornada ${data.jornada}`;
            }

            contenido.innerHTML = renderizarDetalleRanking(data);
        })
        .catch(() => {
            if (contenido) {
                contenido.innerHTML = '<p class="ranking-detalle__error">Error de conexión al cargar el detalle.</p>';
            }
        });
}

function iniciarDetalleRanking() {
    const contenedor = document.querySelector('.ranking-fantasy[data-ranking-api]');
    if (!contenedor) {
        return;
    }

    const modal = contenedor.querySelector('#ranking-detalle');
    const contenido = modal?.querySelector('[data-ranking-contenido]');
    const titulo = modal?.querySelector('#ranking-detalle-titulo');
    const subtitulo = modal?.querySelector('[data-ranking-subtitulo]');
    const apiUrl = contenedor.dataset.rankingApi;
    const detalleHabilitado = contenedor.dataset.rankingDetalleHabilitado === '1';

    const manejarClicFila = (fila) => {
        if (!fila || !detalleHabilitado) {
            return;
        }
        abrirDetalleRanking(modal, fila, apiUrl, contenido, titulo, subtitulo);
    };

    contenedor.addEventListener('click', (event) => {
        const cerrar = event.target.closest('[data-ranking-cerrar]');
        if (cerrar) {
            const filaActiva = contenedor.querySelector('.ranking-tabla__fila--activa');
            cerrarDetalleRanking(modal, filaActiva);
            return;
        }

        const fila = event.target.closest('.ranking-tabla__fila--clic');
        if (fila) {
            manejarClicFila(fila);
        }
    });

    contenedor.addEventListener('keydown', (event) => {
        const fila = event.target.closest('.ranking-tabla__fila--clic');
        if (fila && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            manejarClicFila(fila);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal && !modal.hidden) {
            const filaActiva = contenedor.querySelector('.ranking-tabla__fila--activa');
            cerrarDetalleRanking(modal, filaActiva);
        }
    });
}

function iniciarTogglePassword() {
    document.querySelectorAll('[data-toggle-password]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const contenedor = boton.closest('.auth-formulario__password');
            const input = contenedor?.querySelector('input');
            if (!input) {
                return;
            }

            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            boton.setAttribute('aria-pressed', String(!visible));
            boton.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');

            const texto = boton.querySelector('[data-toggle-texto]');
            if (texto) {
                texto.textContent = visible ? 'Ver' : 'Ocultar';
            }
        });
    });
}

function iniciarIrPartidosHoy() {
    document.querySelectorAll('[data-ir-partidos-hoy]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const destino = document.getElementById('partidos-hoy')
                || document.querySelector('.registro-partidos__item[data-partido-hoy="1"]');

            if (!destino) {
                return;
            }

            destino.scrollIntoView({ behavior: 'smooth', block: 'start' });
            destino.classList.add('registro-partidos__item--enfocado');
            window.setTimeout(() => {
                destino.classList.remove('registro-partidos__item--enfocado');
            }, 2200);
        });
    });
}

function iniciarConfetiRevelPremio() {
    const seccion = document.querySelector('[data-revel-premio][data-revel-activo="1"]');
    const canvas = seccion?.querySelector('[data-revel-confeti]');
    if (!seccion || !(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const ctx = canvas.getContext('2d');
    if (!ctx) {
        return;
    }

    const colores = ['#ffd54a', '#20bda9', '#ff4d4d', '#4da3ff', '#ff6bb5', '#b8e63a', '#ffffff'];
    let ancho = 0;
    let alto = 0;
    let animacionId = 0;
    let ultimoFrame = 0;

    const piezas = Array.from({ length: 70 }, () => ({
        x: 0,
        y: 0,
        w: 4 + Math.random() * 6,
        h: 8 + Math.random() * 12,
        vx: -1.2 + Math.random() * 2.4,
        vy: 1.4 + Math.random() * 2.2,
        rot: Math.random() * Math.PI * 2,
        vr: -0.12 + Math.random() * 0.24,
        color: colores[Math.floor(Math.random() * colores.length)],
        curva: Math.random() > 0.45
    }));

    function redimensionar() {
        const rect = seccion.getBoundingClientRect();
        ancho = Math.max(1, Math.floor(rect.width));
        alto = Math.max(1, Math.floor(rect.height));
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(ancho * dpr);
        canvas.height = Math.floor(alto * dpr);
        canvas.style.width = `${ancho}px`;
        canvas.style.height = `${alto}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        piezas.forEach((pieza) => {
            pieza.x = Math.random() * ancho;
            pieza.y = Math.random() * alto - alto;
        });
    }

    function dibujarPieza(pieza) {
        ctx.save();
        ctx.translate(pieza.x, pieza.y);
        ctx.rotate(pieza.rot);
        ctx.fillStyle = pieza.color;

        if (pieza.curva) {
            ctx.beginPath();
            ctx.moveTo(-pieza.w / 2, 0);
            ctx.quadraticCurveTo(0, pieza.h * 0.55, pieza.w / 2, pieza.h);
            ctx.quadraticCurveTo(0, pieza.h * 0.35, -pieza.w / 2, 0);
            ctx.fill();
        } else {
            ctx.fillRect(-pieza.w / 2, -pieza.h / 2, pieza.w, pieza.h);
        }

        ctx.restore();
    }

    function frame(ahora) {
        if (!ultimoFrame) {
            ultimoFrame = ahora;
        }
        const dt = Math.min((ahora - ultimoFrame) / 16.67, 2.5);
        ultimoFrame = ahora;

        ctx.clearRect(0, 0, ancho, alto);

        piezas.forEach((pieza) => {
            pieza.x += pieza.vx * dt;
            pieza.y += pieza.vy * dt;
            pieza.rot += pieza.vr * dt;
            pieza.vx += Math.sin((ahora / 400) + pieza.y * 0.02) * 0.02 * dt;

            if (pieza.y > alto + 24) {
                pieza.y = -20;
                pieza.x = Math.random() * ancho;
            }
            if (pieza.x < -20) {
                pieza.x = ancho + 10;
            }
            if (pieza.x > ancho + 20) {
                pieza.x = -10;
            }

            dibujarPieza(pieza);
        });

        animacionId = requestAnimationFrame(frame);
    }

    redimensionar();
    window.addEventListener('resize', redimensionar, { passive: true });
    animacionId = requestAnimationFrame(frame);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(animacionId);
            ultimoFrame = 0;
            return;
        }
        animacionId = requestAnimationFrame(frame);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    animarContadoresBolsa();
    iniciarTimersPronostico();
    iniciarDetalleRanking();
    iniciarTogglePassword();
    iniciarIrPartidosHoy();
    iniciarToggleEscudos();
    iniciarConfetiRevelPremio();
});

function iniciarToggleEscudos() {
    document.querySelectorAll('.portada-escudos__item').forEach((item) => {
        item.addEventListener('click', () => {
            const nombre = item.getAttribute('title');
            if (nombre) {
                window.location.href = `/${nombre}`;
            }
        });
    });
}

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