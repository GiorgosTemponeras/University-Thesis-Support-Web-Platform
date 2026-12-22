<?php
include "../database.php";

$id = (int)($_POST['thema_id'] ?? 0);

if ($id > 0) {
    $res = $conn->query("SELECT * FROM themata WHERE thema_id = $id");
    if ($row = $res->fetch_assoc()) {
        $titlos = htmlspecialchars($row['titlos'], ENT_QUOTES, 'UTF-8');
        $perigrafi = htmlspecialchars($row['perigrafi'], ENT_QUOTES, 'UTF-8');
        $status = htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8');

        echo "<h2>Διαχείριση Θέματος</h2>
              <form id='manageThemaForm'>
                <input type='hidden' name='thema_id' value='{$id}'>
                <label>Τίτλος:</label>
                <input type='text' name='titlos' value='{$titlos}' required><br><br>

                <label>Περιγραφή:</label>
                <textarea name='perigrafi' rows='4'>{$perigrafi}</textarea><br><br>

                <label>Status:</label>
                <select name='status'>
                    <option value='energi' " . ($status === 'energi' ? 'selected' : '') . ">Ενεργή</option>
                    <option value='ypo_ejetash' " . ($status === 'ypo_ejetash' ? 'selected' : '') . ">Υπό Εξέταση</option>
                    <option value='oloklirothike' " . ($status === 'oloklirothike' ? 'selected' : '') . ">Ολοκληρώθηκε</option>
                </select><br><br>

                <button type='submit' class='save-btn'>Αποθήκευση</button>
              </form>";
    } else {
        echo "<p>Δεν βρέθηκε το θέμα.</p>";
    }
} else {
    echo "<p>Μη έγκυρο αίτημα.</p>";
}
?>
