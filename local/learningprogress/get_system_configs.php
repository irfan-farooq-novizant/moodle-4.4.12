<?php
require_once('../../config.php'); // Moodle's config.php

// Get the selected modality name from the AJAX request
$modality_name = required_param('modality_name', PARAM_TEXT);

// Fetch system configs based on the selected modality
$sql = "
SELECT
    m.id AS modality_id, 
    m.name AS modality_name,  
    s.id AS system_id, 
    s.system_general_name
FROM
    mdl_cmsu_modality m 
INNER JOIN 
    mdl_cmsu_systems s ON m.id = s.modality_id
WHERE 
    m.name = :modality_name
";
$params = ['modality_name' => $modality_name];
$system_configs = $DB->get_records_sql($sql, $params);

// Prepare data to return as JSON
$response = [];
foreach ($system_configs as $config) {
    $response[] = [
        'system_id' => $config->system_id,
        'system_config_name' => $config->system_general_name
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
