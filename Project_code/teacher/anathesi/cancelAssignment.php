<?php
include "../../database.php";

$foititis_AM = intval($_POST['foititis_AM'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);

$sql = "DELETE FROM themata WHERE foititis_AM=$foititis_AM AND epivlepwn_id=$kathigitis_id AND status='ypo_anathesi'";
if($conn->query($sql)) echo "Η ανάθεση αναιρέθηκε!";
else echo "Δεν ήταν δυνατή η αναιρέση.";
?>

