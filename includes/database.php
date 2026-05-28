
<?php
// Conectar a MySQL
$db = mysqli_connect($_ENV['BD_HOSTD'], $_ENV['BD_USERD'], $_ENV['BD_PASSD'], $_ENV['BD_NAMED']);
if ($db) {
    $db->set_charset('utf8');
}

if (!$db) {
    echo "Error: No se pudo conectar a la base de datos.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}
