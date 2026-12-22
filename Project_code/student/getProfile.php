<?php
include "../database.php";

$foititisAM = $_POST["foititis_AM"] ?? 0;
$foititisAM = (int)$foititisAM;
if ($foititisAM === 0) exit;

$res = $conn->query("SELECT * FROM foititis WHERE foititis_AM = $foititisAM LIMIT 1");
if ($res && $res->num_rows) {
    $row = $res->fetch_assoc();
    $am = (int)$row["foititis_AM"];
    $email = htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8');
    $mail = htmlspecialchars($row["mail_address"], ENT_QUOTES, 'UTF-8');
    $tel = (int)$row["tel_number"];
    $phone = (int)$row["phone_number"];

    echo "<div class='profile-card'>
        <p><strong>AM:</strong> $am</p><br>
        <p><strong>Email:</strong> $email</p><br>
        <p><strong>Mail Address:</strong> $mail</p><br>
        <p><strong>Σταθερό:</strong> $tel</p><br>
        <p><strong>Κινητό:</strong> $phone</p><br>
        <button class='edit' onclick='openProfileModal($am,\"$email\",\"$mail\",$tel,$phone)'>Επεξεργασία</button>
    </div>";
}
?>



