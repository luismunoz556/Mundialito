<?php
namespace Model;
class ActiveRecord {

    // Base DE DATOS
    protected static $db;
    protected static $tabla = '';
    protected static $columnasDB = [];
    
    // Columnas para búsqueda - Si está vacío, usa todas las columnas de texto disponibles
    protected static $columnasBusqueda = [];

    // Alertas y Mensajes
    protected static $alertas = [];
    
    // Definir la conexión a la BD - includes/database.php
    public static function setDB($database) {
        self::$db = $database;
    }

    // Obtener la conexión a la BD
    public static function getDB() {
        return self::$db;
    }

    public static function setAlerta($tipo, $mensaje) {
        static::$alertas[$tipo][] = $mensaje;
    }

    // Validación
    public static function getAlertas() {
        return static::$alertas;
    }

    public function validar() {
        static::$alertas = [];
        return static::$alertas;
    }

    // Consulta SQL para crear un objeto en Memoria
    public static function consultarSQL($query) {
        // Consultar la base de datos
        $resultado = self::$db->query($query);
        // Iterar los resultados
        $array = [];
        while($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // liberar la memoria
        $resultado->free();

        // retornar los resultados
        return $array;
    }

    // Crea el objeto en memoria que es igual al de la BD
    protected static function crearObjeto($registro) {
        $objeto = new static;
        //debuguear($registro);
        foreach($registro as $key => $value ) {
            if(property_exists( $objeto, $key  )) {
                $objeto->$key = $value;
            }
        }

        return $objeto;
    }

    // Identificar y unir los atributos de la BD
    public function atributos() {
        $atributos = [];
        foreach(static::$columnasDB as $columna) {
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
    }

    // Sanitizar los datos antes de guardarlos en la BD
    public function sanitizarAtributos() {
        $atributos = $this->atributos();
        $sanitizado = [];
       //debuguear($atributos);
        foreach($atributos as $key => $value ) {
            // Manejar null correctamente - no usar escape_string con null
            if(is_null($value)) {
                $sanitizado[$key] = null;
            } else {
                $sanitizado[$key] = self::$db->escape_string($value);
            }
        }
       // debuguear($sanitizado);
        return $sanitizado;
    }

    // Sincroniza BD con Objetos en memoria
    public function sincronizar($args=[]) { 
        foreach($args as $key => $value) {
          if(property_exists($this, $key) && !is_null($value)) {
            $this->$key = $value;
          }
        }
        
        // Verificar empresa_id solo si la propiedad existe en el objeto
        if(property_exists($this, 'empresa_id')) {
          if (empty($this->empresa_id) && isset($_SESSION['empresa_id'])) {
            $this->empresa_id = $_SESSION['empresa_id'];
          }
        }
    }

    // Registros - CRUD
    public function guardar() {
        $resultado = '';
        //debuguear($this);
        if(!is_null($this->id)) {
            // actualizar
            $resultado = $this->actualizar();
        } else {
            // Creando un nuevo registro
            $resultado = $this->crear();
        }
        return $resultado;
    }

    // Todos los registros por empresa
    public static function all() {
        $query = "SELECT * FROM " . static::$tabla ;
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    // Paginación - Obtener registros con límite y offset
    public static function paginate($limit, $offset) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE empresa_id = " . $_SESSION['empresa_id'] . " LIMIT {$limit} OFFSET {$offset}";
        return self::consultarSQL($query);
    }

    // Contar total de registros (útil para paginación)
    public static function total() {
        $query = "SELECT COUNT(*) as total FROM " . static::$tabla . " WHERE empresa_id = " . $_SESSION['empresa_id'];
        $resultado = self::$db->query($query);
        $fila = $resultado->fetch_assoc();
        $resultado->free();
        return (int) $fila['total'];
    }

    // Búsqueda con paginación - Obtener registros que coincidan con el término de búsqueda
    // Usa $columnasBusqueda si está definido, sino usa todas las columnas de texto disponibles
    public static function search($termino, $limit, $offset, $columnas = []) {
        $empresa_id = $_SESSION['empresa_id'];
        $terminoEscapado = self::$db->escape_string($termino);
        
        // Si no se especifican columnas, usar las definidas en $columnasBusqueda o todas las de texto
        if (empty($columnas)) {
            // Si el modelo tiene columnas de búsqueda definidas, usarlas
            if (!empty(static::$columnasBusqueda)) {
                $columnas = static::$columnasBusqueda;
            } else {
                // Si no, usar todas las columnas de texto disponibles
                $columnas = static::$columnasDB;
                // Filtrar solo columnas de texto (excluir id, activo, empresa_id, etc.)
                $columnas = array_filter($columnas, function($col) {
                    return !in_array($col, ['id', 'activo', 'empresa_id', 'fecha_creacion', 'imagen']);
                });
            }
        }
        
        // Construir condiciones LIKE para cada columna
        $condiciones = [];
        foreach ($columnas as $columna) {
            $condiciones[] = "{$columna} LIKE '%{$terminoEscapado}%'";
        }
        
        // Construir WHERE: solo filtrar por empresa_id si el modelo tiene esa columna
        $whereConditions = "WHERE (" . implode(' OR ', $condiciones) . ")";
        if (in_array('empresa_id', static::$columnasDB) && isset($_SESSION['empresa_id'])) {
            $whereConditions = "WHERE empresa_id = {$empresa_id} AND (" . implode(' OR ', $condiciones) . ")";
        }
        
        $query = "SELECT * FROM " . static::$tabla . " {$whereConditions} LIMIT {$limit} OFFSET {$offset}";
        
        return self::consultarSQL($query);
    }

    // Contar total de registros que coinciden con la búsqueda
    public static function searchTotal($termino, $columnas = []) {
        $empresa_id = $_SESSION['empresa_id'];
        $terminoEscapado = self::$db->escape_string($termino);
        
        // Si no se especifican columnas, usar las definidas en $columnasBusqueda o todas las de texto
        if (empty($columnas)) {
            // Si el modelo tiene columnas de búsqueda definidas, usarlas
            if (!empty(static::$columnasBusqueda)) {
                $columnas = static::$columnasBusqueda;
            } else {
                // Si no, usar todas las columnas de texto disponibles
                $columnas = static::$columnasDB;
                // Filtrar solo columnas de texto (excluir id, activo, empresa_id, etc.)
                $columnas = array_filter($columnas, function($col) {
                    return !in_array($col, ['id', 'activo', 'empresa_id', 'fecha_creacion', 'imagen']);
                });
            }
        }
        
        // Construir condiciones LIKE para cada columna
        $condiciones = [];
        foreach ($columnas as $columna) {
            $condiciones[] = "{$columna} LIKE '%{$terminoEscapado}%'";
        }
        
        // Construir WHERE: solo filtrar por empresa_id si el modelo tiene esa columna
        $whereConditions = "WHERE (" . implode(' OR ', $condiciones) . ")";
        if (in_array('empresa_id', static::$columnasDB) && isset($_SESSION['empresa_id'])) {
            $whereConditions = "WHERE empresa_id = {$empresa_id} AND (" . implode(' OR ', $condiciones) . ")";
        }
        
        $query = "SELECT COUNT(*) as total FROM " . static::$tabla . " {$whereConditions}";
        
        $resultado = self::$db->query($query);
        $fila = $resultado->fetch_assoc();
        $resultado->free();
        return (int) $fila['total'];
    }

    // Todos los registros de la empresa
    public static function allData() {
        $query = "SELECT * FROM " . static::$tabla . " WHERE empresa_id = " . $_SESSION['empresa_id'];
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    public static function allDataAdmin() {
        $query = "SELECT * FROM " . static::$tabla;
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    // Busca un registro por su id
    public static function find($id) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE id = {$id}";
        $resultado = self::consultarSQL($query);
        return array_shift( $resultado ) ;
    }

    public static function where($campo, $valor) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE ". $campo . " = '{$valor}'";
      //  debuguear($query);
        $resultado = self::consultarSQL($query);
        return array_shift( $resultado ) ;
    }

    // Obtener Registros con cierta cantidad
    public static function get($limite) {
        $query = "SELECT * FROM " . static::$tabla . " LIMIT {$limite}";
        $resultado = self::consultarSQL($query);
        return array_shift( $resultado ) ;
    }

    // crea un nuevo registro
    public function crear() {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();
        // Insertar en la base de datos
        $query = " INSERT INTO " . static::$tabla . " ( ";
        $query .= join(', ', array_keys($atributos));
        $query .= " ) VALUES (";
        // Construir valores manejando NULL correctamente
        $valores = [];
        foreach($atributos as $key => $value) {
            if(is_null($value) || $value === '') {
                // Convertir cadenas vacías a NULL para campos numéricos
                // Si el campo termina en '_id' o es un campo numérico conocido, convertir a NULL
                if($value === '' && (strpos($key, '_id') !== false || in_array($key, ['cantidad', 'precio', 'saldo', 'monto']))) {
                    $valores[] = "NULL";
                } elseif(is_null($value)) {
                    $valores[] = "NULL";
                } else {
                    $valores[] = "'" . $value . "'";
                }
            } else {
                $valores[] = "'" . $value . "'";
            }
        }
        $query .= join(", ", $valores);
        $query .= ") ";
        // Resultado de la consulta
        $resultado = self::$db->query($query);
        return [
           'resultado' =>  $resultado,
           'id' => self::$db->insert_id
        ];
    }

    // Actualizar el registro
    public function actualizar() {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        // Iterar para ir agregando cada campo de la BD, manejando NULL correctamente
        $valores = [];
        foreach($atributos as $key => $value) {
            if(is_null($value)) {
                $valores[] = "{$key}=NULL";
            } else {
                $valores[] = "{$key}='{$value}'";
            }
        }

        // Consulta SQL
        $query = "UPDATE " . static::$tabla ." SET ";
        $query .=  join(', ', $valores );
        $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
        $query .= " LIMIT 1 "; 
        // Actualizar BD
        $resultado = self::$db->query($query);
        return $resultado;
    }

    // Eliminar un Registro por su ID
    public function eliminar() {
        $query = "DELETE FROM "  . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
        $resultado = self::$db->query($query);
        return $resultado;
    }

    public static function joinMultiple($tabela1, $campo1, $tabela2, $campo2,$valor2,$tabela3='', $campo3='',$valor3='') {
        $query = "SELECT  ";
        $query .= " C1.*,C2.".$valor2;
        if($tabela3) {
            $query .= " C3.".$valor3;
        }
        $query .= " FROM " . $tabela1 . " C1 ";
        $query .= " JOIN " . $tabela2 . " C2 ON C1." . $campo1 . " = C2." . $campo2 . " ";
        if($tabela3) {
            $query .= " JOIN " . $tabela3 . " C3 ON C1." . $campo1 . " = C3." . $campo3 . " ";
        }
        //debuguear($query);
        $resultado = self::consultarSQL($query);
        return $resultado;

    }

    public static function buscaCampoValor($campo,$llave,$valor) {
        $query = "SELECT ".$campo." FROM " . static::$tabla  ." WHERE ". $llave . " = '{$valor}' AND empresa_id = " . $_SESSION['empresa_id'];
        //debuguear($query);
        $resultado = self::$db->query($query);
        
        if($resultado && $resultado->num_rows > 0) {
            $registro = $resultado->fetch_assoc();
            $resultado->free();
            return $registro[$campo] ?? null;
        }
        
        return null;
    }
    
    public static function activos($campo){
        $query = "SELECT * FROM " . static::$tabla . " WHERE {$campo} = 1 AND empresa_id = " . $_SESSION['empresa_id'];
        return self::consultarSQL($query);
    }

    public function setImagen($imagen) {
        if(!is_null($this->id)) { 
            //Elimina la imagen previa
            $this->borrarImagen();
        }

        
        if($imagen) {
            $this->imagen = $imagen;
        }
    }

    //Elimina Archivo
    public function borrarImagen() {
        $existe = file_exists(CARPETA_IMAGENES.$this->imagen);
        if($existe) {
            unlink(CARPETA_IMAGENES.$this->imagen);
        }
    }

    public static function validarCodigo($codigo) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE codigo = '{$codigo}' AND empresa_id = " . $_SESSION['empresa_id'];
        $resultado = self::consultarSQL($query);
        if ($resultado) {
            return false;
        }
        return true;   
    }

    public static function obtenerSiguienteCodigo($prefijo, $empresa_id) {
        $query = "SELECT codigo FROM " . static::$tabla . " WHERE codigo LIKE '{$prefijo}%' AND empresa_id = {$empresa_id} ORDER BY CAST(SUBSTRING(codigo, " . (strlen($prefijo) + 1) . ") AS UNSIGNED) DESC LIMIT 1";
        $resultado = self::$db->query($query);
        //debuguear($prefijo);
        if ($resultado && $resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $ultimoCodigo = $fila['codigo'];
            // Extraer el número del último código
            $numero = intval(substr($ultimoCodigo, strlen($prefijo)));
            $siguienteNumero = $numero + 1;
        } else {
            // Si no hay códigos, empezar desde 1
            $siguienteNumero = 1;
        }
    
    
        // Formatear el número con ceros a la izquierda (ej: 001, 002, etc.)
        $numeroFormateado = str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
        //debuguear($numeroFormateado);
        return  $numeroFormateado;
        //debuguear($prefijo);
    }

    // Iniciar transacción
    public static function beginTransaction() {
        self::$db->begin_transaction();
    }

    // Confirmar transacción
    public static function commit() {
        self::$db->commit();
    }

    // Revertir transacción
    public static function rollback() {
        self::$db->rollback();
    }

  
     public static function idPorCodigo($codigo) {
        $query = "SELECT id FROM " . static::$tabla . " WHERE codigo = '{$codigo}' AND empresa_id = " . $_SESSION['empresa_id'];
        $resultado = self::$db->query($query);
        if($resultado && $resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            return $fila['id'];
        }
        return null;
    }

}