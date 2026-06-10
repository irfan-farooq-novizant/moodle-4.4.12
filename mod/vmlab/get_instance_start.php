<?php
require_once('../../config.php');
require_login();
global $DB, $USER;
 $instance_name = optional_param('instance_name', '', PARAM_TEXT);
 $user_email = optional_param('user_email', '', PARAM_TEXT);

// Define the URL of the API endpoint
 $url = "http://cmsuvmabackend.azurewebsites.net/api/vm/start/$instance_name/$user_email";
// Fetch the content of the URL
$response = file_get_contents($url);
// Check if the request was successful
if ($response !== false) {
    // Decode the JSON response 
    $data = json_decode($response);

    // Check if decoding was successful
    if ($data !== null) {

        // Output the status
        // echo "Status: " . $data->status;   
        // echo "Mesh_id: " . $data->mc_node_id;

        // if($data->mc_node_id!==''){
        //         $sql = "UPDATE {cmsu_vmlab_instances} SET meshcentral_id = ? WHERE instance_name = ?";
        //         $params = array($data->mc_node_id, $instance_name);
        //         $run_update=$DB->execute($sql, $params);
        //         if ($run_update =='1') {                    
        //             echo "Record updated successfully!";
        //         } else {
        //             echo "Error updating record!: ";
        //         }                   
        // }

    } else {
        $resp_arr['status']="VM Started successfully!";
//        echo "Error decoding JSON response!. Success";
    }
} else {
    $resp_arr['resp_error']="Error fetching API content.";

}
echo json_encode($resp_arr);
