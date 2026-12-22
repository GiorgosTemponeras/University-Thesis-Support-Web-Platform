<?php
include "../database.php";

$secretary_id = (int)($_POST['secretary_id'] ?? 0);
if (!isset($_FILES['jsonFile']) || $secretary_id === 0) {
    echo "Missing file or invalid secretary ID.";
    exit;
}

$file = $_FILES['jsonFile'];


if ($file['type'] !== 'application/json') {
    echo "Only JSON files are allowed.";
    exit;
}


$uploadDir = __DIR__ . "/json_files/"; 
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        echo "Failed to create directory for JSON files.";
        exit;
    }
}


$filename = basename($file['name']);
$uniqueFilename = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $filename);
$filepath = $uploadDir . $uniqueFilename;


if (!move_uploaded_file($file['tmp_name'], $filepath)) {
    echo "Failed to move uploaded file.";
    exit;
}


$filenameEsc = $conn->real_escape_string($filename);
$filepathEsc = $conn->real_escape_string($filepath);

$sql = "INSERT INTO uploaded_json (secretary_id, filename, filepath) 
        VALUES ($secretary_id, '$filenameEsc', '$filepathEsc')";

if ($conn->query($sql)) {
    echo "File uploaded successfully!";
} else {
    echo "Database error: " . $conn->error;
}
?>

