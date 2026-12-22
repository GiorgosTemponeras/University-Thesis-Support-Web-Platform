<?php
include "../database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ap = isset($_POST['AP']) ? intval($_POST['AP']) : null;
    $thema_id = intval($_POST['thema_id'] ?? 0);
    $secretary_id = intval($_POST['secretary_id'] ?? 0);

    if ($thema_id === 0 || $secretary_id === 0) {
        echo "Λείπουν δεδομένα.";
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO ap_data (AP, thema_id, secretary_id)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE AP = VALUES(AP), secretary_id = VALUES(secretary_id)
    ");
    $stmt->bind_param("iii", $ap, $thema_id, $secretary_id);

    if ($stmt->execute()) {
        echo "Ο ΑΠ καταχωρήθηκε επιτυχώς.";
    } else {
        echo "Σφάλμα: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

