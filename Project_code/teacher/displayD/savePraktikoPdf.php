<?php
header('Content-Type: application/json');
include "../../database.php";


$thema_id = intval($_POST['thema_id'] ?? 0);
if (!$thema_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid thema_id']);
    exit;
}

if (!isset($_FILES['praktiko_pdf']) || $_FILES['praktiko_pdf']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    exit;
}


$uploadDir = "../../uploads/praktika/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);


$filename = "praktiko_thema_" . $thema_id . "_" . time() . ".pdf";
$filepath = $uploadDir . $filename;


if (!move_uploaded_file($_FILES['praktiko_pdf']['tmp_name'], $filepath)) {
    echo json_encode(['success' => false, 'message' => 'Failed to save file']);
    exit;
}


$stmt = $conn->prepare("UPDATE themata SET praktiko_pdf=? WHERE thema_id=?");
$stmt->bind_param("si", $filename, $thema_id);
$success = $stmt->execute();
$stmt->close();
$conn->close();

if ($success) {
    echo json_encode(['success' => true, 'filename' => $filename]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
?>
