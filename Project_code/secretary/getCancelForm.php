<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thema_id = intval($_POST['thema_id']);
    $secretary_id = intval($_POST['secretary_id']);
}
?>

<span class="close">&times;</span>
<h2>Ακύρωση Ανάθεσης</h2>
<form id="cancelForm" onsubmit="return false;">
    <input type="hidden" name="thema_id" value="<?php echo $thema_id; ?>">
    <input type="hidden" name="secretary_id" value="<?php echo $secretary_id; ?>">

    <label for="gsNumber">Αριθμός GS:</label>
    <input type="number" id="gsNumber" name="GS_num" required>

    <label for="gsYear">Έτος GS:</label>
    <input type="number" id="gsYear" name="GS_year" required>

    <div style="margin-top:10px;">
        <button type="submit" class="info-btn">Αποθήκευση</button>
        <button type="button" class="delete-btn" id="cancelBtn">Ακύρωση</button>
    </div>
</form>
