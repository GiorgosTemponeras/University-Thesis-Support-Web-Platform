<?php
include __DIR__ . "/../../database.php";

header('Content-Type: application/json; charset=utf-8');

$diploma_id   = intval($_POST['diploma_id'] ?? 0);
$foititis_AM  = intval($_POST['foititis_AM'] ?? 0);
$epivlepwn_id = intval($_POST['kathigitis_id'] ?? 0);

$response = ["success" => false, "message" => "Αποτυχία ανάθεσης"];

if ($diploma_id > 0 && $foititis_AM > 0 && $epivlepwn_id > 0) {
    
    
    $stmt = $conn->prepare("SELECT etos, ECTS FROM foititis WHERE foititis_AM = ?");
    $stmt->bind_param("i", $foititis_AM);
    $stmt->execute();
    $res = $stmt->get_result();
    $foititis = $res->fetch_assoc();
    $stmt->close();

    if (!$foititis) {
        echo json_encode(["success" => false, "message" => "❌ Ο φοιτητής δεν βρέθηκε."]);
        exit;
    }

    
    if ($foititis['etos'] < 5) {
        echo json_encode(["success" => false, "message" => "❌ Ο φοιτητής δεν είναι στο 5ο έτος."]);
        exit;
    }
    if ($foititis['ECTS'] < 220) {
        echo json_encode(["success" => false, "message" => "❌ Ο φοιτητής δεν έχει τουλάχιστον 220 ECTS."]);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO themata (titlos, perigrafi, pdf_path, imerominia_ana8esis, foititis_AM, epivlepwn_id, kathigitis2_id, kathigitis3_id)
        SELECT title, description, pdf_path, NOW(), ?, ?, NULL, NULL
        FROM diplomatikes
        WHERE id = ?
    ");
    $stmt->bind_param("iii", $foititis_AM, $epivlepwn_id, $diploma_id);
    
    if ($stmt->execute()) {
        $response = ["success" => true, "message" => "✅ Η ανάθεση ολοκληρώθηκε με επιτυχία!"];
    } else {
        $response = ["success" => false, "message" => "❌ Σφάλμα κατά την ανάθεση."];
    }

    $stmt->close();
}

$conn->close();
echo json_encode($response);
?>



