<?php
/**
 * Database Class - Handles DB connnection
 * Pattern Singleton to avoid multiple connections
 */
class Database {
    private static $instance = null;
    private $connection;
    
    /**
     * Private constructor to avoid direct instanciation
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
    
    /**
     * Prevents instance cloning
     */
    private function __clone() {}
    
    /**
     * Prevents instance deserialization
     */
    public function __wakeup() {
        throw new Exception("Impossible de désérialiser un singleton");
    }
    
    /**
     * Retunrs unique DB instance
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Returns PDO connection
     * @return PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Easy method to execute a SELECT request
     * @param string $query
     * @param array $params
     * @return array
     */
    public function query($query, $params = []) {
        try {
            $stmt = $this->connection->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erreur lors de l'exécution de la requête : " . $e->getMessage());
        }
    }
    
    /**
     * Easy method to execute a INSERT/UPDATE/DELETE request
     * @param string $query
     * @param array $params
     * @return bool
     */
    public function execute($query, $params = []) {
        try {
            $stmt = $this->connection->prepare($query);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            throw new Exception("Erreur lors de l'exécution de la requête : " . $e->getMessage());
        }
    }
    
    /**
     * Retunrs last inserted record's ID
     * @return string
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}