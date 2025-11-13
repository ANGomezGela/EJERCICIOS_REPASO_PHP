
<?php
class Produktua {
    public $izenburua;
    public $prezioa;

    public function __construct($izenburua, $prezioa) {
        $this->izenburua = $izenburua;
        $this->prezioa = $prezioa;
    }

    public function aukeratu($kopurua) {
        $this->pantailaratu($kopurua);
    }

    public function pantailaratu($kopurua) {
        $prezioFinala = $this->prezioa * $kopurua;
        echo "<p>{$this->izenburua} (x$kopurua) prezio finala: $prezioFinala €</p>";
    }
}
