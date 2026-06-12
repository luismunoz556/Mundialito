<?php
function abreviar_seleccion(string $nombre): string
{
    static $mapa = [
        'Argentina' => 'ARG',
        'Brasil' => 'BRA',
        'México' => 'MEX',
        'Mexico' => 'MEX',
        'Estados Unidos' => 'USA',
        'Canadá' => 'CAN',
        'Canada' => 'CAN',
        'Francia' => 'FRA',
        'España' => 'ESP',
        'Inglaterra' => 'ING',
        'Alemania' => 'ALE',
        'Portugal' => 'POR',
        'Uruguay' => 'URU',
        'Colombia' => 'COL',
        'Ecuador' => 'ECU',
        'Chile' => 'CHI',
        'Paraguay' => 'PAR',
        'Perú' => 'PER',
        'Japón' => 'JPN',
        'Corea del Sur' => 'KOR',
        'Marruecos' => 'MAR',
        'Egipto' => 'EGI',
        'Senegal' => 'SEN',
        'Croacia' => 'CRO',
        'Suiza' => 'SUI',
        'Bélgica' => 'BEL',
        'Países Bajos' => 'HOL',
        'Arabia Saudita' => 'KSA',
        'Australia' => 'AUS',
    ];

    $nombre = trim($nombre);
    if (isset($mapa[$nombre])) {
        return $mapa[$nombre];
    }

    $limpio = preg_replace('/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/u', '', $nombre);
    $partes = preg_split('/\s+/', $limpio, -1, PREG_SPLIT_NO_EMPTY);
    $base = $partes[0] ?? $nombre;

    return strtoupper(mb_substr($base, 0, 3, 'UTF-8'));
}

function formatear_fecha_digitacion(?string $fecha): ?string
{
    if ($fecha === null || trim($fecha) === '') {
        return null;
    }

    try {
        $dt = new DateTime(trim($fecha), new DateTimeZone('America/Bogota'));

        return $dt->format('d/m/Y H:i');
    } catch (Exception $e) {
        return null;
    }
}

function formatear_actividad_reciente(?array $ultimo): string
{
    if ($ultimo === null) {
        return '';
    }

    $loc = abreviar_seleccion($ultimo['local']);
    $vis = abreviar_seleccion($ultimo['visitante']);
    $prefijoJornada = '';
    if (!empty($ultimo['jornada'])) {
        $prefijoJornada = 'J' . trim((string) $ultimo['jornada']) . ' · ';
    }

    $texto = $prefijoJornada . sprintf(
        'Acertó %s %d-%d %s',
        $loc,
        (int) $ultimo['mar_l'],
        (int) $ultimo['mar_v'],
        $vis
    );

    $pts = (int) ($ultimo['puntos'] ?? 0);
    if ($pts > 0) {
        $hoy = false;
        if (!empty($ultimo['fecha'])) {
            try {
                $fechaPartido = new DateTime($ultimo['fecha']);
                $hoy = $fechaPartido->format('Y-m-d') === (new DateTime('today'))->format('Y-m-d');
            } catch (Exception $e) {
                $hoy = false;
            }
        }
        $texto .= $hoy
            ? sprintf(' · Ganó +%d pts hoy', $pts)
            : sprintf(' · Ganó +%d pts', $pts);
    }

    return $texto;
}

function etiqueta_movimiento_ranking(int $posicionActual, int $posicionAnterior): array
{
    if ($posicionActual <= 0 || $posicionAnterior <= 0) {
        return [
            'tipo' => 'igual',
            'texto' => '➖ Igual',
            'texto_corto' => '➖',
            'delta' => 0,
        ];
    }

    $delta = $posicionAnterior - $posicionActual;

    if ($delta > 0) {
        $plural = $delta === 1 ? 'puesto' : 'puestos';
        return [
            'tipo' => 'subio',
            'texto' => sprintf('⬆️ Subió %d %s', $delta, $plural),
            'texto_corto' => sprintf('⬆️ +%d', $delta),
            'delta' => $delta,
        ];
    }

    if ($delta < 0) {
        $bajada = abs($delta);
        $plural = $bajada === 1 ? 'puesto' : 'puestos';
        return [
            'tipo' => 'bajo',
            'texto' => sprintf('⬇️ Bajó %d %s', $bajada, $plural),
            'texto_corto' => sprintf('⬇️ -%d', $bajada),
            'delta' => $delta,
        ];
    }

    return [
        'tipo' => 'igual',
        'texto' => '➖ Igual',
        'texto_corto' => '➖',
        'delta' => 0,
    ];
}
