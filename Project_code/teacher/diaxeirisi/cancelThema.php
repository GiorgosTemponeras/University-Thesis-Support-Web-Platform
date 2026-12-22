<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitisId = intval($_POST['kathigitisId'] ?? 0);

if(!$thema_id || !$kathigitisId){
    exit("Λάθος δεδομένα.");
}


$stmt = $conn->prepare("SELECT * FROM themata WHERE thema_id=?");
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if(!$row){
    exit("Δεν βρέθηκε η διπλωματική.");
}


if($row['status'] === 'akyromeni'){
    exit("Η διπλωματική έχει ήδη ακυρωθεί.");
}


if($row['epivlepwn_id'] != $kathigitisId){
    exit("Μόνο ο επιβλέπων μπορεί να ακυρώσει την ανάθεση.");
}


$stmtDelInv = $conn->prepare("DELETE FROM invitations WHERE thema_id=?");
$stmtDelInv->bind_param("i", $thema_id);
$stmtDelInv->execute();


$row['status'] = 'akyromeni';
date_default_timezone_set('Europe/Athens');
$row['imerominia_akyromeni'] = date("Y-m-d H:i:s");

$insertCols = implode(",", array_keys($row));
$insertPlaceholders = implode(",", array_fill(0, count($row), "?"));
$insertTypes = str_repeat("s", count($row)); 

$stmtIns = $conn->prepare("INSERT INTO akyrwmena_themata ($insertCols) VALUES ($insertPlaceholders)");
$stmtIns->bind_param($insertTypes, ...array_values($row));
$stmtIns->execute();


$stmtDel = $conn->prepare("DELETE FROM themata WHERE thema_id=?");
$stmtDel->bind_param("i", $thema_id);
$stmtDel->execute();

echo "Η διπλωματική ακυρώθηκε, αρχειοθετήθηκε στον πίνακα akyrwmena_themata και οι σχετικές προσκλήσεις διαγράφηκαν.";
?>
