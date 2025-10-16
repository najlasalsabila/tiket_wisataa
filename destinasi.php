<?php
require_once "config.php";

class Destinasi extends Database {
    public function getAll() {
        $query = "SELECT * FROM destinasi";
        return $this->conn->query($query);
    }
}
?>
