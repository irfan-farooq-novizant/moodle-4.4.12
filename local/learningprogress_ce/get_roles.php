<?php 
require_once('../../config.php'); // Include Moodle's config.php

// Query to get roles from the database
$sql = "SELECT r.id, r.name AS ROLE FROM mdl_cmsu_roles r";

// Fetch roles
$roles = $DB->get_records_sql($sql);

// Return the roles as JSON
echo json_encode(array_values($roles));
?>

