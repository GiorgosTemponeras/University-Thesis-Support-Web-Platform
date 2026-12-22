<?php
include "../../database.php";

$upload_id = intval($_POST['upload_id'] ?? 0);
if(!$upload_id) exit("");

$res = $conn->query("SELECT dipl_link FROM upload_links WHERE upload_id=$upload_id");
?>
<div class="popup">
    <div class="popupContent">
        <h3>Links Διπλωματικής</h3>
        <?php 
        if($res && $res->num_rows > 0):
            while($row = $res->fetch_assoc()):
                $link = trim($row['dipl_link'] ?? '');
                if($link !== ''): 
        ?>
            <p>
                <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                    <?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>
                </a>
            </p>
        <?php 
                endif;
            endwhile;
        else: 
        ?>
            <p>Δεν βρέθηκαν links.</p>
        <?php endif; ?>
        <button id="closeLinksPopup">Κλείσιμο</button>
    </div>
</div>
