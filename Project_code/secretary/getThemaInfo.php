<?php
include "../database.php";

$id = (int)($_POST['thema_id'] ?? 0);
if ($id > 0) {
    $res = $conn->query("SELECT t.*, k1.fname AS epiv_fname, k1.lname AS epiv_lname,
                                k2.fname AS melos1_fname, k2.lname AS melos1_lname,
                                k3.fname AS melos2_fname, k3.lname AS melos2_lname
                         FROM themata t
                         LEFT JOIN kathigitis k1 ON t.epivlepwn_id = k1.kathigitis_id
                         LEFT JOIN kathigitis k2 ON t.kathigitis2_id = k2.kathigitis_id
                         LEFT JOIN kathigitis k3 ON t.kathigitis3_id = k3.kathigitis_id
                         WHERE t.thema_id = $id");
    if ($row = $res->fetch_assoc()) {

        $titlos = htmlspecialchars($row['titlos'], ENT_QUOTES, 'UTF-8');
        $perigrafi = htmlspecialchars($row['perigrafi'], ENT_QUOTES, 'UTF-8');
        $status = htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8');

        $now = new DateTime();
        $energiDate = $row['imerominia_energi'] ? new DateTime($row['imerominia_energi']) : null;
        $diff = $energiDate ? $energiDate->diff($now) : null;
        $timePassed = $diff ? "{$diff->days} ημέρες, {$diff->h} ώρες, {$diff->i} λεπτά" : "N/A";

       echo '<div class="modal-content">
        <div class="modal-header">
            <h2>' . $titlos . '</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <label>Περιγραφή:</label><div class="value">' . $perigrafi . '</div>
            <label>Status:</label><div class="value">' . $status . '</div>
            <label>Επιβλέπων:</label><div class="value">' . $row['epiv_fname'] . ' ' . $row['epiv_lname'] . '</div>
            <label>Μέλος 1:</label><div class="value">' . $row['melos1_fname'] . ' ' . $row['melos1_lname'] . '</div>
            <label>Μέλος 2:</label><div class="value">' . $row['melos2_fname'] . ' ' . $row['melos2_lname'] . '</div>
            <label>Χρόνος από ενεργό:</label><div class="value">' . $timePassed . '</div>
        </div>
        <div class="modal-footer">
            <button class="info-btn close-btn">Κλείσιμο</button>
        </div>
      </div>';


    } else {
        echo "<p>Δεν βρέθηκε το θέμα.</p>";
    }
}
?>


