<?php

namespace Model;
class Usuario extends ActiveRecord
{

    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'email', 'nombre', 'password', 'puntos', 'admin', 'aprobado', 'pago', 'monto'];
    public $id;
    public $email;
    public $nombre;
    public $password;
    public $puntos;
    public $admin;
    public $aprobado;
    public $pago;
    public $monto;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->email = $args['email'] ?? '';
        $this->nombre = $args['nombre'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->puntos = $args['puntos'] ?? 0;
        $this->admin = $args['admin'] ?? 0;
        $this->aprobado = $args['aprobado'] ?? 0;
        $this->pago = $args['pago'] ?? ($args['Pago'] ?? 0);
        $this->monto = $args['monto'] ?? 0;
    }

    public function validar()
    {
        if (!$this->nombre) {
            self::setAlerta('error', 'El nombre es obligatorio');
        }

        if (!$this->email) {
            self::setAlerta('error', 'El email es obligatorio');
        }

        if (!$this->password) {
            self::setAlerta('error', 'La contraseña es obligatoria');
        }
        return self::$alertas;
    }

    public static function inscritos(): array
    {
        $query = "SELECT id, email, nombre, puntos, admin, aprobado, pago, monto FROM " . static::$tabla
            . " WHERE COALESCE(admin, 0) = 0 ORDER BY nombre ASC";
        return self::consultarSQL($query);
    }

    public static function validarEmail($email): bool{
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            self::setAlerta('error', 'Email no válido');
            return false;
        }
        return true;
    }

    public static function validarAprobado($aprobado): bool{
        if ((int) $aprobado !== 1) {
            self::setAlerta('error', 'Usuario no aprobado');
            return false;
        }
        return true;
    }

    public static function estadisticasBolsaPremio(): array
    {
        $query = "SELECT
                    COALESCE(SUM(monto), 0) AS total,
                    SUM(CASE WHEN COALESCE(pago, 0) = 1 THEN 1 ELSE 0 END) AS pagadores,
                    COUNT(*) AS inscritos
                  FROM " . static::$tabla . "
                  WHERE COALESCE(admin, 0) = 0";

        $resultado = self::$db->query($query);
        $fila = $resultado ? $resultado->fetch_assoc() : null;
        if ($resultado) {
            $resultado->free();
        }

        $total = (float) ($fila['total'] ?? 0);
        $pagadores = (int) ($fila['pagadores'] ?? 0);
        $inscritos = (int) ($fila['inscritos'] ?? 0);

        return [
            'total' => $total,
            'pagadores' => $pagadores,
            'inscritos' => $inscritos,
            'premio_1' => round($total * 0.70, 2),
            'premio_2' => round($total * 0.20, 2),
            'premio_3' => round($total * 0.10, 2),
        ];
    }

    public static function allUsuarios() {
        $query = "SELECT * FROM " . static::$tabla . " WHERE admin = 0";
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

}

