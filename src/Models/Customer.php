<?php
declare(strict_types=1);

namespace Neuraldev\Ibmi\Models;

use Neuraldev\Ibmi\Connectors\Db2Connector;

class Customer {
    private Db2Connector \$db;
    
    public function __construct(Db2Connector \$db) {
        \$this->db = \$db;
    }
    
    public function find(int \$id): ?array {
        \$results = \$this->db->query(
            'SELECT custno, custname, custphone, custbal FROM customers WHERE custno = ?',
            [\$id]
        );
        return \$results[0] ?? null;
    }
    
    public function search(string \$term): array {
        return \$this->db->query(
            'SELECT custno, custname, custbal FROM customers WHERE custname LIKE ?',
            ['%' . \$term . '%']
        );
    }
    
    public function create(array \$data): bool {
        \$this->db->execute(
            'INSERT INTO customers (custno, custname, custphone, custbal) VALUES (?, ?, ?, ?)',
            [\$data['custno'], \$data['name'], \$data['phone'] ?? '', \$data['balance'] ?? 0]
        );
        return true;
    }
    
    public function updateBalance(int \$custNo, float \$amount): bool {
        \$this->db->execute(
            'UPDATE customers SET custbal = custbal + ? WHERE custno = ?',
            [\$amount, \$custNo]
        );
        return true;
    }
    
    public function all(): array {
        return \$this->db->query('SELECT custno, custname, custbal FROM customers ORDER BY custname');
    }
}
