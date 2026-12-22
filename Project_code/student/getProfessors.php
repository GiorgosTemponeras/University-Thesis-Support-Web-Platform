<?php
include "../database.php";

$thema_id   = (int)($_POST["thema_id"] ?? 0);
$foititisAM = (int)($_POST["foititis_AM"] ?? 0);

if ($thema_id <= 0 || $foititisAM <= 0) exit;


$res = $conn->query("SELECT epivlepwn_id, kathigitis2_id, kathigitis3_id 
                     FROM themata 
                     WHERE thema_id=$thema_id LIMIT 1");

$exclude = [];
if ($res && $res->num_rows) {
    $row = $res->fetch_assoc();
    foreach ($row as $val) {
        if (!is_null($val)) $exclude[] = (int)$val;
    }
}
$excludeList = $exclude ? implode(",", $exclude) : "0";


$invitedRes = $conn->query("SELECT kathigitis_id FROM invitations 
                            WHERE thema_id=$thema_id AND answer IN ('accept','not_answered')");
$invited = [];
if ($invitedRes && $invitedRes->num_rows) {
    while($r = $invitedRes->fetch_assoc()) {
        $invited[] = (int)$r['kathigitis_id'];
    }
}
$invitedList = $invited ? implode(",", $invited) : "0";


$combinedExcl = "$excludeList, $invitedList";


$q = "SELECT kathigitis_id, fname, lname 
      FROM kathigitis 
      WHERE kathigitis_id NOT IN ($combinedExcl)
      ORDER BY lname, fname";
$res2 = $conn->query($q);

while ($row = $res2->fetch_assoc()) {
    $id   = (int)$row["kathigitis_id"];
    $name = htmlspecialchars($row["fname"]." ".$row["lname"], ENT_QUOTES, "UTF-8");

    echo "<tr>
        <td>$id</td>
        <td>$name</td>
        <td><button data-kath-id='$id'>Send</button></td>
      </tr>";

}
?>
