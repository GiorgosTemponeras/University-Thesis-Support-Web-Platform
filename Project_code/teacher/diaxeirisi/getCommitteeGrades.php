<?php
include "../../database.php";

$thema_id = $_POST['thema_id'] ?? null;
$kathigitis_id = $_POST['kathigitis_id'] ?? null;

if (!$thema_id || !$kathigitis_id) {
    echo "NO_GRADES";
    exit;
}


$query = "SELECT epivlepwn_id, kathigitis2_id, kathigitis3_id FROM themata WHERE thema_id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$epivlepwn = $row['epivlepwn_id'];
$k2 = $row['kathigitis2_id'];
$k3 = $row['kathigitis3_id'];


$query = "SELECT b.*, k.fname, k.lname
          FROM bathmoi b
          JOIN kathigitis k ON b.kathigitis_id = k.kathigitis_id
          WHERE b.thema_id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$res = $stmt->get_result();

$grades = [];
while ($r = $res->fetch_assoc()) {
    $grades[] = $r;
}


if (count($grades) === 0) {
    echo "NO_GRADES";
    exit;
}


$output = "";

if ($kathigitis_id == $epivlepwn) {
    foreach ($grades as $g) {
        if ($g['kathigitis_id'] == $k2 || $g['kathigitis_id'] == $k3) {
            $output .= "<h4>".$g['fname']." ".$g['lname']."</h4>";
            $output .= "Ποιοτητα ΔΕ: ".$g['bathmos_goal']."<br>";
            $output .= "Χρονικο διάστημα εκπόνησης: ".$g['bathmos_time']."<br>";
            $output .= "Ποιότητα και πληρότητα κειμένου: ".$g['bathmos_quality']."<br>";
            $output .= "Συνολική εικόνα: ".$g['bathmos_overall']."<br>";
            $output .= "<b>Τελικός βαθμός: ".$g['telikos_bathmos']."</b><br><br>";
        }
    }
} else {
    foreach ($grades as $g) {
        if ($g['kathigitis_id'] == $epivlepwn || $g['kathigitis_id'] != $kathigitis_id) {
            $output .= "<h4>".$g['fname']." ".$g['lname']."</h4>";
            $output .= "Ποιοτητα ΔΕ: ".$g['bathmos_goal']."<br>";
            $output .= "Χρονικο διάστημα εκπόνησης: ".$g['bathmos_time']."<br>";
            $output .= "Ποιότητα και πληρότητα κειμένου: ".$g['bathmos_quality']."<br>";
            $output .= "Συνολική εικόνα: ".$g['bathmos_overall']."<br>";
            $output .= "<b>Τελικός βαθμός: ".$g['telikos_bathmos']."</b><br><br>";
        }
    }
}


if (count($grades) === 3) {
    $sum = 0;
    foreach ($grades as $g) {
        $sum += $g['telikos_bathmos'];
    }
    $avg = round($sum / 3, 2);

    
    $update = "UPDATE themata SET bathmos=? WHERE thema_id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("di", $avg, $thema_id);
    $stmt->execute();

    $output .= "<hr><h3>Μέσος όρος τριμελούς: $avg</h3>";
}

echo $output;
?>
