<?php
class Liburua {
    private $izena;
    private $egilea;

    public function __construct($izena, $egilea) {
        $this->izena = $izena;
        $this->egilea = $egilea;
    }

    public function getIzena() {
        return $this->izena;
    }

    public function getEgilea() {
        return $this->egilea;
    }
}