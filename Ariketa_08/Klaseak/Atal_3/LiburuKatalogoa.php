<?php
class LiburuKatalogoa {
    private $liburuak = [];

    public function gehitu($liburua) {
        $this->liburuak[] = $liburua;
    }

    public function katalogoaBistaratu() {
        echo "<h3>Liburu katalogoa:</h3>";
        echo "<ul>";
        foreach ($this->liburuak as $liburua) {
            echo "<li>{$liburua->getIzena()} - {$liburua->getEgilea()}</li>";
        }
        echo "</ul>";
    }
}
