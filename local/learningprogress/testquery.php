<?php
// Database credentials
$dbhost = 'slp-pgprod01.postgres.database.azure.com';
$dbname = 'moodle';
$dbuser = 'pgadminprod';
$dbpass = '(p75qw9K->3Q';

try {
    // Establish a database connection using PDO
    $dsn = "pgsql:host=$dbhost;dbname=$dbname";
    $pdo = new PDO($dsn, $dbuser, $dbpass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Retrieve parameters, using optional_param for non-mandatory values
    $modality_name = $_GET['modality_name'] ?? null;
    $system_config_name = $_GET['system_config_name'] ?? null;
    $role_name = $_GET['role_name'] ?? null;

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

    // Initialize an array for where conditions
    $where_conditions = [];
    $params = [];

    // Conditionally add filters
    if (!empty($modality_name)) {
        $where_conditions[] = "m.name = :modality_name";
        $params[':modality_name'] = $modality_name;
    }

    if (!empty($system_config_name)) {
        $where_conditions[] = "s.id = :system_config_name";
        $params[':system_config_name'] = $system_config_name;
    }

    if (!empty($role_name)) {
        $where_conditions[] = "r.id = :role_name";
        $params[':role_name'] = $role_name;
    }

    // Append conditions to SQL
    if (!empty($where_conditions)) {
        $sql .= " WHERE " . implode(' AND ', $where_conditions);
    }

    // Grouping
    $sql .= " GROUP BY m.id, m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name;";

    // Prepare and execute the query
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Fetch results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Log SQL and parameters for debugging
    custom_moodle_log("SQL Query: $sql");
    custom_moodle_log("Parameters: " . print_r($params, true));

    // Return JSON response
    echo json_encode($results);

} catch (PDOException $e) {
    // Handle database connection errors
    custom_moodle_log("Database Error: " . $e->getMessage());
    echo json_encode(['error' => 'Database connection failed.']);
}

// Custom logging function
function custom_moodle_log($message) {
    error_log($message); // Log to server error log
}
?>
