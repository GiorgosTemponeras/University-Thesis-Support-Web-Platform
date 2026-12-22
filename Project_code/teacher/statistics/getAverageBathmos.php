<?php
include "../../database.php";

$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$kathigitis_id) exit(json_encode(["epivlepwn"=>0, "kath2_3"=>0]));


$stmt = $conn->prepare("
    SELECT AVG(bathmos) AS avg_bathmos
    FROM themata
    WHERE epivlepwn_id = ?
");
$stmt->bind_param("i", $kathigitis_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$avg_epivlepwn = floatval($res['avg_bathmos'] ?? 0);
$stmt->close();


$stmt = $conn->prepare("
    SELECT AVG(bathmos) AS avg_bathmos
    FROM themata
    WHERE kathigitis2_id = ? OR kathigitis3_id = ?
");
$stmt->bind_param("ii", $kathigitis_id, $kathigitis_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$avg_kath2_3 = floatval($res['avg_bathmos'] ?? 0);
$stmt->close();

echo json_encode([
    "epivlepwn" => $avg_epivlepwn,
    "kath2_3"  => $avg_kath2_3
]);
?>
