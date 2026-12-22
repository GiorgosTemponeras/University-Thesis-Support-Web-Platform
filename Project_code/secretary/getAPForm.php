<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thema_id = intval($_POST['thema_id']);
    $secretary_id = intval($_POST['secretary_id']);
}
?>
<span class="close">&times;</span>
<h2>Καταχώρηση ΑΠ</h2>
<form id="apForm">
    <input type="hidden" name="thema_id" value="<?php echo $thema_id; ?>">
    <input type="hidden" name="secretary_id" value="<?php echo $secretary_id; ?>">

    <label for="apNumber">Αριθμός ΑΠ:</label>
    <input type="number" id="apNumber" name="AP" required>

    <button type="submit" class="info-btn">Αποθήκευση</button>
</form>
