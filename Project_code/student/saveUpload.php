<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../db_connect.php"; 

$foititis_AM = $_POST['foititis_AM'] ?? null;
$thema_id = $_POST['thema_id'] ?? null;
$title = $_POST['title'] ?? null;
$links = isset($_POST['links']) ? json_decode($_POST['links'], true) : [];

if (!$foititis_AM || !$thema_id || !$title) {
    echo json_encode(["success" => false, "message" => "Λείπουν δεδομένα."]);
    exit;
}


$uploadDir = realpath(__DIR__ . "/../www/proxeiro");
if (!$uploadDir) {
    mkdir(__DIR__ . "/../www/proxeiro", 0777, true);
    $uploadDir = realpath(__DIR__ . "/../www/proxeiro");
}

$pdfPath = null;
if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    $filename = "upload_" . $foititis_AM . "_" . time() . ".pdf";
    $destPath = $uploadDir . "/" . $filename;
    if (move_uploaded_file($_FILES['pdf']['tmp_name'], $destPath)) {
        $pdfPath = "proxeiro/" . $filename; 
    }
}

try {
    $pdo->beginTransaction();

    
    $stmt = $pdo->prepare("SELECT upload_id FROM upload WHERE foititis_AM=? AND thema_id=?");
    $stmt->execute([$foititis_AM, $thema_id]);
    $existing = $stmt->fetchColumn();

    if ($existing) {
        
        $stmt = $pdo->prepare("UPDATE upload SET title=?, dipl_pdf=? WHERE upload_id=?");
        $stmt->execute([$title, $pdfPath, $existing]);
        $upload_id = $existing;

        
        $pdo->prepare("DELETE FROM upload_links WHERE upload_id=?")->execute([$upload_id]);
    } else {
        
        $stmt = $pdo->prepare("INSERT INTO upload (foititis_AM, thema_id, title, dipl_pdf) VALUES (?,?,?,?)");
        $stmt->execute([$foititis_AM, $thema_id, $title, $pdfPath]);
        $upload_id = $pdo->lastInsertId();
    }

    
    if ($links && is_array($links)) {
        $stmt = $pdo->prepare("INSERT INTO upload_links (upload_id, title, dipl_link) VALUES (?,?,?)");
        foreach ($links as $link) {
            $linkTitle = $link['title'] ?? "";
            $url = $link['url'] ?? "";
            if ($url) {
                $stmt->execute([$upload_id, $linkTitle, $url]);
            }
        }
    }

    $pdo->commit();
    echo json_encode(["success" => true, "message" => "Πρόχειρο κείμενο αποθηκεύτηκε με επιτυχία"]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "message" => "Σφάλμα: " . $e->getMessage()]);
}
