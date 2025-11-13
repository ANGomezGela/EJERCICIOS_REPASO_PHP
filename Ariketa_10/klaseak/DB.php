<?php
class DB {
    private $konexioa;
    private $user;
    private $host;
    private $pass;
    private $db;

    public function __construct()
    {
        $this->user = "root";
        $this->host = "localhost";
        $this->pass = "";
        $this->db = "hackaton";
    }

    public function konektatu() {
        $this->konexioa = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->konexioa->connect_errno) {
            die("Konexio errorea: " . $this->konexioa->connect_error);
        }
        return $this->konexioa;
    }

    public function getKonexioa() {
        return $this->konexioa;
    }

    public function __destruct() {
        if ($this->konexioa) {
            $this->konexioa->close();
        }
    }
}