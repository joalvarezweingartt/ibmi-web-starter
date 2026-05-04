<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Neuraldev\Ibmi\Connectors\Db2Connector;

class Db2ConnectorTest extends TestCase {
    public function testCanBeInstanced(): void {
        \$connector = new Db2Connector('odbc:DSN=IBMI', 'user', 'pass');
        \$this->assertInstanceOf(Db2Connector::class, \$connector);
    }
    
    public function testConnectionString(): void {
        \$connector = new Db2Connector('odbc:DSN=IBMI', 'user', 'pass');
        \$refl = new ReflectionMethod(\$connector, 'connect');
        \$refl->setAccessible(true);
        
        \$this->expectException(\PDOException::class);
        \$refl->invoke(\$connector);
    }
}
