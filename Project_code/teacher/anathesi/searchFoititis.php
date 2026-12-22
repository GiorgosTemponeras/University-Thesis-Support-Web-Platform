<?php
include __DIR__ . "/../../database.php";

$query = $_POST['query'] ?? "";
if (!$query) exit;

$queryLike = "%$query%";
$stmt = $conn->prepare("
    SELECT foititis_AM, fname, lname, email 
    FROM foititis 
    WHERE foititis_AM LIKE ? OR CONCAT(fname,' ',lname) LIKE ?
");
$stmt->bind_param("ss", $queryLike, $queryLike);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $am = (int)$row['foititis_AM'];
    $fname = htmlspecialchars($row['fname']);
    $lname = htmlspecialchars($row['lname']);
    $email = htmlspecialchars($row['email']);


    $check = $conn->prepare("
        SELECT thema_id, epivlepwn_id, status 
        FROM themata 
        WHERE foititis_AM = ?
    ");
    $check->bind_param("i", $am);
    $check->execute();
    $hasAssignment = $check->get_result()->fetch_assoc();
    $check->close();

    echo "<div class='foititis-card'>
            <span class='foititis-info'>$am - $fname $lname - $email</span>";

    if ($hasAssignment) {
    echo "<button class='btn-cancel' onclick='cancelAssignment($am)'>Αναίρεση</button>";
} else {
    echo "<button class='btn-assign' onclick='selectFoititis($am)'>Ανάθεση</button>";
}


    echo "</div>";
}
$stmt->close();
$conn->close();
?>










