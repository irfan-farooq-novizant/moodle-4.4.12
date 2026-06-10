<?php
session_start();
$resp_arr=array();
// Simulate fetching data (dummy data)
$data_vm_status = (object)[
    'status' => 'VM running', // Change this to simulate different statuses
    'mc_node_id' => 'sadas' // Change this to simulate different node IDs
];

// Define statuses and their corresponding percentages
$statuses = [];
if($data_vm_status->status=='VM starting'){
    // Define statuses and their corresponding percentages
    $statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 25]
    ];
}

elseif($data_vm_status->status=='Not Ready'){
$statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 50]
    ];
}

elseif($data_vm_status->status=='VM running'){
$statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 80]
    ];
}

elseif($data_vm_status->status=='VM deallocating'){
$statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 50]
    ];
}

elseif($data_vm_status->status=='VM deallocated'){
$statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 100]
    ];
}

if ($data_vm_status->mc_node_id !==null) {                                                                                       
$statuses = [
    ["progress_bar" => $data_vm_status->status, "percentage" => 100]
    ];
}

// if ($data_vm_status->mc_node_id !== null) {
//     $statuses = [
//         ["progress_bar" => $data_vm_status->status, "percentage" => 100]
//     ];
// }

// Initialize session variable if not set
if (!isset($_SESSION['status_index'])) {
    $_SESSION['status_index'] = 0;
}

// Get the current status
$status_index = $_SESSION['status_index'];
$status = $statuses[$status_index];

// Increment status index for next call
if ($status_index < count($statuses) - 1) {
    $_SESSION['status_index']++;
}

$resp_arr['percentage_status'] = $status;
$resp_arr['status'] = "progressing";
$resp_arr['success'] = $data_vm_status->mc_node_id;

// Return the status and percentage as JSON
header('Content-Type: application/json');
echo json_encode($resp_arr);