<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
$title = $conn->real_escape_string($_POST['title'] ?? '');
$note_text = $conn->real_escape_string($_POST['note_text'] ?? '');

if($thema_id && $kathigitis_id && $title && $note_text){
    $sql = "INSERT INTO notes (thema_id, kathigitis_id, title, note_text) 
            VALUES ($thema_id, $kathigitis_id, '$title', '$note_text')";
    if($conn->query($sql)){
        echo "OK";
    } else {
        echo "DB Error: ".$conn->error;
    }
} else {
    echo "Missing required fields!";
}
?>

