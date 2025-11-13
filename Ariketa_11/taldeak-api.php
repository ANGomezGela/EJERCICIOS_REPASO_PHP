<?php
header("Content-Type: application/json");

// Incluir la clase de conexión
require 'DB.php';

// Crear instancia y conectar
$db = new DB();
$conn = $db->konektatu();

// Obtener el método HTTP
$method = $_SERVER["REQUEST_METHOD"];
// Obtener ID si se pasa por GET
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($method == "GET") {
    if ($id) {
        // Obtener un solo equipo por ID
        $stmt = $conn->prepare("SELECT * FROM taldea WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $taldea = $result->fetch_assoc();
            $stmt->close();

            // Ahora obtenemos los partaideak asociados
            $stmt2 = $conn->prepare("SELECT * FROM partaideak WHERE taldea_id = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $result2 = $stmt2->get_result();

            $partaideak = [];
            while ($row = $result2->fetch_assoc()) {
                $partaideak[] = $row;
            }
            $stmt2->close();

            // Añadimos los partaideak al array del equipo
            $taldea['partaideak'] = $partaideak;

            http_response_code(200);
            echo json_encode($taldea);
        } else {
            $stmt->close();
            http_response_code(404);
            echo json_encode(["error" => "Taldea ez da aurkitu"]);
        }
    } else {
        // Obtener todos los equipos (sin partaideak)
        $sql = "SELECT * FROM taldea";
        $result = $conn->query($sql);
        $taldeak = [];
        while ($row = $result->fetch_assoc()) {
            $taldeak[] = $row;
        }
        http_response_code(200);
        echo json_encode($taldeak);
    }
} elseif ($method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $izena = $data['izena'] ?? '';
    $puntuak = isset($data['puntuak']) ? intval($data['puntuak']) : 0;

    // Prepared statement para insertar
    $stmt = $conn->prepare("INSERT INTO taldea (izena, puntuak) VALUES (?, ?)");
    $stmt->bind_param("si", $izena, $puntuak);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["success" => "Taldea sortu da", "id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }

    $stmt->close();
} elseif ($method == "PUT") {
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "ID falta"]);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);
    $puntuak = isset($data['puntuak']) ? intval($data['puntuak']) : 0;

    // Prepared statement para actualizar
    $stmt = $conn->prepare("UPDATE taldea SET puntuak = ? WHERE id = ?");
    $stmt->bind_param("ii", $puntuak, $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode(["success" => "Puntuak eguneratu dira"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Taldea ez da aurkitu"]);
    }


    $stmt->close();
} elseif ($method == "DELETE") {
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "ID falta"]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM taldea WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode(["success" => "Taldea ezabatu da"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Taldea ez da aurkitu"]);
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode(["error" => "Method not supported."]);
}
