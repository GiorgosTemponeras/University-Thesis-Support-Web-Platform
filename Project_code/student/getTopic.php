<?php
include "../database.php";


$foititisAM = (int)($_POST["foititis_AM"] ?? 0);
if ($foititisAM === 0) exit;


$res = $conn->query("
    SELECT t.thema_id, t.titlos, t.status, t.foititis_AM, t.perigrafi, t.pdf_path,
           k1.fname AS prof1, k2.fname AS prof2, k3.fname AS prof3,
           TIMESTAMPDIFF(DAY, t.imerominia_ana8esis, NOW()) AS days_since
    FROM themata t
    LEFT JOIN kathigitis k1 ON t.epivlepwn_id = k1.kathigitis_id
    LEFT JOIN kathigitis k2 ON t.kathigitis2_id = k2.kathigitis_id
    LEFT JOIN kathigitis k3 ON t.kathigitis3_id = k3.kathigitis_id
    WHERE t.foititis_AM = $foititisAM
    ORDER BY t.thema_id ASC
");

while ($row = $res->fetch_assoc()) {
    $id = (int)$row["thema_id"];
    $titlos = htmlspecialchars($row["titlos"], ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars($row["status"], ENT_QUOTES, 'UTF-8');
    $perigrafi = htmlspecialchars($row["perigrafi"], ENT_QUOTES, 'UTF-8');
    $pdf = htmlspecialchars($row["pdf_path"], ENT_QUOTES, 'UTF-8');
    $days = (int)$row["days_since"];
    $prof1 = htmlspecialchars($row["prof1"] ?? "", ENT_QUOTES, 'UTF-8');
    $prof2 = htmlspecialchars($row["prof2"] ?? "", ENT_QUOTES, 'UTF-8');
    $prof3 = htmlspecialchars($row["prof3"] ?? "", ENT_QUOTES, 'UTF-8');

    echo "<tr>
        <td>$id</td>
        <td>$titlos</td>
        <td>$status</td>
        <td>$prof1, $prof2, $prof3</td>
        <td>$days</td>
        <td>
            <a href='$pdf' target='_blank'>View PDF</a><br>
            <small>$perigrafi</small>
        </td>
    </tr>";
}
?>




