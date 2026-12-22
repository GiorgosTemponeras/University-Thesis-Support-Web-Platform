<?php
include "../../database.php";

$ejetasi_id = intval($_POST['ejetasi_id'] ?? 0);
$anakoinwsh = $_POST['anakoinwsh'] ?? '';

if(!$ejetasi_id || !$anakoinwsh){
    exit("ERROR: Missing data.");
}

$stmt = $conn->prepare("UPDATE ejetasi SET anakoinwsh=? WHERE ejetasi_id=?");
$stmt->bind_param("si", $anakoinwsh, $ejetasi_id);
if($stmt->execute()){
    echo "OK";
} else {
    echo "ERROR: ".$conn->error;
}
$stmt->close();
?>

