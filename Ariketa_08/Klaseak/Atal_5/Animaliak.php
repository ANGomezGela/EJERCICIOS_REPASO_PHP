<?php
// ===== Interfaz =====
interface ZarataEgin {
    public function esan();
}

// ===== Klaseak =====
class Katua implements ZarataEgin {
    public function esan() {
        echo "<p>Katua: MIAU!</p>";
    }
}

class Txakurra implements ZarataEgin {
    public function esan() {
        echo "<p>Txakurra: GUAU!</p>";
    }
}
