<?php
abstract class Pertsona {
    protected $izen_abizenak;
    protected $rola;

    public function __construct($izen_abizenak, $rola) {
        $this->izen_abizenak = $izen_abizenak;
        $this->rola = $rola;
    }

    abstract public function aurkeztu();
}