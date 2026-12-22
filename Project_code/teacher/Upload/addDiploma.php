<?php
include __DIR__ . "/../../database.php";
header("Content-Type: application/json");

$response = ["status" => "error", "message" => "Unknown error", "table" => ""];

$title = trim($_POST['title'] ?? "");
$desc = trim($_POST['description'] ?? "");
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);

if ($title === "" || $desc === "" || $kathigitis_id <= 0) {
    $response['message'] = "⚠ Συμπλήρωσε όλα τα πεδία.";
    echo json_encode($response);
    exit;
}

if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    $response['message'] = "⚠ Πρόβλημα με το PDF.";
    echo json_encode($response);
    exit;
}

// Save PDF
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/uploads/";
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

$filename = time() . "_" . basename($_FILES['pdf']['name']);
$filePath = $uploadDir . $filename;

if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $filePath)) {
    $response['message'] = "❌ Αποτυχία αποθήκευσης αρχείου.";
    echo json_encode($response);
    exit;
}

$publicPath = "/uploads/" . $filename;

$stmt = $conn->prepare("INSERT INTO diplomatikes (title, description, pdf_path, kathigitis_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $desc, $publicPath, $kathigitis_id);

if ($stmt->execute()) {
    $response['status'] = "success";
    $response['message'] = "✅ Η διπλωματική εισήχθη με επιτυχία!";
} else {
    $response['message'] = "❌ Σφάλμα στη βάση δεδομένων.";
}
$stmt->close();

$response['table'] = "";
$stmt = $conn->prepare("
    SELECT d.id, d.title, d.description, d.pdf_path, k.fname, k.lname
    FROM diplomatikes d
    LEFT JOIN kathigitis k ON d.kathigitis_id = k.kathigitis_id
    WHERE d.kathigitis_id = ?
    ORDER BY d.id ASC
");
$stmt->bind_param("i", $kathigitis_id);
$stmt->execute();
$res = $stmt->get_result();

$counter = 1;
while ($row = $res->fetch_assoc()) {
    $id = (int)$row['id'];
    $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
    $desc = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
    $pdf = htmlspecialchars($row['pdf_path'], ENT_QUOTES, 'UTF-8');
    $teacher = htmlspecialchars($row['fname'] . ' ' . $row['lname'], ENT_QUOTES, 'UTF-8');

    $response['table'] .= "<tr id='row-$id'>
        <td class='row-id'>{$counter}</td>
        <td class='title'>{$title}</td>
        <td class='description'>{$desc}</td>
        <td><a href='{$pdf}' target='_blank'>View PDF</a></td>
        <td>{$teacher}</td>
        <td>
            <button class='edit-btn' onclick='openEditPopup($id)'>Edit</button>
            <button class='delete-btn' onclick='deleteDiploma($id)'>Delete</button>
        </td>
    </tr>";
    $counter++;
}

if ($counter === 1) {
    $response['table'] = "<tr><td colspan='6'>Δεν βρέθηκαν διπλωματικές.</td></tr>";
}

$stmt->close();
$conn->close();

echo json_encode($response);
