<?php
include "../../database.php";

$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$kathigitis_id) {
    echo json_encode(["epivlepwn" => 0, "kath2_3" => 0]);
    exit;
}


$stmt = $conn->prepare("
    SELECT COUNT(*) AS cnt
    FROM themata
    WHERE epivlepwn_id = ?
      AND (status IS NULL OR status != 'ypo_anathesi')
");
$stmt->bind_param("i", $kathigitis_id);
$stmt->execute();
$epiv = $stmt->get_result()->fetch_assoc();
$stmt->close();


$stmt = $conn->prepare("
    SELECT COUNT(*) AS cnt
    FROM themata
    WHERE (kathigitis2_id = ? OR kathigitis3_id = ?)
      AND (status IS NULL OR status != 'ypo_anathesi')
");
$stmt->bind_param("ii", $kathigitis_id, $kathigitis_id);
$stmt->execute();
$k23 = $stmt->get_result()->fetch_assoc();
$stmt->close();


echo json_encode([
    "epivlepwn" => intval($epiv['cnt']),
    "kath2_3" => intval($k23['cnt'])
]);
?>



