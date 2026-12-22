<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
if(!$thema_id) exit;


$sql = "
  (SELECT 
      thema_id, titlos, perigrafi, pdf_path, imerominia_ana8esis,
      imerominia_energi, imerominia_ypo_ejetash, ierominia_peratomenh,
      imerominia_akyromeni, status, bathmos, epivlepwn_id,
      kathigitis2_id, kathigitis3_id, foititis_AM,
      praktiko_pdf, nimerths_link
   FROM themata WHERE thema_id=?)
  UNION
  (SELECT 
      thema_id, titlos, perigrafi, pdf_path, imerominia_ana8esis,
      imerominia_energi, imerominia_ypo_ejetash, ierominia_peratomenh,
      imerominia_akyromeni, status, bathmos, epivlepwn_id,
      kathigitis2_id, kathigitis3_id, foititis_AM,
      praktiko_pdf, nimerths_link
   FROM akyrwmena_themata WHERE thema_id=?)
  LIMIT 1
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $thema_id, $thema_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if(!$row){ 
    echo "<p>Δεν βρέθηκε η διπλωματική.</p>"; 
    exit; 
}

function val($row, $key){ return htmlspecialchars($row[$key] ?? 'Δεν δόθηκε τιμή'); }

echo "<p><strong>Τίτλος:</strong> ".val($row,'titlos')."</p>";
echo "<p><strong>Περιγραφή:</strong> ".val($row,'perigrafi')."</p>";
echo "<p><strong>PDF:</strong> <a href='".val($row,'pdf_path')."' target='_blank' style='color:#218838;'>View PDF</a></p>";
echo "<p><strong>Status:</strong> ".val($row,'status')."</p>";
echo "<p><strong>Ημ/νία Ανάθεσης:</strong> ".val($row,'imerominia_ana8esis')."</p>";
echo "<p><strong>Ημ/νία Ενεργής:</strong> ".val($row,'imerominia_energi')."</p>";
echo "<p><strong>Ημ/νία Υπό Εξέταση:</strong> ".val($row,'imerominia_ypo_ejetash')."</p>";
echo "<p><strong>Ημ/νία Περατωμένη:</strong> ".val($row,'ierominia_peratomenh')."</p>";
echo "<p><strong>Ημ/νία Ακυρωμένη:</strong> ".val($row,'imerominia_akyromeni')."</p>";
echo "<p><strong>Βαθμός:</strong> ".val($row,'bathmos')."</p>";
echo "<p><strong>Επιβλέπων:</strong> ".val($row,'epivlepwn_id')."</p>";
echo "<p><strong>Καθηγητής 2:</strong> ".val($row,'kathigitis2_id')."</p>";
echo "<p><strong>Καθηγητής 3:</strong> ".val($row,'kathigitis3_id')."</p>";
echo "<p><strong>Φοιτητής AM:</strong> ".val($row,'foititis_AM')."</p>";
if(!empty($row['praktiko_pdf'])){
    echo "<p><strong>Πρακτικό PDF:</strong> <a href='../../uploads/praktika/".val($row,'praktiko_pdf')."' target='_blank' style='color:#218838;'>View Πρακτικό</a></p>";
}

if(!empty($row['nimerths_link'])){
    echo "<p><strong>Νίμερτης Link:</strong> <a href='".val($row,'nimerths_link')."' target='_blank' style='color:#218838;'>Άνοιγμα</a></p>";
}
echo "<p><button class='links' onclick='showLinks($thema_id)'>Σύνδεσμοι</button></p>";

$stmt->close();
$conn->close();
?>


