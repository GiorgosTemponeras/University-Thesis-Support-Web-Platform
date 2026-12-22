<?php

include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitisId = intval($_POST['kathigitisId'] ?? 0);


if(!$thema_id){
    echo "<p>Δεν βρέθηκε διπλωματική.</p>";
    exit;
}


$sql = "SELECT i.invitation_id, i.kathigitis_id, i.answer, i.imerominia_prosk, i.imerominia_accept, i.imerominia_reject,
               k.fname, k.lname
        FROM invitations i
        JOIN kathigitis k ON i.kathigitis_id = k.kathigitis_id
        WHERE i.thema_id = ? AND i.kathigitis_id <> ?
        ORDER BY i.invitation_id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $thema_id, $kathigitisId);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 0){
    echo "<p>Δεν υπάρχουν προσκλήσεις για αυτή τη διπλωματική.</p>";
    $stmt->close();
    $conn->close();
    exit;
}

$html = "<div style='overflow:auto; max-height:60vh;'><table style='width:100%; border-collapse:collapse;'>
<thead>
  <tr style='background:#f2f2f2;'>
    <th style='padding:8px; text-align:left;'>Όνομα</th>
    <th style='padding:8px; text-align:center;'>Καθ. ID</th>
    <th style='padding:8px; text-align:center;'>Απάντηση</th>
    <th style='padding:8px; text-align:left;'>Ημερομηνίες</th>
  </tr>
</thead><tbody>";

while($row = $res->fetch_assoc()){
    $kid   = (int)$row['kathigitis_id'];
    $name  = htmlspecialchars($row['fname'] . ' ' . $row['lname'], ENT_QUOTES, 'UTF-8');
    $answer = $row['answer'] ?? 'not_answered';

    $prosk = !empty($row['imerominia_prosk']) ? htmlspecialchars($row['imerominia_prosk']) : '-';
    $acc   = !empty($row['imerominia_accept']) ? htmlspecialchars($row['imerominia_accept']) : '-';
    $rej   = !empty($row['imerominia_reject']) ? htmlspecialchars($row['imerominia_reject']) : '-';

    
    if($answer === 'not_answered'){
        $dates = "Ημ/νία πρόσκλησης: $prosk";
    } elseif($answer === 'accept'){
        $dates = "Ημ/νία πρόσκλησης: $prosk<br>Ημ/νία αποδοχής: $acc";
    } else { 
        $dates = "Ημ/νία πρόσκλησης: $prosk<br>Ημ/νία άρνησης: $rej";
    }

    $html .= "<tr style='border-top:1px solid #eee;'>
                <td style='padding:8px;'>$name</td>
                <td style='padding:8px; text-align:center;'>$kid</td>
                <td style='padding:8px; text-align:center; text-transform:capitalize;'>".htmlspecialchars($answer)."</td>
                <td style='padding:8px;'>$dates</td>
              </tr>";
}

$html .= "</tbody></table></div>";

echo $html;

$stmt->close();
$conn->close();
?>
