<?php
require_once('../../config.php');
require_login();
//function check_vm_status($created_by) {
    global $DB, $USER;
        // $instance_name = optional_param('instance_name', '', PARAM_TEXT);
        // $user_email = optional_param('user_email', '', PARAM_TEXT);
        // Define the URL of the API endpoint
        $created_by = optional_param('created_by', '', PARAM_TEXT);
        $instance_param = optional_param('instance_param', '', PARAM_TEXT);
        $url_get_vm_list="http://cmsuvmabackend.azurewebsites.net/api/instance/get-instance-by-engineer/$created_by";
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

    if($instance_param==$instancename){

        $url_get_vm_status="http://cmsuvmabackend.azurewebsites.net/api/vm/status?instanceName=$instancename&userEmail=$createdby&parent_instance_name=$parent_instancename&instanceType=$instance_type";
     //    echo "<br><br>"; 
     $resp_arr=array();
         $response_vm_status = file_get_contents($url_get_vm_status);
            // Check if the request was successful
            if ($response_vm_status !== false) {
                // Decode the JSON response
                $data_vm_status = json_decode($response_vm_status);
                    if ($data_vm_status !== null) {
                        // Output the status

                         $resp_arr['status']=$data_vm_status->status;
                         $resp_arr['instance_name']=$instancename;
                         session_start();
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

                                $resp_arr['percentage_status']=$status;
                                // Return the status and percentage as JSON

                         // echo "Mesh_id: " . $data->mc_node_id;
                        if($data_vm_status->mc_node_id!==null){
                                $sql = "UPDATE {cmsu_vmlab_instances} SET meshcentral_id = ? WHERE instance_name = ?";
                                $params = array($data_vm_status->mc_node_id, $instancename);
                                $run_update=$DB->execute($sql, $params);
                                if ($run_update =='1') {                    
                                     $resp_arr['success']="Record updated successfully!";
                                } else {
                                     $resp_arr['mc_node_id_error']= "Error updating record!: ";
                                }                   
                        }
                    } else {
                         $resp_arr['statu_api_error']= "Error decoding JSON response.";
                    }// vm mc_node_id updates end

            }// vm status end
        } //foreach ended

 } //vm list end
} else {
     $resp_arr['full_api_error']= "Error fetching API content.";
}
        // Output the response data
        echo json_encode($resp_arr);


