<?php

class Plan
{
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "test", "3307");

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO plans (plan_name, description, price, duration, status)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssdss",
            $data['plan_name'],
            $data['description'],
            $data['price'],
            $data['duration'],
            $data['status']
        );

        return $stmt->execute();
    }

    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM plans ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>