<?php
// Moodle's config.php is already included and $DB is available by default if this is inside a Moodle plugin or page.
require_once('../../config.php'); // Include Moodle's config.php if running outside a plugin

//@error_reporting(E_ALL | E_STRICT);

// Fetch POST data from the request (assuming this is POST data)
$modality_name = required_param('modality_name', PARAM_TEXT);
$system_config_name = required_param('system_config_name', PARAM_TEXT);
$role_name = required_param('role_name', PARAM_TEXT);

// Ensure that you sanitize the input using Moodle's provided methods
// If no stored procedure, the query would be executed here.
$sql = "
SELECT
   m.id,
    m.name AS modality_name,
    s.system_config_name,
    s.system_general_name,
    r.name AS role,
    ilp.name AS learning_path,
    ulp.assigned_on,
    e.full_name AS ce,
    COUNT(lp.course) AS total_courses_in_path,
    SUM(CASE WHEN cc.timecompleted IS NOT NULL THEN 1 ELSE 0 END) AS completed_courses,
    ROUND(SUM(CASE WHEN cc.timecompleted IS NOT NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(lp.course), 2) AS completion_percentage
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
WHERE
    m.name = :modality_name
    AND s.system_config_name = :system_config_name
    AND r.name = :role_name
GROUP BY
    m.id, m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name;

";
// Parameters for the query
$params = [
    'modality_name' => $modality_name,
    'system_config_name' => $system_config_name,
    'role_name' => $role_name,
];



// Test if $DB is correctly set up and can run a simple query
/*
$params = [
    'modality_name' => 'VL',
    'system_config_name' => 'Alph_830_850',
    'role_name' => 'Modality Specialist',
];
*/
// Execute the query using Moodle's $DB object
$results = $DB->get_records_sql($sql, $params);

// Output the results in JSON format for the frontend (AJAX)
echo json_encode(array_values($results));
?>
