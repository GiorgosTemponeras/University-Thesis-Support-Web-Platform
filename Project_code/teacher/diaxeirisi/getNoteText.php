<?php
include "../../database.php";

$note_id = intval($_POST['note_id'] ?? 0);
$kathigitis_id = intval($_POST['kathigitis_id'] ?? 0);

$res = $conn->query("SELECT note_text, title FROM notes WHERE note_id=$note_id AND kathigitis_id=$kathigitis_id LIMIT 1");
$row = $res->fetch_assoc();

if($row){
    echo '<div class="popup"><div class="popupContent">';
    echo '<h3>'.htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8').'</h3>';
    echo '<p>'.nl2br(htmlspecialchars($row['note_text'], ENT_QUOTES, 'UTF-8')).'</p>';
    echo '<button onclick="this.closest(\'.popup\').remove()">Κλείσιμο</button>';
    echo '</div></div>';
}
?>

