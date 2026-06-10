<?php
// ajax_learning.php


if (isset($_POST['role_id']) && isset($_POST['system_name'])) {

ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL);

    header('Content-Type: application/json'); // Set the content type to JSON
    
    $role_id = $_POST['role_id'];
     $system_name = $_POST['system_name'];

    include 'db_code.php';
    if (!$dbconn) {
        echo json_encode(['error' => 'Error connecting to database.']);
        exit;
    }

    // Fetch system_ids based on system_name
    $system_query = "SELECT id FROM mdl_cmsu_systems WHERE system_general_name = $1";
    $system_result = pg_query_params($dbconn, $system_query, array($system_name));

    if (!$system_result || pg_num_rows($system_result) == 0) {
        echo json_encode(['error' => 'System not found']);
        exit;
    }

    // Collect all system IDs in an array
    $system_ids = [];
    while ($system_row = pg_fetch_assoc($system_result)) {
        $system_ids[] = $system_row['id'];
    }

    // If multiple system_ids are found, use ANY() with a single array parameter
    $query = "
        SELECT mlp.id, mlp.name
        FROM mdl_iomad_learningpath mlp
        INNER JOIN mdl_cmsu_system_learningpaths mcs
        ON mlp.id = mcs.learningpath_id
        WHERE mcs.system_id = ANY($2)
        AND mcs.role_id = $1
    ";

    // Prepare the query parameters
    $query_params = array($role_id, '{' . implode(',', $system_ids) . '}');
    
    $result = pg_query_params($dbconn, $query, $query_params);

    if (!$result) {
        echo json_encode(['error' => 'Query failed']);
        exit;
    }

    // Populate learning paths HTML
    $learning_paths_html = '<option value="">Select Learning Path</option>';
    while ($row = pg_fetch_assoc($result)) {
        $path_id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
        $path_name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
        $learning_paths_html .= "<option value=\"$path_name\">$path_name</option>";
    }

    // Output the HTML content
    echo json_encode(['learning_paths_html' => $learning_paths_html]);
}
?>
