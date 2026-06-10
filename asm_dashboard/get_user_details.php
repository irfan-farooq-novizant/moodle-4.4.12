<?php
define('AJAX_SCRIPT', true);

require_once(__DIR__ . '/../config.php');
require_login();
global $DB;

// decode JSON body
$data = json_decode(file_get_contents('php://input'), true);

$get_user_id         = $data['get_user_id']         ?? null;
$get_system_gen_name = $data['get_system_gen_name'] ?? null;
$checkbox_tm         = $data['checkbox_tm']         ?? '';
$checkbox_cs         = $data['checkbox_cs']         ?? '';
$checkbox_ws         = $data['checkbox_ws']         ?? '';
$checkbox_primary    = $data['checkbox_primary']    ?? '';
$checkbox_secondary  = $data['checkbox_secondary']  ?? '';
$checkbox_tertiary   = $data['checkbox_tertiary']   ?? '';

// validation
if ( ! $get_user_id || ! $get_system_gen_name ) {
    echo json_encode(['error' => 'ID and system are required']);
    exit;
}

// initialize params with two distinct placeholders for system
$params = [
    'system1' => $get_system_gen_name,
    'system2' => $get_system_gen_name
];

// cost-center clause (note space after AND)
$service_cost_center_clause = "
    AND (
      service_cost_center::TEXT LIKE '502%' OR
      service_cost_center::TEXT LIKE '503%' OR
      service_cost_center::TEXT LIKE '504%' OR
      service_cost_center::TEXT LIKE '505%' OR
      service_cost_center::TEXT LIKE '506%' OR
      service_cost_center::TEXT LIKE '507%'
    )";

// service-type filters
$service_type_conditions = [];
if (!empty($checkbox_tm)) { $service_type_conditions[] = "service_type = 'T&M'"; }
if (!empty($checkbox_cs)) { $service_type_conditions[] = "service_type = 'CS'"; }
if (!empty($checkbox_ws)) { $service_type_conditions[] = "service_type = 'WS'"; }

$service_type_sql = '';
if ($service_type_conditions) {
    $service_type_sql = 'AND (' . implode(' OR ', $service_type_conditions) . ')';
}

// CE filters
$ce_conditions = [];
if (!empty($checkbox_primary)) {
    $ce_conditions[]      = 'primary_ce_id   = :primary_id';
    $params['primary_id'] = $get_user_id;
}
if (!empty($checkbox_secondary)) {
    $ce_conditions[]        = 'secondary_ce_id   = :secondary_id';
    $params['secondary_id'] = $get_user_id;
}
if (!empty($checkbox_tertiary)) {
    $ce_conditions[]       = 'tertiary_ce_id   = :tertiary_id';
    $params['tertiary_id'] = $get_user_id;
}

if (empty($ce_conditions)) {
    echo json_encode(['error' => 'At least one CE checkbox must be selected']);
    exit;
}

$ce_sql = '(' . implode(' OR ', $ce_conditions) . ')';

// final SQL: each system comparison has its own placeholder
$sql = "
    SELECT *
      FROM {cmsu_installbase}
     WHERE {$ce_sql}
       AND (
         system_general_name = :system1
      OR system              = :system2
       )
       {$service_type_sql}
       {$service_cost_center_clause}
";

$recordset = $DB->get_records_sql($sql, $params);

// build HTML table
if ($recordset) {
    // returns the full_name string or false if not found
$fullName = $DB->get_field(
    'cmsu_employees',    // table name without the mdl_ prefix
    'full_name',         // the field you want
    ['emp_id' => $get_user_id]  // the WHERE clause
);

    $html = '<span style="font-size:16px; margin-left:-610px; font-weight:bold;">Customer Engineer: '.$fullName.'</span><table border="1" style="border-collapse:collapse;width:100%;text-align:left;">
               <thead>
                 <tr>
                   <th>SID</th><th>Service Cost Center</th><th>Install Party Name</th>
                   <th>City</th><th>State</th><th>Modality</th><th>System General Name</th>
                 </tr>
               </thead><tbody>';
    foreach ($recordset as $r) {
        $displaySystem = trim($r->system_general_name) !== ''
        ? $r->system_general_name
        : $r->system;

        $html .= '<tr>'
               . '<td>'.htmlspecialchars($r->s_id).'</td>'
               . '<td>'.htmlspecialchars($r->service_cost_center).'</td>'
               . '<td>'.htmlspecialchars($r->install_party_name).'</td>'
               . '<td>'.htmlspecialchars($r->city).'</td>'
               . '<td>'.htmlspecialchars($r->state).'</td>'
               . '<td>'.htmlspecialchars($r->modality).'</td>'
               . '<td>'.htmlspecialchars($displaySystem).'</td>'
               . '</tr>';
    }
    $html .= '</tbody></table>';
    echo json_encode(['table' => $html], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['table' => '']);
}
exit;
?>
