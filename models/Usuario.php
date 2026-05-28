<?php

namespace Model;

class Usuario extends ActiveRecord 
{

    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'email','nombre' ,'password','puntos','admin','aprobado'];
    public $id;
    public $email;
    public $nombre;
    public $password;
    public $puntos;
    public $admin;
    public $aprobado;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->email = $args['email'] ?? '';
        $this->nombre = $args['nombre'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->puntos = $args['puntos'] ?? '';
        $this->admin = $args['admin'] ?? '';
        $this->aprobado = $args['aprobado'] ?? '';
    }

    public function validar() {
        if(!$this->nombre) {
            self::setAlerta('error', 'El nombre es obligatorio');
        }
        if(!$this->email) {
            self::setAlerta('error', 'El email es obligatorio');
        }
        if(!$this->password) {
    }
        if(!$this->password) {
            self::setAlerta('error', 'La contraseña es obligatoria');
        }
        return self::$alertas;
    }

    public static function setCierraSesion($id, $empresa_id)
    {
        $query = "UPDATE usuarios";// Aqui debe cerrarse la sesion
        self::$db->query($query);
    }
}