<?php
require_once "Pertsona.php";

class IrakaslePertsona extends Pertsona {
    public function aurkeztu() {
        echo "<p>Ni {$this->izen_abizenak} naiz, eta {$this->rola} naiz.</p>";
    }
}