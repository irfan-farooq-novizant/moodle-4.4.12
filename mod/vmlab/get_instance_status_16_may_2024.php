<?php
        require_once('../../config.php');
        require_login();
        global $DB, $USER;
        // $instance_name = optional_param('instance_name', '', PARAM_TEXT);
        // $user_email = optional_param('user_email', '', PARAM_TEXT);
        function get_vm_status(){
        // Define the URL of the API endpoint
        $created_by = optional_param('created_by', '', PARAM_TEXT);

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

     $url_get_vm_status="http://cmsuvmabackend.azurewebsites.net/api/vm/status?instanceName=$instancename&userEmail=$createdby&parent_instance_name=$parent_instancename&instanceType=$instance_type";
//    echo "<br><br>"; 
    $response_vm_status = file_get_contents($url_get_vm_status);
            // Check if the request was successful
            if ($response_vm_status !== false) {
                // Decode the JSON response
                $data_vm_status = json_decode($response_vm_status);
                    if ($data_vm_status !== null) {
                        // Output the status
                        // echo "Status: " . $data->status;   
                        // echo "Mesh_id: " . $data->mc_node_id;
                        if($data_vm_status->mc_node_id!==null){
                                $sql = "UPDATE {cmsu_vmlab_instances} SET meshcentral_id = ? WHERE instance_name = ?";
                                $params = array($data_vm_status->mc_node_id, $instancename);
                                $run_update=$DB->execute($sql, $params);
                                if ($run_update =='1') {                    
                                    echo "Record updated successfully!";
                                } else {
                                    echo "Error updating record!: ";
                                }                   
                        }
                    } else {
                        echo "Error decoding JSON response.";
                    }// vm mc_node_id updates end

            }// vm status end

 } //vm list end

} else {
    echo "Error fetching API content.";
}

}