<?php
include "../database.php";

$id = (int)($_POST['id'] ?? 0);
if ($id === 0) {
    exit("Invalid file ID.");
}


$res = $conn->query("SELECT filepath FROM uploaded_json WHERE id = $id LIMIT 1");
if ($res && $row = $res->fetch_assoc()) {
    $filepath = $row['filepath'];
    if (file_exists($filepath)) {
        unlink($filepath); 
    }
}


$conn->query("DELETE FROM uploaded_json WHERE id = $id");
?>
