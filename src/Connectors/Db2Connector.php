<?php
declare(strict_types=1);

namespace Neuraldev\Ibmi\Connectors;

class Db2Connector {
    private ?\PDO $connection = null;
    private string $dsn;
    private string $username;
    private string $password;
    
    public function __construct(string $dsn, string $username, string $password) {
        $this->dsn = $dsn;
        $this->username = $username;
        $this->password = $password;
    }
    
    public function connect(): \PDO {
        if ($this->connection === null) {
            $this->connection = new \PDO(
                $this->dsn,
                $this->username,
                $this->password,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]
            );
        }
        return $this->connection;
    }
    
    public function query(string $sql, array $params = []): array {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function execute(string $sql, array $params = []): int {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
    
    public function disconnect(): void {
        $this->connection = null;
    }
}
