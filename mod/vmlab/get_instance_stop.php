<?php
require_once('../../config.php');
require_login();
global $DB, $USER;
 $instance_name = optional_param('instance_name', '', PARAM_TEXT);
echo  $user_email = optional_param('user_email', '', PARAM_TEXT);


  $url_get_vm_list="http://cmsuvmabackend.azurewebsites.net/api/instance/get-instance-by-engineer/$user_email"; 
 // Fetch the content of the URL
 $response = file_get_contents($url_get_vm_list);
 // Check if the request was successful
 if ($response !== false) {
     // Decode the JSON response
     $data = json_decode($response);
 // Iterate through each object in the array

 foreach ($data as $item) {                        
     $parent_instancename = $item->parent_instancename;
     $instance_type = $item->instance_type;
     $instancename = $item->instancename;
     $createdby = $item->createdby;

    if($instance_name==$instancename){

        if($instance_type=='multi'){
            $url ="https://cmsuvmabackend.azurewebsites.net/api/vm/stop/multivm/$parent_instancename/$instance_name";
        }
        else {
            // Define the URL of the API endpoint            
        $url = "http://cmsuvmabackend.azurewebsites.net/api/vm/stop/$instance_name";
        }

    }
}
}
 
// Fetch the content of the URL
$response = file_get_contents($url);
// Check if the request was successful
$resp_arr=array();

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
        $resp_arr['status']="VM stopped successfully!";
//        echo "Error decoding JSON response!. Success";
    }



} else {
    $resp_arr['resp_error']="Error fetching API content.";

}
echo json_encode($resp_arr);

