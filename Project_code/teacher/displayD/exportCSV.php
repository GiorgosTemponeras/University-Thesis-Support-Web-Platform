<?php
include "../../database.php";

$teacher_id = intval($_GET['teacher_id'] ?? 0);
if (!$teacher_id) exit("Δεν βρέθηκε καθηγητής.");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="themata_export.csv"');

$output = fopen('php://output', 'w');


fputcsv($output, [
    "ID","Τίτλος","Περιγραφή","PDF","Status","Ημ/νία Ανάθεσης",
    "Ημ/νία Ενεργής","Ημ/νία Υπό Εξέταση","Ημ/νία Περατωμένη",
    "Ημ/νία Ακυρωμένη","Βαθμός","Επιβλέπων","Καθηγητής 2","Καθηγητής 3","Φοιτητής AM"
]);

$sql = "SELECT * FROM themata 
        WHERE epivlepwn_id = ? OR kathigitis2_id = ? OR kathigitis3_id = ? 
        ORDER BY thema_id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $teacher_id, $teacher_id, $teacher_id);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    fputcsv($output, [
        $row['thema_id'],
        $row['titlos'] ?? 'Δεν δόθηκε τιμή',
        $row['perigrafi'] ?? 'Δεν δόθηκε τιμή',
        $row['pdf_path'] ?? 'Δεν δόθηκε τιμή',
        $row['status'] ?? 'Δεν δόθηκε τιμή',
        $row['imerominia_ana8esis'] ?? 'Δεν δόθηκε τιμή',
        $row['imerominia_energi'] ?? 'Δεν δόθηκε τιμή',
        $row['imerominia_ypo_ejetash'] ?? 'Δεν δόθηκε τιμή',
        $row['ierominia_peratomenh'] ?? 'Δεν δόθηκε τιμή',
        $row['imerominia_akyromeni'] ?? 'Δεν δόθηκε τιμή',
        $row['bathmos'] ?? 'Δεν δόθηκε τιμή',
        $row['epivlepwn_id'] ?? 'Δεν δόθηκε τιμή',
        $row['kathigitis2_id'] ?? 'Δεν δόθηκε τιμή',
        $row['kathigitis3_id'] ?? 'Δεν δόθηκε τιμή',
        $row['foititis_AM'] ?? 'Δεν δόθηκε τιμή'
    ]);
}

$stmt->close();
$conn->close();
fclose($output);
exit;
?>
