<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$thema_id || !$kathigitis_id) exit("");


$res = $conn->query("SELECT note_id, title FROM notes WHERE thema_id=$thema_id AND kathigitis_id=$kathigitis_id ORDER BY note_id DESC");
?>
<div class="popup">
  <div class="popupContent">
    <h3>Νέα Σημείωση</h3>
    <label>Τίτλος:</label><br>
    <input type="text" id="noteTitle" maxlength="100"><br>
    <label>Κείμενο:</label><br>
    <textarea id="noteText" maxlength="300"></textarea><br>
    <button id="submitNote">Αποθήκευση</button>
    <button id="closePopup">Κλείσιμο</button>

    <div class="notesSelect">
      <label>Δες σημειώσεις:</label>
      <div id="notesList">
        <?php while($row = $res->fetch_assoc()): 
            $id = (int)$row['note_id'];
            $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
        ?>
          <button class="noteOption" data-id="<?= $id ?>"><?= $title ?></button>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>
