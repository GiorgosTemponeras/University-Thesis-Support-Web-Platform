<?php
include __DIR__ . "/../../database.php";

$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);
if (!$kathigitis_id) exit;

$stmt = $conn->prepare("
    SELECT id, title, description, pdf_path 
    FROM diplomatikes 
    WHERE kathigitis_id = ? 
    ORDER BY id ASC
");
$stmt->bind_param("i", $kathigitis_id);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $id = (int)$row['id'];
    $title = htmlspecialchars($row['title']);
    $desc = htmlspecialchars($row['description']);
    $pdf = htmlspecialchars($row['pdf_path']);

    echo "<tr>
        <td>$id</td>
        <td>$title</td>
        <td>$desc</td>
        <td><a href='$pdf' target='_blank'>View PDF</a></td>
        <td><button class='assign-btn' onclick='assignDiploma($id)'>Επιλογή</button></td>
      </tr>";

}
$stmt->close();
$conn->close();
?>

