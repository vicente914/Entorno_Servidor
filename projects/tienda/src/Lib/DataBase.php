<?php
declare(strict_types=1);

namespace Lib;

use InvalidArgumentException;
use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;
final class DataBase{

    private ?PDO $connection = null;
    private ?PDOStatement $stmt = null;
    private static ?DataBase $instance = null;

    private readonly string $host;
    private readonly string $database;
    private readonly string $user;
    private readonly string $password;
    private readonly string $charset;


    private function __construct(){
        $this->host     = $_ENV['DB_HOST'];
        $this->database = $_ENV['DB_DATABASE'];
        $this->user     = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->charset  = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

        $this->connection = $this->connect();
        }

    private function connect(): PDO{
        try {
            // TODO: construye $dsn y el array $options (apartado 7.2)
            $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->database. ';charset=' . $this->charset;
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            // TODO: devuelve new PDO(...)
            $conexion = new PDO($dsn, $this->user, $this->password, $opciones);
            return $conexion;
        } 
        catch (PDOException $e) {
        // TODO: lanza RuntimeException con mensaje genérico y previous: $e
            //error_log('Error de conexión: ' . $e->getMessage());
            //http_response_code(500);
            throw new RuntimeException('No se pudo conectar a la base de datos.', previous: $e);
        }
    }
 
    public static function getInstancia(): static{
        // TODO: si self::$instance es null, créala con new static()
        // TODO: devuelve la instancia
        if(self::$instance === null){
            self::$instance = new static();
        }
        return self::$instance;
    }

    public function execute(string $sql, array $params = []): bool{
        // TODO: guarda en $this->stmt el resultado de $this->connection->prepare($sql)
        $this->stmt = $this->connection()->prepare($sql);

        foreach ($params as $key => $data) {
            // TODO (reto): valida que $data es un array con la clave 'value'
            if(!is_array($data) ||  !array_key_exists('value', $data)){
                throw new InvalidArgumentException("El parametro $key debe ser un array con la clave 'value'.");
            }
            
            $value = $data['value'];
            
            // TODO: $type = $data['type'] si existe; si no, deduce el tipo con match (true)
            $type = $data['type'] ?? match(true){
                $value === null => PDO::PARAM_NULL,
                is_bool($value) => PDO::PARAM_BOOL,
                is_int($value) => PDO::PARAM_INT,
                default => PDO::PARAM_STR,
            };

            // TODO: $this->stmt->bindValue($key, $value, $type);
            $this->stmt->bindValue($key, $value, $type);
        }
        // TODO: devuelve el resultado de execute() de la sentencia
        return $this->stmt->execute();
    }

    /** Todos los registros del último execute() como array asociativo. */
    public function fetchAll(): array{
        // TODO: si no hay $this->stmt, devuelve []
        if($this->stmt === null) return [];
        
        // TODO: lee todas las filas, cierra el cursor, pon $this->stmt a null y devuelve las filas
        $results = $this->stmt->fetchAll();
        $this->stmt->closeCursor();
        $this->stmt = null;

        return $results;
    }

    
    /** Siguiente registro del último execute(), o null si no quedan. */
    public function fetchRow(): array|null{
        // TODO: si no hay $this->stmt, devuelve null
        if($this->stmt === null) return null;
        
        // TODO: lee una fila. Si es false: cierra el cursor, stmt = null y devuelve null
        $fila = $this->stmt->fetch();
        if($fila === false){
            $this->stmt->closeCursor();
            $this->stmt = null;
            return null;
        }
        // TODO: si no, devuelve la fila
        return $fila;
        
    }

    /** ID del último registro insertado. */
    public function lastInsertId(): int{
        // TODO
        return (int) $this->connection()->lastInsertId();
    }
    
    /** Número de filas afectadas por el último execute(). */
    public function affectedRows(): int{
        // TODO: 0 si no hay sentencia activa
        return $this->stmt?->rowCount() ?? 0;
    }

    public function connection(){
        return $this->connection ?? throw new InvalidArgumentException("La conexion esta cerrada");
    }
    
    public function close(): void{
        $this->stmt = null;
        $this->connection = null;
        self::$instance = null;
    }
}