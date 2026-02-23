<?php
class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        $this->connection = new mysqli("localhost", "root", "", "subscription-project");

        if ($this->connection->connect_error) {
            die("DB Connection Failed: " . $this->connection->connect_error);
        }
    }

    public static function getConnection()
    {
        if (!self::$instance) {
            self::$instance = new Database();
        }

        return self::$instance->connection;
    }
}
?>