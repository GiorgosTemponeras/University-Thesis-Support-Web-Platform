<?php
include "../database.php";

$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$kathigitis_id) exit("");


$res = $conn->query("SELECT fname, lname FROM kathigitis WHERE kathigitis_id=$kathigitis_id LIMIT 1");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $fname = htmlspecialchars($row['fname'], ENT_QUOTES, 'UTF-8');
    $lname = htmlspecialchars($row['lname'], ENT_QUOTES, 'UTF-8');
    echo "Καλώς ήρθες $fname $lname!";
} else {
    echo "Καλώς ήρθες!";
}
?>
