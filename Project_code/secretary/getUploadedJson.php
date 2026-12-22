<?php
include "../database.php";

$secretary_id = (int)($_POST['secretary_id'] ?? 0);
if ($secretary_id === 0) exit("Invalid user ID");

$res = $conn->query("SELECT * FROM uploaded_json WHERE secretary_id = $secretary_id ORDER BY uploaded_at DESC");

while ($row = $res->fetch_assoc()) {
    $id = (int)$row['id'];
    $filename = htmlspecialchars($row['filename'], ENT_QUOTES, 'UTF-8');

    echo "<tr>
            <td>$filename</td>
            <td>
                <button class='show-btn' onclick='showJson($id)'>Show</button>
                <button class='delete-btn' onclick='deleteJson($id)'>Delete</button>
            </td>
          </tr>";
}
?>



