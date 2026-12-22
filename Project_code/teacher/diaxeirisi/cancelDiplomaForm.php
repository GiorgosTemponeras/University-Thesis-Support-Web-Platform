<?php
$thema_id = intval($_POST['thema_id'] ?? 0);
if (!$thema_id) exit("ERROR: Δεν δόθηκε thema_id");
?>

<div class="popup-box">
  <h3>Ακύρωση Διπλωματικής</h3>
  <form id="cancelDiplomaForm">
    <input type="hidden" name="thema_id" value="<?php echo $thema_id; ?>">

    <label>Αριθμός ΓΕ:</label>
    <input type="text" name="GS_num" required><br>

    <label>Έτος ΓΕ:</label>
    <input type="number" name="GS_year" min="2000" max="2100" required><br>

    <div style="margin-top:10px;">
      <button type="submit">Υποβολή</button>
      <button type="button" id="cancelPopupBtn">Ακύρωση</button>
    </div>
  </form>
</div>
