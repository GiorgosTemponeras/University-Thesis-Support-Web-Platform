<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);

if (!$thema_id || !$kathigitis_id) {
    exit("ERROR: Μη έγκυρα δεδομένα.");
}


$q = "SELECT * FROM ejetasi WHERE thema_id=$thema_id LIMIT 1";
$res = $conn->query($q);
if (!$res || $res->num_rows === 0) {
    exit("ERROR: Ο φοιτητής δεν έχει συμπληρώσει τις πληροφορίες εξέτασης");
}

$exam = $res->fetch_assoc();


$ejetasi_id = $exam['ejetasi_id'];


if ($exam['epivlepwn_id'] != $kathigitis_id) {
    exit("ERROR: Δεν έχετε δικαίωμα για αυτή την ενέργεια.");
}


$resThema = $conn->query("SELECT titlos FROM themata WHERE thema_id=$thema_id");
$thema = $resThema->fetch_assoc();


$resFoit = $conn->query("SELECT fname, lname FROM foititis WHERE foititis_AM=".$exam['foititis_AM']);
$foit = $resFoit->fetch_assoc();


function getKathigitisName($id, $conn){
    if(!$id) return "-";
    $res = $conn->query("SELECT fname, lname FROM kathigitis WHERE kathigitis_id=$id");
    if($res && $res->num_rows>0){
        $row = $res->fetch_assoc();
        return $row['fname']." ".$row['lname'];
    }
    return "-";
}

$epivlepwn = getKathigitisName($exam['epivlepwn_id'], $conn);
$kath2 = getKathigitisName($exam['kathigitis2_id'], $conn);
$kath3 = getKathigitisName($exam['kathigitis3_id'], $conn);


$extraField = ($exam['tropos_ejetasis'] === 'dia_zwshs')
    ? "Αίθουσα: ".htmlspecialchars($exam['aithousa'] ?? '', ENT_QUOTES, 'UTF-8')
    : "Link εξέτασης: <a href='".htmlspecialchars($exam['link_ejetasis'] ?? '', ENT_QUOTES, 'UTF-8')."' target='_blank'>".htmlspecialchars($exam['link_ejetasis'] ?? '', ENT_QUOTES, 'UTF-8')."</a>";
?>

<div class="popupContent" data-ejetasi-id="<?= $ejetasi_id ?>">
    <h3>Ανακοίνωση Παρουσίασης</h3>
    <p><strong>Τίτλος:</strong> <?= htmlspecialchars($thema['titlos'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Φοιτητής:</strong> <?= htmlspecialchars($foit['fname']." ".$foit['lname'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Επιβλέπων:</strong> <?= $epivlepwn ?></p>
    <p><strong>Καθηγητής 2:</strong> <?= $kath2 ?></p>
    <p><strong>Καθηγητής 3:</strong> <?= $kath3 ?></p>
    <p><strong>Ημερομηνία Εξέτασης:</strong> <?= htmlspecialchars($exam['imarominia_ejetasis'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Τρόπος Εξέτασης:</strong> <?= htmlspecialchars($exam['tropos_ejetasis'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><?= $extraField ?></p>

    <?php if($exam['epivlepwn_id'] == $kathigitis_id): ?>
        <button id="composeAnnouncementBtn" data-exam-id="<?= $ejetasi_id ?>">Σύνθεση ανακοίνωσης</button>
    <?php endif; ?>

    <button id="closeExamPopup">Κλείσιμο</button>
</div>

