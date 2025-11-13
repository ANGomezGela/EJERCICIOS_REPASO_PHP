<?php
class Taldea {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllTaldeak() {
        $emaitza = $this->db->getKonexioa()->query("SELECT * FROM taldea");
        if (!$emaitza) die("Errorea: ezin izan dira taldeen datuak eskuratu.");

        $taldeak = [];
        while ($row = $emaitza->fetch_assoc()) {
            $taldeak[] = $row;
        }
        return $taldeak;
    }

    public function getTaldeaById($id) {
        $stmt = $this->db->getKonexioa()->prepare("SELECT * FROM taldea WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        $taldea = null;
        if ($result->num_rows > 0) {
            $taldea = $result->fetch_assoc();
        }
        return $taldea;
    }

    public function sortuTaldea($izena, $puntuak = 0) {
        $stmt = $this->db->getKonexioa()->prepare("INSERT INTO taldea (izena, puntuak) VALUES (?, ?)");
        $stmt->bind_param("si", $izena, $puntuak);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }

    public function ezabatuTaldea($id) {
        $stmt = $this->db->getKonexioa()->prepare("delete FROM taldea WHERE id = ?");
        $stmt->bind_param("i", $id);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }

    public function updatePuntuak($id, $puntuak) {
        $stmt = $this->db->getKonexioa()->prepare("UPDATE taldea SET puntuak = ? WHERE id = ?");
        $stmt->bind_param("ii", $puntuak, $id);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}
