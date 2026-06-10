<?php
require_once(__DIR__ . '/../../config.php');
require_login();

global $DB;

// Get distinct, non-empty achievement types
$sql = "SELECT DISTINCT achievement_type
        FROM {cmsu_ce_learning}
        WHERE achievement_type IS NOT NULL
          AND achievement_type <> ''
        ORDER BY achievement_type ASC";

$records = $DB->get_records_sql($sql);

$results = [];
foreach ($records as $r) {
    $results[] = [
        'achievement_type' => $r->achievement_type
    ];
}

header('Content-Type: application/json');
echo json_encode($results);
exit;
