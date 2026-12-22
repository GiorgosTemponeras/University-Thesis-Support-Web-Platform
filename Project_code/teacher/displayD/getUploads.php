<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
if (!$thema_id) exit;

$stmt = $conn->prepare("SELECT * FROM upload WHERE thema_id = ?");
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$res = $stmt->get_result();

$uploads = [];
while($row = $res->fetch_assoc()) {
    $upload_id = (int)$row['upload_id'];

    
    $pdfPath = $row['dipl_pdf'] ?? '';
    if ($pdfPath) {
        
        $pdfPath = str_replace("C:\\wamp64\\www", "", $pdfPath);
        
        $pdfPath = str_replace("\\", "/", $pdfPath);
        
        if ($pdfPath[0] !== '/') {
            $pdfPath = '/' . $pdfPath;
        }
    } else {
        $pdfPath = "Δεν δόθηκε σύνδεσμος";
    }
    $pdf = htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8');

    
    $stmt2 = $conn->prepare("SELECT dipl_link FROM upload_links WHERE upload_id = ?");
    $stmt2->bind_param("i", $upload_id);
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    $links = [];
    while($link_row = $res2->fetch_assoc()) {
        $links[] = htmlspecialchars($link_row['dipl_link'] ?? 'Δεν δόθηκε σύνδεσμος', ENT_QUOTES, 'UTF-8');
    }

    $uploads[] = ['pdf'=>$pdf, 'links'=>$links];
    $stmt2->close();
}

if(empty($uploads)) {
    echo "<p>Δεν υπάρχουν συνδέσεις για αυτή τη διπλωματική.</p>";
} else {
    foreach($uploads as $u) {
        echo "<p><strong>PDF:</strong> <a href='".$u['pdf']."' target='_blank' style='color:#218838;'>".$u['pdf']."</a></p>";
        if(empty($u['links'])) {
            echo "<p>Δεν δόθηκε σύνδεσμος</p>";
        } else {
            echo "<ul>";
            foreach($u['links'] as $l) {
                echo "<li><a href='$l' target='_blank' style='color:#218838;'>$l</a></li>";
            }
            echo "</ul>";
        }
    }
}

$stmt->close();
$conn->close();
?>
