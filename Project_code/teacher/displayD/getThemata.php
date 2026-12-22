<?php
include "../../database.php";

$teacher_id = intval($_POST['teacher_id'] ?? 0);
$status     = $_POST['status'] ?? '';
$role       = $_POST['role'] ?? '';

if (!$teacher_id) exit;


$columns = "thema_id, titlos, foititis_AM, status, epivlepwn_id, kathigitis2_id, kathigitis3_id, praktiko_pdf";


$sql1 = "SELECT $columns FROM themata WHERE (epivlepwn_id=? OR kathigitis2_id=? OR kathigitis3_id=?)";
$params1 = [$teacher_id, $teacher_id, $teacher_id];
$types1 = "iii";


if ($status) {
    $sql1 .= " AND status=?";
    $types1 .= "s";
    $params1[] = $status;
}

if ($role == "epivlepwn") {
    $sql1 .= " AND epivlepwn_id=?";
    $types1 .= "i";
    $params1[] = $teacher_id;
} elseif ($role == "trimelous") {
    $sql1 .= " AND (kathigitis2_id=? OR kathigitis3_id=?)";
    $types1 .= "ii";
    $params1[] = $teacher_id;
    $params1[] = $teacher_id;
}


$sql2 = "SELECT thema_id, titlos, foititis_AM, status, epivlepwn_id, kathigitis2_id, kathigitis3_id, NULL AS praktiko_pdf
         FROM akyrwmena_themata
         WHERE (epivlepwn_id=? OR kathigitis2_id=? OR kathigitis3_id=?)";
$params2 = [$teacher_id, $teacher_id, $teacher_id];
$types2 = "iii";


if ($status) {
    $sql2 .= " AND status=?";
    $types2 .= "s";
    $params2[] = $status;
}


if ($role == "epivlepwn") {
    $sql2 .= " AND epivlepwn_id=?";
    $types2 .= "i";
    $params2[] = $teacher_id;
} elseif ($role == "trimelous") {
    $sql2 .= " AND (kathigitis2_id=? OR kathigitis3_id=?)";
    $types2 .= "ii";
    $params2[] = $teacher_id;
    $params2[] = $teacher_id;
}


$sql = "($sql1) UNION ($sql2) ORDER BY thema_id ASC";
$params = array_merge($params1, $params2);
$types  = $types1 . $types2;


$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $id       = (int)$row['thema_id'];
    $titlos   = htmlspecialchars($row['titlos'] ?? 'Δεν δόθηκε τιμή');
    $foititis = htmlspecialchars($row['foititis_AM'] ?? 'Δεν δόθηκε τιμή');
    $status   = $row['status'] ?? '';

    echo "<tr>
            <td>$titlos</td>
            <td>$foititis</td>
            <td>
                <button class='info' onclick='showInfo($id)'>Info</button>
                <button class='links' onclick='setThemaIdAndGo($id)'>Διαχείριση</button>";

   
    if ($status === 'ypo_ejetash') {
        echo "<br>
              <button class='praksis' onclick='generatePraktiko($id)'>
                  Παραγωγή πρακτικού εξέτασης
              </button>";
    }

    echo    "</td>
          </tr>";
}

$stmt->close();
$conn->close();
?>





