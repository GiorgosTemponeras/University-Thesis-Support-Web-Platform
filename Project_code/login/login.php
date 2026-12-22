<?php
include __DIR__ . "/../database.php";  

header('Content-Type: application/json; charset=utf-8');

$type     = trim($_POST['type'] ?? "");
$username = trim($_POST['username'] ?? "");
$password = trim($_POST['password'] ?? "");


$tableMap = [
    "teacher"   => "kathigitis",
    "student"   => "foititis",
    "secretary" => "secretary"
];

if (!isset($tableMap[$type])) {
    echo json_encode(["status" => "error", "message" => "Λάθος τύπος χρήστη"]);
    exit;
}

$table = $tableMap[$type];


$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();

    
    $update = $conn->prepare("UPDATE $table SET password = ? WHERE email = ?");
    $update->bind_param("ss", $password, $username);
    $update->execute();

    
    $userId = null;
    if ($type === "teacher") {
        $userId = $row['kathigitis_id'];
    } elseif ($type === "student") {
        $userId = $row['foititis_AM'];
    } elseif ($type === "secretary") {
        $userId = $row['secretary_id'];
    }

    echo json_encode([
        "status"  => "success",
        "message" => "Καλωσήρθες " . $row['fname'] . " " . $row['lname'],
        "userId"  => $userId
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Δεν βρέθηκε ο χρήστης"]);
}



