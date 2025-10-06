<?php

class Database {
    private $server_name     = 'localhost';
    private $username        ='root' ;
    private $password        = 'root'; //use 'root' if you are MAMP user
    private $db_name         = 'the_company';
    protected $conn;

    public function __construct(){
        $this->conn = new mysqli($this->server_name, $this->username, $this->password, $this->db_name);

        if($this->conn->connect_error){
            die("Unable to connect to the datevase: " . $this->conn->connect_error);
        }
    }
}






?>