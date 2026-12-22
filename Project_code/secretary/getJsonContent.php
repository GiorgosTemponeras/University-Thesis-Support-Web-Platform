<?php
include "../database.php";

$id = (int)($_POST['id'] ?? 0);
if ($id === 0) {
    exit("Invalid file ID.");
}


$res = $conn->query("SELECT filename, filepath FROM uploaded_json WHERE id = $id LIMIT 1");
if (!$res || $res->num_rows === 0) {
    exit("File not found in database.");
}

$row = $res->fetch_assoc();
$filename = htmlspecialchars($row['filename'], ENT_QUOTES, 'UTF-8');
$filepath = $row['filepath'];


if (!file_exists($filepath)) {
    exit("File not found on server.");
}


$content = htmlspecialchars(file_get_contents($filepath), ENT_QUOTES, 'UTF-8');


echo '<div class="modal-content">
        <div class="modal-header">
            <h2>' . $filename . '</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <pre style="white-space: pre-wrap; word-wrap: break-word;">' . $content . '</pre>
        </div>
        <div class="modal-footer">
            <button class="info-btn close-btn">Close</button>
        </div>
      </div>';
?>


