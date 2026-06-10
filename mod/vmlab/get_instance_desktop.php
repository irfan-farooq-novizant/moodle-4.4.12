<?php
        require_once('../../config.php');
        require_login();
        global $DB, $USER;
         $instance_name = optional_param('instance_name', '', PARAM_TEXT);
         $user_email = optional_param('user_email', '', PARAM_TEXT);
        //$created_by = optional_param('created_by', '', PARAM_TEXT);
        // Define the URL of the API endpoint
        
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
             $url_get_desktop="http://cmsuvmabackend.azurewebsites.net/api/vm/get-token?instanceName=$instancename&instanceType=$instance_type&userEmail=$createdby";
            
       //    echo "<br><br>"; 
         $response_vm_desktop = file_get_contents($url_get_desktop);
            // Check if the request was successful
            if ($response_vm_desktop !== false) {
                echo $response_vm_desktop;
                // Decode the JSON response
//                $data_vm_status = json_decode($response_vm_desktop);

            }// vm status end
 
        } //check if instance match
        } //vm list end



 
} else {
    echo "Error fetching API content.";
}

