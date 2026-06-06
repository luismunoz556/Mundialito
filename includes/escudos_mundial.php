<?php

function catalogo_escudos_mundial(): array
{
    return [
        ['file' => 'argentina-national-team-footballlogos-org', 'nombre' => 'Argentina'],
        ['file' => 'brazil-national-team-footballlogos-org', 'nombre' => 'Brasil'],
        ['file' => 'usa-national-team-footballlogos-org', 'nombre' => 'Estados Unidos'],
        ['file' => 'mexico-national-team-footballlogos-org', 'nombre' => 'México'],
        ['file' => 'canada-national-team-footballlogos-org', 'nombre' => 'Canadá'],
        ['file' => 'france-national-team-footballlogos-org', 'nombre' => 'Francia'],
        ['file' => 'england-national-team-footballlogos-org', 'nombre' => 'Inglaterra'],
        ['file' => 'spain-national-team-footballlogos-org', 'nombre' => 'España'],
        ['file' => 'germany-national-team-footballlogos-org', 'nombre' => 'Alemania'],
        ['file' => 'belgium-national-team-footballlogos-org', 'nombre' => 'Bélgica'],
        ['file' => 'netherlands-dutch-national-team-footballlogos-org', 'nombre' => 'Países Bajos'],
        ['file' => 'portugal-national-team-footballlogos-org', 'nombre' => 'Portugal'],
        ['file' => 'uruguay-national-team-footballlogos-org', 'nombre' => 'Uruguay'],
        ['file' => 'colombia-national-team-footballlogos-org', 'nombre' => 'Colombia'],
        ['file' => 'ecuador-national-team-footballlogos-org', 'nombre' => 'Ecuador'],
        ['file' => 'japan-national-team-footballlogos-org', 'nombre' => 'Japón'],
        ['file' => 'south-korea-national-team-footballlogos-org', 'nombre' => 'Corea del Sur'],
        ['file' => 'morocco-national-team-footballlogos-org', 'nombre' => 'Marruecos'],
        ['file' => 'egypt-national-team-footballlogos-org', 'nombre' => 'Egipto'],
        ['file' => 'senegal-national-team-footballlogos-org', 'nombre' => 'Senegal'],
        ['file' => 'croatia-national-team-footballlogos-org', 'nombre' => 'Croacia'],
        ['file' => 'swiss-national-team-footballlogos-org', 'nombre' => 'Suiza'],
        ['file' => 'austria-national-team-footballlogos-org', 'nombre' => 'Austria'],
        ['file' => 'scotland-national-team-footballlogos-org', 'nombre' => 'Escocia'],
        ['file' => 'norway-national-team-footballlogos-org', 'nombre' => 'Noruega'],
        ['file' => 'iran-national-team-footballlogos-org', 'nombre' => 'Irán'],
        ['file' => 'saudi-arabia-national-team-footballlogos-org', 'nombre' => 'Arabia Saudita'],
        ['file' => 'qatar-national-team-footballlogos-org', 'nombre' => 'Qatar'],
        ['file' => 'australia-national-team-footylogos', 'nombre' => 'Australia'],
        ['file' => 'new-zealand-national-team-footballlogos-org', 'nombre' => 'Nueva Zelanda'],
        ['file' => 'panama-national-team-footballlogos-org', 'nombre' => 'Panamá'],
        ['file' => 'paraguay-national-team-footballlogos-org', 'nombre' => 'Paraguay'],
        ['file' => 'cote-d-ivoire-national-team-footballlogos-org', 'nombre' => 'Costa de Marfil'],
        ['file' => 'ghana-footballlogos-org', 'nombre' => 'Ghana'],
        ['file' => 'algeria-national-team-footballlogos-org', 'nombre' => 'Argelia'],
        ['file' => 'tunisia-national-team-footballlogos-org', 'nombre' => 'Túnez'],
        ['file' => 'jordan-footballlogos-org', 'nombre' => 'Jordania'],
        ['file' => 'uzbekistan-national-team-footballlogos-org', 'nombre' => 'Uzbekistán'],
        ['file' => 'cabo-verde-footballlogos-org', 'nombre' => 'Cabo Verde'],
        ['file' => 'curacao-national-team-footballlogos-org', 'nombre' => 'Curazao'],
        ['file' => 'haiti-national-team-footylogos', 'nombre' => 'Haití'],
        ['file' => 'bosnia', 'nombre' => 'Bosnia y Herzegovina'],
        ['file' => 'chequia', 'nombre' => 'Chequia'],
        ['file' => 'turquia', 'nombre' => 'Turquía'],
        ['file' => 'suecia', 'nombre' => 'Suecia'],
        ['file' => 'irak', 'nombre' => 'Irak'],
        ['file' => 'congo', 'nombre' => 'Congo'],
        ['file' => 'sudafrica', 'nombre' => 'Sudáfrica'],
    ];
}

function mapa_escudos_por_nombre(): array
{
    $mapa = [];
    foreach (catalogo_escudos_mundial() as $escudo) {
        $mapa[mb_strtolower(trim($escudo['nombre']), 'UTF-8')] = $escudo['file'];
    }
    $mapa['haiti'] = $mapa['haití'] ?? 'haiti-national-team-footylogos';
    return $mapa;
}

function url_escudo_desde_logo(string $base, ?string $logo): ?string
{
    $logo = trim((string) $logo);
    if ($logo === '') {
        return null;
    }
    $archivo = preg_match('/\.\w{2,4}$/i', $logo) ? $logo : $logo . '.webp';
    if (str_starts_with($archivo, 'http://') || str_starts_with($archivo, 'https://') || str_starts_with($archivo, '/')) {
        return $archivo;
    }
    $archivo = preg_replace('#^(?:public/)?build/img/#', '', $archivo);
    return rtrim($base, '/') . '/build/img/' . ltrim($archivo, '/');
}

function url_escudo_seleccion(string $base, string $nombreEquipo, ?string $logoDb = null): ?string
{
    $clave = mb_strtolower(trim($nombreEquipo), 'UTF-8');
    $mapa = mapa_escudos_por_nombre();
    if (isset($mapa[$clave])) {
        return rtrim($base, '/') . '/build/img/' . $mapa[$clave] . '.webp';
    }
    return url_escudo_desde_logo($base, $logoDb);
}
