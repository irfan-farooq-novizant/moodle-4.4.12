<?php
// Database connection settings
// $dbhost = 'slp-pgprod01.postgres.database.azure.com';
// $dbname = 'moodle';
// $dbuser = 'pgadminprod';
// $dbpass = '(p75qw9K->3Q';


$dbhost = 'localhost';
$dbname = 'moodle';
$dbuser = 'postgres';
$dbpass = '1234';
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
SELECT * from mdl_cmsu_ce_learning AS ce
INNER JOIN mdl_cmsu_employees as emp ON ce.ce_id= emp.emp_id

WHERE system_general_name='Testing system gen' AND skill_level='1'";

// Initialize parameters and conditions
$params = [];
$where_conditions = [];
// Add conditions if parameters exist
// if (!empty($modality_name)) {
//     $where_conditions[] = "m.name = :modality_name";
//     $params['modality_name'] = $modality_name;
// }

// if (!empty($system_config_name)) {
//     $where_conditions[] = "s.id = :system_config_name";
//     $params['system_general_name'] = $system_config_name;
// }

// if (!empty($role_name)) {
//     $where_conditions[] = "r.id= :role_name";
//     $params['role_name'] = $role_name;
// }

// // Append WHERE clause if conditions exist
// if (!empty($where_conditions)) {
//     $sql .= " WHERE " . implode(' AND ', $where_conditions);
// }

// // Grouping
// $sql .= " GROUP BY m.id, m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name;";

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
