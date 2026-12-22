<?php
include "../../database.php";

$thema_id      = intval($_POST['thema_id'] ?? 0);
$GS_num        = trim($_POST['GS_num'] ?? "");
$GS_year       = intval($_POST['GS_year'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);

if (!$thema_id || !$GS_num || !$GS_year || !$kathigitis_id) {
    exit("ERROR: Λείπουν στοιχεία");
}


$stmt = $conn->prepare("
  INSERT INTO ap_data (secretary_id, kathigitis_id, thema_id, GS_num, GS_year, logos_akyrwshs)
  VALUES (NULL, ?, ?, ?, ?, 'apo_didaskwn')
");
$stmt->bind_param("iisi", $kathigitis_id, $thema_id, $GS_num, $GS_year);
$stmt->execute();
$stmt->close();


include "cancelDiploma.php";
