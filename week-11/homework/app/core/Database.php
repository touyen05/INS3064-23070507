<?php
class Database {
    private static ?Database $instance = null;
    private PDO $connection;
    private function __construct() {
        $cfg = require dirname(__DIR__, 2) . '/config/database.php';
        $dsn = 'mysql:host='.$cfg['host'].';dbname='.$cfg['name'].';charset=utf8mb4';
        $this->connection = new PDO($dsn,$cfg['user'],$cfg['password'],[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false
        ]);
    }
    public static function getInstance(): Database { return self::$instance ??= new self(); }
    public function getConnection(): PDO { return $this->connection; }
    private function __clone() {}
}
