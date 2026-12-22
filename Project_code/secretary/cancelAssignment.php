<?php
include "../database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thema_id = intval($_POST['thema_id']);
    $secretary_id = intval($_POST['secretary_id']);
    $GS_num = $_POST['GS_num'] ?? null;
    $GS_year = $_POST['GS_year'] ?? null;
    
    
    $logos_akyrwshs = !empty($_POST['logos_akyrwshs']) ? $_POST['logos_akyrwshs'] : 'apo_secretary';

    
    $stmtCheck = $conn->prepare("SELECT ap_id FROM ap_data WHERE thema_id = ? AND secretary_id = ?");
    $stmtCheck->bind_param("ii", $thema_id, $secretary_id);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        
        $stmtUpdate = $conn->prepare("UPDATE ap_data SET GS_num = ?, GS_year = ?, logos_akyrwshs = ? WHERE thema_id = ? AND secretary_id = ?");
        $stmtUpdate->bind_param("sssii", $GS_num, $GS_year, $logos_akyrwshs, $thema_id, $secretary_id);
        $stmtUpdate->execute();
        $stmtUpdate->close();
    } else {
       
        $stmtInsert = $conn->prepare("INSERT INTO ap_data (secretary_id, thema_id, GS_num, GS_year, logos_akyrwshs) VALUES (?, ?, ?, ?, ?)");
        $stmtInsert->bind_param("iisss", $secretary_id, $thema_id, $GS_num, $GS_year, $logos_akyrwshs);
        $stmtInsert->execute();
        $stmtInsert->close();
    }

    $stmtCheck->close();

    
$stmtSelect = $conn->prepare("SELECT * FROM themata WHERE thema_id=?");
$stmtSelect->bind_param("i", $thema_id);
$stmtSelect->execute();
$res = $stmtSelect->get_result();
$row = $res->fetch_assoc();
$stmtSelect->close();

if($row){
    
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

    
    $stmtDel = $conn->prepare("DELETE FROM themata WHERE thema_id=?");
    $stmtDel->bind_param("i", $thema_id);
    $stmtDel->execute();
    $stmtDel->close();
}


    echo "Η ακύρωση ανάθεσης αποθηκεύτηκε επιτυχώς!";
}
?>

