<?php
header('Content-Type: application/json');
include "../../database.php";

$thema_id = intval($_GET['thema_id'] ?? 0);
if (!$thema_id) { echo json_encode(['success'=>false]); exit; }


$sql = "SELECT t.*, 
               f.fname AS foititis_fname, f.lname AS foititis_lname,
               k1.fname AS epivlepwn_fname, k1.lname AS epivlepwn_lname,
               k2.fname AS kathigitis2_fname, k2.lname AS kathigitis2_lname,
               k3.fname AS kathigitis3_fname, k3.lname AS kathigitis3_lname,
               e.imarominia_ejetasis, e.aithousa, e.link_ejetasis
        FROM themata t
        JOIN foititis f ON t.foititis_AM = f.foititis_AM
        JOIN kathigitis k1 ON t.epivlepwn_id = k1.kathigitis_id
        LEFT JOIN kathigitis k2 ON t.kathigitis2_id = k2.kathigitis_id
        LEFT JOIN kathigitis k3 ON t.kathigitis3_id = k3.kathigitis_id
        LEFT JOIN ejetasi e ON e.thema_id = t.thema_id
        WHERE t.thema_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();

echo json_encode(['success'=>true, 'data'=>$data], JSON_UNESCAPED_UNICODE);
?>
