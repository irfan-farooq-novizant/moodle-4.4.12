
<?php 
require_once('../../config.php'); // Include Moodle's config.php if running outside a plugin
//global $DB;
global $DB,$USER;
// Retrieve parameters, using optional_param for non-mandatory values
$modality_name = optional_param('modality_name', null, PARAM_TEXT);
$system_config_name = optional_param('system_config_name', null, PARAM_TEXT);
$role_name = optional_param('role_name', null, PARAM_TEXT);

// Base SQL query
$sql = "
SELECT
    m.id,
    m.name AS modality_name,
    s.system_config_name,
    s.system_general_name,
    r.name AS role,
    ilp.name AS learning_path,
    LEFT(ulp.assigned_on::text, 11) AS assigned_on,
    e.full_name AS ce,
    COUNT(lp.course) AS total_courses_in_path,
    SUM(CASE WHEN cc.timecompleted IS NOT NULL THEN 1 ELSE 0 END) AS completed_courses,
    ROUND(SUM(CASE WHEN cc.timecompleted IS NOT NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(lp.course), 2) AS completion_percentage,
    LEFT(to_timestamp(MIN(ue.timecreated))::text,11) AS start_date_of_content_consumption, -- Earliest enrollment date
    MAX(cc.timecompleted) AS completion_date, -- Latest completion date among completed courses
    LEFT(to_timestamp(MAX(log.timecreated))::text,11) AS last_date_of_activity -- Most recent activity date
FROM
    mdl_cmsu_modality m
INNER JOIN
    mdl_cmsu_systems s ON m.id = s.modality_id
INNER JOIN
    mdl_cmsu_system_learningpaths clp ON clp.system_id = s.id
INNER JOIN
    mdl_cmsu_roles r ON r.id = clp.role_id
INNER JOIN
    mdl_iomad_learningpath ilp ON ilp.id = clp.learningpath_id
INNER JOIN
    mdl_cmsu_user_learning_assigned ulp ON ulp.learning_path_id = clp.learningpath_id
INNER JOIN
    mdl_user u ON u.id = ulp.user_id
INNER JOIN
    mdl_cmsu_employees e ON e.email = u.email
INNER JOIN
    mdl_iomad_learningpathcourse lp ON lp.path = clp.learningpath_id -- Get courses in the learning path
LEFT JOIN
    mdl_course_completions cc ON cc.userid = u.id AND cc.course = lp.course -- Course completion info
LEFT JOIN
    mdl_user_enrolments ue ON ue.userid = u.id AND ue.enrolid IN (
        SELECT enrol.id FROM mdl_enrol enrol WHERE enrol.courseid = lp.course
    ) -- Earliest enrollment date
LEFT JOIN
    mdl_logstore_standard_log log ON log.userid = u.id AND log.courseid = lp.course -- Latest activity date
";

// Initialize an array for parameters
$params = [];

// Initialize an array for where conditions
$where_conditions = [];

// Conditionally add filters
if (!empty($modality_name)) {
    $where_conditions[] = "m.name = :modality_name";
    $params['modality_name'] = $modality_name; // Remove colon from parameter key
}

if (!empty($system_config_name)) {
    $where_conditions[] = "s.id = :system_config_name";
    $params['system_config_name'] = $system_config_name; // Remove colon from parameter key
}

if (!empty($role_name)) {
    $where_conditions[] = "r.id= :role_name";
    $params['role_name'] = $role_name; // Remove colon from parameter key
}

// If there are any conditions, append them to the query
if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(' AND ', $where_conditions);
}

// Grouping
$sql .= " GROUP BY m.id, m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name;";

// Execute the query and get results
$results = $DB->get_records_sql($sql, $params);
//$results = $DB->get_records_sql($sql);
custom_moodle_log("SQL Query: $sql");
echo json_encode(array_values($results));
custom_moodle_log("Response array " . print_r($results, true));
custom_moodle_log("Parameters: " . print_r($params, true));
//custom_moodle_log("Parameters: " . print_r($DB, true));
?>
