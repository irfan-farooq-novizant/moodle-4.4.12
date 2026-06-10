<?php
require_once('../../config.php'); // Include Moodle's config.php if running outside a plugin

// Fetch modality names from the database
$sql = "SELECT id AS modality_id, name AS modality_name FROM mdl_cmsu_modality";
$modalities = $DB->get_records_sql($sql);

// Prepare data to return as JSON
$response = [];
foreach ($modalities as $modality) {
    $response[] = [
        'id' => $modality->modality_id,
        'name' => $modality->modality_name
    ];
}

// Output as JSON
header('Content-Type: application/json');
echo json_encode($response);
exit;
