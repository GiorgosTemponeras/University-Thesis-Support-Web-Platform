<?php
include "../../database.php";  

$thema_id = intval($_POST['thema_id'] ?? 0);
if(!$thema_id) exit("ERROR: Missing thema_id");

$stmt = $conn->prepare("UPDATE themata SET check2='YES' WHERE thema_id=?");
$stmt->bind_param("i", $thema_id);

if($stmt->execute()){
    echo "OK";
} else {
    echo "ERROR: " . $conn->error;
}
?>
