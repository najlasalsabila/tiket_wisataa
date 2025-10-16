<?php
class User {
    private $conn;
    function __construct($conn) {
        $this->conn = $conn;
    }

    function register($nama, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO user (nama, email, password) VALUES ('$nama', '$email', '$hash')";
        return $this->conn->query($query);
    }

    function login($email, $password) {
        $query = "SELECT * FROM user WHERE email='$email'";
        $result = $this->conn->query($query);
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            if (password_verify($password, $data['password'])) {
                return $data;
            }
        }
        return false;
    }
}
?>
