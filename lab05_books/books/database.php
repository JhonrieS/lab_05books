<?php

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "library_db"; // you can change db name here

    protected $conn;

    public function connect() {
        $this->conn = new PDO(
            "mysql:host=$this->host;dbname=$this->dbname",
            $this->username,
            $this->password
        );
        return $this->conn;
    }
}
