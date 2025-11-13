<?php
class Ikaslea {
    public $izena;
    public $notak = [];

    public function __construct($izena, $notak) {
        $this->izena = $izena;
        $this->notak = $notak;
    }
    // --- GETTERS --- se llaman $ikaslea->getIzena();
    public function getIzena() {
        return $this->izena;
    }

    public function getNotak() {
        return $this->notak;
    }

    // --- SETTERS ---  se llama $ikaslea->setIzena(variable);
    public function setIzena($izena) {
        $this->izena = $izena;
    }

    public function setNotak($notak) {
        // Opcional: validación para asegurarte de que es un array
        if (is_array($notak)) {
            $this->notak = $notak;
        } else {
            echo "<p style='color:red'>Errorea: notak array bat izan behar dira.</p>";
        }
    }

    public function erakutsi_notak() {
        echo "<h3>{$this->izena}-ren notak:</h3>";
        echo "<ul>";
        foreach ($this->notak as $ikasgaia => $nota) {
            echo "<li>$ikasgaia: $nota</li>";
        }
        echo "</ul>";
    }

    public function bataz_bestekoa() {
        $bataz = array_sum($this->notak) / count($this->notak);
        echo "<p>Bataz bestekoa: $bataz</p>";
    }
}