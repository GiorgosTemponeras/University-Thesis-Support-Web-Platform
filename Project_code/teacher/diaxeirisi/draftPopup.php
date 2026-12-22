<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
if(!$thema_id) exit("Δεν βρέθηκε διπλωματική.");

$res = $conn->query("SELECT upload_id, dipl_pdf FROM upload WHERE thema_id=$thema_id LIMIT 1");
$row = $res->fetch_assoc();
if(!$row) exit("Δεν βρέθηκε PDF.");

$upload_id = $row['upload_id'];


$pdfPath = $row['dipl_pdf'] ?? '';
if ($pdfPath) {
    
    
$pdfPath = str_replace("C:\\wamp64\\www", "", $row['dipl_pdf']);
$pdfPath = str_replace("\\", "/", $pdfPath);


if ($pdfPath && $pdfPath[0] !== '/') {
    $pdfPath = '/' . $pdfPath;
}

}
$pdf = htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8');
?>
<div class="popup">
    <div class="popupContent">
        <h3>Προχειρο Κείμενο Φοιτητή</h3>
        <?php if($pdf): ?>
            <embed src="<?= $pdf ?>" type="application/pdf" width="100%" height="400px">
        <?php else: ?>
            <p>Δεν υπάρχει PDF διαθέσιμο.</p>
        <?php endif; ?>
        <button id="viewLinks" data-upload-id="<?= $upload_id ?>">Δες links</button>
        <button id="closePopup">Κλείσιμο</button>
    </div>
</div>


