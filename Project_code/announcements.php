<?php


include __DIR__ . "/database.php"; 


function send_error($msg, $http_code = 400) {
    http_response_code($http_code);
    echo json_encode(["error" => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}


function parse_ddmmyyyy_to_sql($s) {
    if (!preg_match('/^(\d{2})(\d{2})(\d{4})$/', $s, $m)) return false;
    if (!checkdate((int)$m[2], (int)$m[1], (int)$m[3])) return false;
    return sprintf("%04d-%02d-%02d", $m[3], $m[2], $m[1]);
}


$fromRaw = $_GET['from'] ?? '';
$toRaw   = $_GET['to'] ?? '';
$format  = strtolower($_GET['format'] ?? 'json');

$fromSql = parse_ddmmyyyy_to_sql($fromRaw);
$toSql   = parse_ddmmyyyy_to_sql($toRaw);

if (!$fromSql || !$toSql) {
    send_error("Παράμετροι 'from' και 'to' πρέπει να είναι σε μορφή ddmmyyyy.");
}

if (strtotime($fromSql) > strtotime($toSql)) {
    send_error("'from' πρέπει να είναι <= 'to'.");
}


$sql = "SELECT imarominia_ejetasis, titlos, anakoinwsh
        FROM ejetasi
        WHERE DATE(imarominia_ejetasis) BETWEEN ? AND ?
        ORDER BY imarominia_ejetasis ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fromSql, $toSql);
$stmt->execute();
$result = $stmt->get_result();

$annList = [];
while ($row = $result->fetch_assoc()) {
    $dt = strtotime($row['imarominia_ejetasis']);
    $annList[] = [
        "date" => date("dmY", $dt),
        "time" => date("Hi", $dt),
        "title" => $row['titlos'],
        "announcement_text" => $row['anakoinwsh']
    ];
}


$data = [
    "announcements" => [
        "from" => $fromRaw,
        "to" => $toRaw,
        "announcement_list" => $annList
    ]
];


if ($format === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} elseif ($format === 'xml') {
    header('Content-Type: application/xml; charset=utf-8');

    $xml = new SimpleXMLElement('<announcements/>');
    $xml->addChild('from', $data['announcements']['from']);
    $xml->addChild('to', $data['announcements']['to']);
    $list = $xml->addChild('announcement_list');

    foreach ($data['announcements']['announcement_list'] as $ann) {
        $item = $list->addChild('announcement');
        $item->addChild('date', $ann['date']);
        $item->addChild('time', $ann['time']);
        $item->addChild('title', htmlspecialchars($ann['title']));
        $item->addChild('announcement_text', htmlspecialchars($ann['announcement_text']));
    }

    echo $xml->asXML();

} else {
    send_error("Υποστηριζόμενα formats: json, xml");
}
