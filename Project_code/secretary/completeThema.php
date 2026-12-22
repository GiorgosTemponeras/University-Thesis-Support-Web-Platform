<?php
include "../database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thema_id = intval($_POST['thema_id']);

    
    $stmt = $conn->prepare("SELECT bathmos, nimerths_link FROM themata WHERE thema_id = ?");
    $stmt->bind_param("i", $thema_id);
    $stmt->execute();
    $stmt->bind_result($bathmos, $nimerths_link);
    $stmt->fetch();
    $stmt->close();

    if (!is_null($bathmos) && !empty($nimerths_link)) {
        
        $now = date("Y-m-d H:i:s");
        $stmt2 = $conn->prepare("UPDATE themata SET status='peratomeni', ierominia_peratomenh=? WHERE thema_id=?");
        $stmt2->bind_param("si", $now, $thema_id);
        $stmt2->execute();
        $stmt2->close();

        echo "Η μετάβαση σε περατωμένη έγινε επιτυχώς!";
    } else {
       
        echo "Δεν μπορείτε να περάσετε το θέμα σε περατωμένη γιατί το πεδίο βαθμός ή νιμερτης_link είναι κενό!";
    }
}
?>
