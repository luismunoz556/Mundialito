<?php

use Model\ActiveRecord;

require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

// Mantener datos entre requests (por ejemplo alertas flash y $_SESSION['empresa_id'])
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/database.php';
include_once __DIR__ . '/funciones.php';
include_once __DIR__ . '/escudos_mundial.php';
include_once __DIR__ . '/ranking_helpers.php';

ActiveRecord::setDB($db);
