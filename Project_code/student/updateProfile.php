<?php
include "../database.php";

$foititisAM   = (int)($_POST["foititis_AM"] ?? 0);
$email        = $_POST["email"] ?? "";
$mail_address = $_POST["mail_address"] ?? "";
$tel_number   = (int)($_POST["tel_number"] ?? 0);
$phone_number = (int)($_POST["phone_number"] ?? 0);

if ($foititisAM === 0) exit;

$sql = "UPDATE foititis SET 
            email = '".$conn->real_escape_string($email)."',
            mail_address = '".$conn->real_escape_string($mail_address)."',
            tel_number = $tel_number,
            phone_number = $phone_number
        WHERE foititis_AM = $foititisAM";
$conn->query($sql);

include "getProfile.php";
?>


