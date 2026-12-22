<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
if (!$thema_id) {
    exit("No thema_id provided");
}


$res = $conn->query("SELECT * FROM themata WHERE thema_id=$thema_id LIMIT 1");
$row = $res->fetch_assoc();
if (!$row) {
    exit("Διπλωματική δεν βρέθηκε");
}


$ana8esis_date = new DateTime($row['imerominia_ana8esis']);
$today = new DateTime();
$interval = $today->diff($ana8esis_date);
$years_passed = (int)$interval->y;

if ($years_passed < 2) {
    
    echo "Η διπλωματική έχει ανατεθεί πριν λιγότερο από 2 χρόνια και δεν μπορεί να ακυρωθεί.";
    exit;
}


$row['status'] = 'akyromeni'; 


$cols = array_keys($row);
$colsList = implode(",", $cols);
$placeholders = implode(",", array_map(function($col){
    return $col === 'imerominia_akyromeni' ? 'NOW()' : '?';
}, $cols));

$stmtInsert = $conn->prepare("INSERT INTO akyrwmena_themata ($colsList) VALUES ($placeholders)");


$values = [];
$types = '';
foreach($cols as $col){
    if($col === 'imerominia_akyromeni') continue;
    $values[] = $row[$col];
    $types .= 's'; 
}

if(count($values) > 0){
    $stmtInsert->bind_param($types, ...$values);
}

$stmtInsert->execute();
$stmtInsert->close();


$conn->query("DELETE FROM themata WHERE thema_id=$thema_id");


$conn->query("DELETE FROM invitations WHERE thema_id=$thema_id");

echo "Η διπλωματική ακυρώθηκε και αρχειοθετήθηκε επιτυχώς.";
?>


