<?php
require_once __DIR__ . '/../core/Database.php';

class Admin {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection(); // use connect method
    }

    public function getAllPlans() {
        $sql = "SELECT * FROM plans";
        $result = $this->conn->query($sql);

        if($result && $result->num_rows > 0){
            return $result->fetch_all(MYSQLI_ASSOC); // return array
        }
        return [];
    }
}
?>