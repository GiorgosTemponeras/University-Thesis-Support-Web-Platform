<?php
include "../database.php";

$action     = $_POST["action"] ?? "";
$thema_id   = (int)($_POST["thema_id"] ?? 0);
$foititisAM = (int)($_POST["foititis_AM"] ?? 0);

if ($thema_id === 0 || $action === "" || $foititisAM === 0) exit;

// Ensure the thema belongs to the student
$chk = $conn->query("SELECT status FROM themata WHERE thema_id=$thema_id AND foititis_AM=$foititisAM LIMIT 1");
if (!$chk || !$chk->num_rows) { exit; }

if ($action === "invite") {
    $kath_id = (int)($_POST["kathigitis_id"] ?? 0);
    if ($kath_id > 0) {
        // Check if already exists with answer not reject
        $dupe = $conn->query("SELECT 1 FROM invitations 
                              WHERE foititis_AM=$foititisAM 
                                AND kathigitis_id=$kath_id 
                                AND thema_id=$thema_id 
                                AND answer IN ('accept','not_answered') LIMIT 1");
        if (!$dupe || !$dupe->num_rows) {
            $conn->query("INSERT INTO invitations (foititis_AM, kathigitis_id, thema_id) 
                          VALUES ($foititisAM, $kath_id, $thema_id)");
        }
    }
}


if ($action === "saveUpload") {
    $title = $conn->real_escape_string($_POST["title"] ?? "");

    
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/proxeiro/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $pdfPath = null;
    if (!empty($_FILES["pdf"]["name"])) {
        $safeName = time() . "_" . basename($_FILES["pdf"]["name"]);
        $pdfPath = "proxeiro/" . $safeName;
        move_uploaded_file($_FILES["pdf"]["tmp_name"], $uploadDir . $safeName);
    }

    
    $exists = $conn->query("SELECT upload_id FROM upload WHERE foititis_AM=$foititisAM LIMIT 1");
    if ($exists && $exists->num_rows) {
        $row = $exists->fetch_assoc();
        $uid = (int)$row["upload_id"];
        $q = "UPDATE upload SET thema_id=$thema_id, title='$title' ";
        if ($pdfPath) $q .= ", dipl_pdf='$pdfPath' ";
        $q .= "WHERE upload_id=$uid";
        $conn->query($q);

        
        $conn->query("DELETE FROM upload_links WHERE upload_id=$uid");
    } else {
        $q = "INSERT INTO upload (foititis_AM, thema_id, title, dipl_pdf) 
              VALUES ($foititisAM, $thema_id, '$title', " . ($pdfPath ? "'$pdfPath'" : "NULL") . ")";
        $conn->query($q);
        $uid = $conn->insert_id;
    }

    
    if (isset($_POST["links"]) && is_array($_POST["links"])) {
        foreach ($_POST["links"] as $link) {
            $ltitle = $conn->real_escape_string($link["title"]);
            $lurl   = $conn->real_escape_string($link["url"]);
            $conn->query("INSERT INTO upload_links (upload_id, title, dipl_link) 
                          VALUES ($uid, '$ltitle', '$lurl')");
        }
    }

    echo "success";
    exit;
}


// ========== SAVE NIMERTHS LINK ==========
if ($action === "saveNimerthsLink") {
    $link = trim($_POST["link"] ?? "");

    
    if (strpos($link, "https://nemertes.library.upatras.gr/items/") !== 0) {
        echo "invalid";
        exit;
    }

    $stmt = $conn->prepare("UPDATE themata SET nimerths_link=? WHERE thema_id=? AND foititis_AM=?");
    $stmt->bind_param("sii", $link, $thema_id, $foititisAM);
    $stmt->execute();
    $stmt->close();

    echo "success";
    exit;
}

// ========== GET PRAKTIKO ==========
if ($action === "getPraktiko") {
    $stmt = $conn->prepare("SELECT praktiko_pdf FROM themata WHERE thema_id=? AND foititis_AM=? LIMIT 1");
    $stmt->bind_param("ii", $thema_id, $foititisAM);
    $stmt->execute();
    $stmt->bind_result($praktiko);
    if ($stmt->fetch() && $praktiko) {
        
        $praktikoUrl = "../uploads/praktika/" . ltrim($praktiko, "/\\");
        echo $praktikoUrl;
    }
    $stmt->close();
    exit;
}



if ($_POST['action'] === 'addExam') {
    $thema_id = (int)($_POST['thema_id'] ?? 0);
    $foititis_AM = (int)($_POST['foititis_AM'] ?? 0);
    $imerominia_ejetasis = $_POST['imerominia_ejetasis'] ?? '';
    $tropos_ejetasis = $_POST['tropos_ejetasis'] ?? '';
    $aithousa = $_POST['aithousa'] ?? null;
    $link_ejetasis = $_POST['link_ejetasis'] ?? null;

    if ($thema_id === 0 || $foititis_AM === 0 || !$imerominia_ejetasis || !$tropos_ejetasis) exit;

  
    $stmt = $conn->prepare("SELECT epivlepwn_id, kathigitis2_id, kathigitis3_id FROM themata WHERE thema_id=? LIMIT 1");
    $stmt->bind_param("i", $thema_id);
    $stmt->execute();
    $stmt->bind_result($epivlepwn_id, $kath2_id, $kath3_id);
    if (!$stmt->fetch()) {
        $stmt->close();
        exit; 
    }
    $stmt->close();

    
    $stmt = $conn->prepare("INSERT INTO ejetasi 
        (thema_id, foititis_AM, epivlepwn_id, kathigitis2_id, kathigitis3_id, imarominia_ejetasis, tropos_ejetasis, aithousa, link_ejetasis)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        imarominia_ejetasis=VALUES(imarominia_ejetasis),
        tropos_ejetasis=VALUES(tropos_ejetasis),
        aithousa=VALUES(aithousa),
        link_ejetasis=VALUES(link_ejetasis)");

    $stmt->bind_param(
        "iiiiissss",
        $thema_id,
        $foititis_AM,
        $epivlepwn_id,
        $kath2_id,
        $kath3_id,
        $imerominia_ejetasis,
        $tropos_ejetasis,
        $aithousa,
        $link_ejetasis
    );
    $stmt->execute();
    $stmt->close();
}

?>
