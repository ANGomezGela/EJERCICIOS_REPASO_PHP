<?php
class Partaideak {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllByTalde($taldeId) {
        $stmt = $this->db->getKonexioa()->prepare("SELECT * FROM partaideak WHERE taldea_id = ?");
        $stmt->bind_param("i", $taldeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $partaideak = [];
        while ($row = $result->fetch_assoc()) {
            $partaideak[] = $row;
        }
        $stmt->close();
        return $partaideak;
    }

    public function sortuPartaide($izena, $herrialdea, $taldeId) {
        $stmt = $this->db->getKonexioa()->prepare(
            "INSERT INTO partaideak (izena, herrialdea, taldea_id) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $izena, $herrialdea, $taldeId);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }

    public function ezabatuPartaide($id) {
        $stmt = $this->db->getKonexioa()->prepare("delete FROM partaideak WHERE id = ?");
        $stmt->bind_param("i", $id);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}