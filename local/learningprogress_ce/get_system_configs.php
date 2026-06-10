<?php
require_once('../../config.php'); // Moodle's config.php

// Get the selected modality name from the AJAX request
$modality_name = required_param('modality_name', PARAM_TEXT);

// Fetch system configs based on the selected modality
$sql = "
SELECT DISTINCT (ce.system_general_name) FROM mdl_cmsu_modality AS m
INNER JOIN mdl_cmsu_installbase AS s  ON m.name = s.modality
INNER JOIN mdl_cmsu_ce_learning AS ce ON ce.system_general_name = s.system_general_name  OR ce.system_general_name = s.system
WHERE m.name = :modality_name
";
$params = ['modality_name' => $modality_name];
$system_configs = $DB->get_records_sql($sql, $params);

// Prepare data to return as JSON
$response = [];
foreach ($system_configs as $config) {
    $response[] = [
        'system_id' => $config->system_general_name,
        'system_config_name' => $config->system_general_name
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
