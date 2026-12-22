<?php
include "../../database.php";


$kath_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$kath_id) {
    exit("not_logged_in");
}

$sql = "SELECT i.invitation_id, i.foititis_AM, t.titlos 
        FROM invitations i 
        JOIN themata t ON i.foititis_AM = t.foititis_AM
        WHERE i.answer = 'not_answered'
          AND i.kathigitis_id = ?
        ORDER BY i.invitation_id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $kath_id);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $inv_id = (int)$row['invitation_id'];
    $am     = htmlspecialchars($row['foititis_AM']);
    $titlos = htmlspecialchars($row['titlos']);

    echo "<tr>
            <td>$am</td>
            <td>$titlos</td>
            <td>
                <button class='accept' onclick='updateInvitation($inv_id, \"accept\")'>Αποδοχή</button>
                <button class='reject' onclick='updateInvitation($inv_id, \"reject\")'>Απόρριψη</button>
            </td>
          </tr>";
}
$stmt->close();
$conn->close();
?>



