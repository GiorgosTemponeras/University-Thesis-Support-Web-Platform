<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
$goal = floatval($_POST['bathmos_goal'] ?? -1);
$time = floatval($_POST['bathmos_time'] ?? -1);
$quality = floatval($_POST['bathmos_quality'] ?? -1);
$overall = floatval($_POST['bathmos_overall'] ?? -1);

if (!$thema_id || !$kathigitis_id) {
    exit("ERROR: Missing IDs");
}

foreach ([$goal, $time, $quality, $overall] as $v) {
    if ($v < 0 || $v > 10) {
        exit("ERROR: Βαθμοί πρέπει να είναι 0-10");
    }
}


$stmt = $conn->prepare("
    INSERT INTO bathmoi (thema_id, kathigitis_id, bathmos_goal, bathmos_time, bathmos_quality, bathmos_overall)
    VALUES (?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        bathmos_goal=VALUES(bathmos_goal),
        bathmos_time=VALUES(bathmos_time),
        bathmos_quality=VALUES(bathmos_quality),
        bathmos_overall=VALUES(bathmos_overall)
");
$stmt->bind_param("iidddd", $thema_id, $kathigitis_id, $goal, $time, $quality, $overall);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "ERROR: " . $conn->error;
}
