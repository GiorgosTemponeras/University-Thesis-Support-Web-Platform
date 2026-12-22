<?php
include "../../database.php";

$thema_id = intval($_POST['thema_id'] ?? 0);
$kathigitisId = intval($_POST['kathigitisId'] ?? 0);
if(!$thema_id || !$kathigitisId) exit("");

$stmt = $conn->prepare("SELECT status, epivlepwn_id, kathigitis2_id, kathigitis3_id, check2 FROM themata WHERE thema_id=?");
$stmt->bind_param("i", $thema_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row) exit("");

$status = $row['status'];
$epivlepwn = intval($row['epivlepwn_id']);
$k2 = intval($row['kathigitis2_id']);
$k3 = intval($row['kathigitis3_id']);
$check2 = $row['check2'];

$html = "";


if($status === "ypo_anathesi") {
    if($kathigitisId === $epivlepwn){
        $html .= "<button>Μελη τριμελους και προσκλησεις</button><br>";
        $html .= "<button>Ακυρωση αναθεσης</button><br>";
    } elseif($kathigitisId === $k2 || $kathigitisId === $k3){
        $html .= "<button>Μελη τριμελους και προσκλησεις</button><br>";
    }
}


if($status === "energi") {
    if($kathigitisId === $epivlepwn){
        $html .= "<button>Καταχωρηση σημειωσης</button><br>";
        $html .= "<button>Ακυρωση διπλωματικης</button><br>";
        $html .= "<button>Αλλαγη σε Υπο εξεταση</button><br>";
    } elseif($kathigitisId === $k2 || $kathigitisId === $k3){
        $html .= "<button>Καταχωρηση σημειωσης</button><br>";
    }
}


if($status === "ypo_ejetash") {
    if($kathigitisId === $epivlepwn){
        $html .= "<button>Προχειρο κειμενο φοιτητη</button><br>";
        $html .= "<button>Ανακοινωση παρουσιασης</button><br>";
        
        if($check2 !== "YES"){
            $html .= "<button>Ενεργοποιηση βαθμολογησης</button><br>";
        }
        if($check2 === "YES"){
            $html .= "<button>Προβολη βαθμων τριμελους</button><br>";
            $html .= "<button>Καταχωρηση βαθμου</button><br>";
        }
    } elseif($kathigitisId === $k2 || $kathigitisId === $k3){
        $html .= "<button>Προχειρο κειμενο φοιτητη</button><br>";
        if($check2 === "YES"){
            $html .= "<button>Προβολη βαθμων τριμελους</button><br>";
            $html .= "<button>Καταχωρηση βαθμου</button><br>";
        }
    }
}




echo $html;
?>
