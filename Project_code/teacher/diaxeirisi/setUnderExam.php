<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
if (!$thema_id) {
    exit("No thema_id provided");
}


$sql = "UPDATE themata 
        SET status='ypo_ejetash', imerominia_ypo_ejetash=NOW() 
        WHERE thema_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $thema_id);

if ($stmt->execute()) {
    echo "Η διπλωματική άλλαξε σε Υπο εξέταση.";
} else {
    echo "Σφάλμα κατά την αλλαγή της διπλωματικής: " . $conn->error;
}
?>



