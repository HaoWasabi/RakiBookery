<?php
/**
 * DatabaseStub.php
 *
 * Stub class Database để bootstrap.php không cần kết nối DB thật.
 * Load trước tất cả các test.
 */

class Database
{
    private static ?self $instance = null;
    private \PDO $conn;

    private function __construct()
    {
        // SQLite in-memory — không cần MySQL, không cần credentials
        $this->conn = new \PDO('sqlite::memory:');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        return $this->conn;
    }
}
