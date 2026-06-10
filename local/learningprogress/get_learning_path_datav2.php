<?php
// Database connection settings
$dbhost = 'slp-pgprod01.postgres.database.azure.com';
$dbname = 'moodle';
$dbuser = 'pgadminprod';
$dbpass = '(p75qw9K->3Q';

// PDO connection
try {
    $dsn = "pgsql:host=$dbhost;dbname=$dbname";
    $pdo = new PDO($dsn, $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    custom_moodle_log("Database connection failed: " . $e->getMessage());
    die(json_encode(['error' => 'Database connection failed']));
}

// Retrieve parameters from GET or POST
$modality_name = $_REQUEST['modality_name'] ?? null;
$system_config_name = $_REQUEST['system_config_name'] ?? null;
$role_name = $_REQUEST['role_name'] ?? null;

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
    LEFT(to_timestamp(MIN(ue.timecreated))::text,11) AS start_date_of_content_consumption,
    MAX(cc.timecompleted) AS completion_date,
    LEFT(to_timestamp(MAX(log.timecreated))::text,11) AS last_date_of_activity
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
    mdl_iomad_learningpathcourse lp ON lp.path = clp.learningpath_id
LEFT JOIN
    mdl_course_completions cc ON cc.userid = u.id AND cc.course = lp.course
LEFT JOIN
    mdl_user_enrolments ue ON ue.userid = u.id AND ue.enrolid IN (
        SELECT enrol.id FROM mdl_enrol enrol WHERE enrol.courseid = lp.course
    )
LEFT JOIN
    mdl_logstore_standard_log log ON log.userid = u.id AND log.courseid = lp.course
";

// Initialize parameters and conditions
$params = [];
$where_conditions = [];

// Add conditions if parameters exist
if (!empty($modality_name)) {
    $where_conditions[] = "m.name = :modality_name";
    $params['modality_name'] = $modality_name;
}

if (!empty($system_config_name)) {
    $where_conditions[] = "s.id = :system_config_name";
    $params['system_config_name'] = $system_config_name;
}

if (!empty($role_name)) {
    $where_conditions[] = "r.id= :role_name";
    $params['role_name'] = $role_name;
}

// Append WHERE clause if conditions exist
if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(' AND ', $where_conditions);
}

// Grouping
$sql .= " GROUP BY m.id, m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name;";

// Execute the query
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    custom_moodle_log("SQL Query: $sql");
    echo json_encode($results);
} catch (PDOException $e) {
    custom_moodle_log("SQL execution failed: " . $e->getMessage());
    die(json_encode(['error' => 'Query execution failed']));
}

// Logging function
function custom_moodle_log($message) {
    $log_file = './moodle.log'; // Adjust the log file path as needed
    $log_message = '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n";
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}
?>
