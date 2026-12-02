<?php 

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";

    private $database = "NeoNeo_Tsuki";

    public $conn = "";

    public function conect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($this->conn->connect_error) {
            die ("ERR.: " . $this->conn->connect_error);
        }

        return $this->conn;
        
    }

}



?>