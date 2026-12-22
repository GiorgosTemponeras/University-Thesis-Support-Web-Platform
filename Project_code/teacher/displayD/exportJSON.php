<?php
include "../../database.php";

$teacher_id = intval($_GET['teacher_id'] ?? 0);
if (!$teacher_id) exit("Δεν βρέθηκε καθηγητής.");

header('Content-Type: application/json');

$sql = "SELECT * FROM themata 
        WHERE epivlepwn_id = ? OR kathigitis2_id = ? OR kathigitis3_id = ? 
        ORDER BY thema_id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $teacher_id, $teacher_id, $teacher_id);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = [
        'ID' => $row['thema_id'],
        'Τίτλος' => $row['titlos'] ?? 'Δεν δόθηκε τιμή',
        'Περιγραφή' => $row['perigrafi'] ?? 'Δεν δόθηκε τιμή',
        'PDF' => $row['pdf_path'] ?? 'Δεν δόθηκε τιμή',
        'Status' => $row['status'] ?? 'Δεν δόθηκε τιμή',
        'Ημ/νία Ανάθεσης' => $row['imerominia_ana8esis'] ?? 'Δεν δόθηκε τιμή',
        'Ημ/νία Ενεργής' => $row['imerominia_energi'] ?? 'Δεν δόθηκε τιμή',
        'Ημ/νία Υπό Εξέταση' => $row['imerominia_ypo_ejetash'] ?? 'Δεν δόθηκε τιμή',
        'Ημ/νία Περατωμένη' => $row['ierominia_peratomenh'] ?? 'Δεν δόθηκε τιμή',
        'Ημ/νία Ακυρωμένη' => $row['imerominia_akyromeni'] ?? 'Δεν δόθηκε τιμή',
        'Βαθμός' => $row['bathmos'] ?? 'Δεν δόθηκε τιμή',
        'Επιβλέπων' => $row['epivlepwn_id'] ?? 'Δεν δόθηκε τιμή',
        'Καθηγητής 2' => $row['kathigitis2_id'] ?? 'Δεν δόθηκε τιμή',
        'Καθηγητής 3' => $row['kathigitis3_id'] ?? 'Δεν δόθηκε τιμή',
        'Φοιτητής AM' => $row['foititis_AM'] ?? 'Δεν δόθηκε τιμή'
    ];
}

echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
exit;
?>
