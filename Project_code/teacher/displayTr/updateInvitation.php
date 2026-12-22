<?php
include "../../database.php";


$inv_id = intval($_POST['invitation_id'] ?? 0);
$action = $_POST['action'] ?? '';
$now = date("Y-m-d H:i:s");

if (!$inv_id || !in_array($action, ['accept','reject'])) {
    exit("invalid");
}


$stmt = $conn->prepare("SELECT * FROM invitations WHERE invitation_id=?");
$stmt->bind_param("i", $inv_id);
$stmt->execute();
$inv = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$inv) exit("not_found");

if ($action === "accept") {
    $foititisAM = (int)$inv['foititis_AM'];
    $kath_id    = (int)$inv['kathigitis_id'];

    
    $stmt = $conn->prepare("SELECT * FROM themata WHERE foititis_AM=?");
    $stmt->bind_param("i", $foititisAM);
    $stmt->execute();
    $thema = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$thema) exit("no_thema");

    $thema_id = (int)$thema['thema_id'];
    $k2 = $thema['kathigitis2_id'];
    $k3 = $thema['kathigitis3_id'];

    if (empty($k2)) {
        $stmt = $conn->prepare("UPDATE themata SET kathigitis2_id=? WHERE thema_id=?");
        $stmt->bind_param("ii", $kath_id, $thema_id);
        $stmt->execute();
        $stmt->close();
    } elseif (empty($k3)) {
        $stmt = $conn->prepare("UPDATE themata SET kathigitis3_id=? WHERE thema_id=?");
        $stmt->bind_param("ii", $kath_id, $thema_id);
        $stmt->execute();
        $stmt->close();
    } else {
        
        $stmt = $conn->prepare("UPDATE invitations SET answer='reject', imerominia_reject=? WHERE invitation_id=?");
        $stmt->bind_param("si", $now, $inv_id);
        $stmt->execute();
        $stmt->close();
        echo "full_reject";
        exit;
    }

  
    $stmt = $conn->prepare("UPDATE invitations SET answer='accept', imerominia_accept=? WHERE invitation_id=?");
    $stmt->bind_param("si", $now, $inv_id);
    $stmt->execute();
    $stmt->close();

    
    $sql = "SELECT epivlepwn_id, kathigitis2_id, kathigitis3_id FROM themata WHERE thema_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $thema_id);
    $stmt->execute();
    $t2 = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!empty($t2['epivlepwn_id']) && !empty($t2['kathigitis2_id']) && !empty($t2['kathigitis3_id'])) {
        $stmt = $conn->prepare("UPDATE themata SET status='energi', imerominia_energi=? WHERE thema_id=?");
        $stmt->bind_param("si", $now, $thema_id);
        $stmt->execute();
        $stmt->close();
    }

    echo "ok";
}
elseif ($action === "reject") {
    $stmt = $conn->prepare("UPDATE invitations SET answer='reject', imerominia_reject=? WHERE invitation_id=?");
    $stmt->bind_param("si", $now, $inv_id);
    $stmt->execute();
    $stmt->close();
    echo "ok";
}
?>

