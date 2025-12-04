<?php

$host = 'localhost';
$port = '5432';
$user = 'postgres';
$password = 'info2023';
$database = 'cine_je';

$pgsql_conn = pg_connect("host=$host port=$port dbname=$database user=$user password=$password");
if (!$pgsql_conn) {
    die("Error al conectarse con la base de datos: " . pg_last_error());
}

require_once("config.php");

class Conexion {
    public static $obj = null;
    public $conn;

    public function __construct() {
        global $host, $port, $user, $password, $database;
        $this->conn = pg_connect("host=$host port=$port dbname=$database user=$user password=$password");
        if (!$this->conn) {
            die("Error de conexion: " . pg_last_error());
        }
    }

    public static function getConexion() {
        if (self::$obj == null) {
            self::$obj = new Conexion();
        }
        return self::$obj->conn;
    }

    // INSERT | UPDATE
    public function ejecutar($sql) {
        $cx = self::getConexion();
        $result = pg_query($cx, $sql);
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    // SELECT
    public function consultar($sql) {
        $cx = self::getConexion();
        $result = pg_query($cx, $sql);
        if (!$result) {
            die("Error en la consulta: " . pg_last_error());
        }
        $resultado = array();
        while ($row = pg_fetch_array($result, null, PGSQL_ASSOC)) {
            $resultado[] = $row;
        }
        return $resultado;
    }

    public function __destruct() {
        pg_close($this->conn);
    }
}

?>
