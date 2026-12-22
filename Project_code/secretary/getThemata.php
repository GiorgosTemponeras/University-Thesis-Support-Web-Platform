<?php
include "../database.php";

$res = $conn->query("SELECT * FROM themata WHERE status IN ('energi','ypo_ejetash') ORDER BY thema_id ASC");

if ($res->num_rows > 0) {
    echo '<h1>Προβολή Θεμάτων</h1>';
    echo '<table>
            <thead>
                <tr><th>Τίτλος</th><th>Ενέργειες</th></tr>
            </thead>
            <tbody>';
    while ($row = $res->fetch_assoc()) {
        $id = (int)$row['thema_id'];
        $titlos = htmlspecialchars($row['titlos'], ENT_QUOTES, 'UTF-8');
        $status = $row['status'];
        echo "<tr>
                <td>{$titlos}</td>
                <td>
                    <button class='info-btn' data-id='{$id}'>Info</button>
                    <button class='manage-btn' data-id='{$id}' data-status='{$row['status']}'>Διαχείριση</button>


                </td>
              </tr>";
    }
    echo '</tbody></table>';
} else {
    echo '<p>Δεν βρέθηκαν θέματα.</p>';
}
?>


