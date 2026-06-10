<?php
// Database connection setup
require_once('../config.php');

// Use Moodle's DB credentials from the $CFG object
$host = $CFG->dbhost;
$db = $CFG->dbname;
$user = $CFG->dbuser;
$pass = $CFG->dbpass;
$port = $CFG->dboptions['dbport'];


$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Fetch POST data from the request
    $modality_name = $_POST['modality_name'];
    $system_config_name = $_POST['system_config_name'];
    $role_name = $_POST['role_name'];

    // Prepare the SQL query to call the stored procedure
    $sql = "CALL get_learning_path_completion(:modality_name, :system_config_name, :role_name)";
    $stmt = $pdo->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':modality_name', $modality_name);
    $stmt->bindParam(':system_config_name', $system_config_name);
    $stmt->bindParam(':role_name', $role_name);

    // Execute the stored procedure
    $stmt->execute();

    // Fetch all the resulting rows
    $results = $stmt->fetchAll();

    // Return the data as JSON
    echo json_encode($results);
    
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
