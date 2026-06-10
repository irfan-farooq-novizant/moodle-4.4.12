<?php
// Include Moodle configuration file
require_once('../../config.php');
require_login();
global $DB, $USER;
//if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if parameters are set
//    if(isset($_POST['image_name']) && isset($_POST['image_id'])) {
        // Retrieve the parameters sent via POST
       //  $image_id = $_POST['image_id'];

         $image_id = optional_param('image_id', '', PARAM_TEXT);
         $image_name = optional_param('image_name', '', PARAM_TEXT);
         $module_id = optional_param('module_id', '', PARAM_TEXT);
         $meshcentral_id = optional_param('meshcentral_id', '', PARAM_TEXT);
         $multivm_id = optional_param('multivm_id', '', PARAM_TEXT);
                  
        //  $image_name = $_POST['image_name'];
        //  $module_id = $_POST['module_id'];
        //  $meshcentral_id = $_POST['meshcentral_id'];
        // API URL
        $url = 'http://cmsuvmabackend.azurewebsites.net/api/Instance';
        // Data to be sent

        $currentDate = new DateTime();
        $formattedDate = $currentDate->format('Y-m-d\TH:i:s.u\Z');

        $data = array(
            "imageid" => $image_id,
            "multivmid" => $multivm_id,
            "inputsource" => "moodle",
            "createdby" => $USER->email,
            "createdon"=> $formattedDate,
            "user_email"=> $USER->email
        );

        // Path to the CA certificates bundle
        $ca_cert_path = __DIR__ . '/plugins/cacert.pem'; // Assuming cacert.pem is in the plugins folder
        // Initialize curl
        $curl = curl_init();
        // Set curl options
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($data))
        ));

        curl_setopt($curl, CURLOPT_CAINFO, $ca_cert_path); // Set path to CA certificates bundle

        // Execute curl and get response
        $response = curl_exec($curl);

        // Check for errors
        if ($response === false) {
            $error_message = curl_error($curl);
            $response_data = array("error" => $error_message);
        } else {
            // Decode JSON response
            $response_data = json_decode($response, true);

            if (!empty($response_data['instance_multivm'])) {

                $instance_multivm = $response_data['instance_multivm'];

                foreach ($instance_multivm as $instance) {
                    $record = new stdClass();
                    $record->instance_id = $instance['id'];
                    $record->instance_name = $instance['instancename'];
                    $record->multivm_id = $multivm_id;
                    $record->status = $instance['status'];
                    $record->image_id = $image_id;
                    $record->module_id=$module_id;
                    $record->student_id=$USER->id;
                    $record->meshcentral_id = $instance['mc_node_id'];
                    $record->image_name = $instance['imagename'];
                    $record->added_by=$USER->id;
                    $record->added_on=date('Y-m-d H:i:s');

                    $instanceid = $DB->insert_record('cmsu_vmlab_instances', $record, true);

                    if ($instanceid) {
                        
                        $response_data['instance']['id'] = $instanceid; // Update the instance ID

                        $response_data['message'] = "Multi VM Instance created successfully.";
                    } else {
                        $response_data['error'] = "Failed to insert data into database.";
                    }
                    
                }

            }
            else {             
            // Insert data into Moodle's database
            if (!empty($response_data['instance'])) {
                $instance = $response_data['instance'];
                $record = new stdClass();
                
                // $module_id='165';
                // $meshcentral_id='423';
                // $image_name='Prsim CT';

                $record->instance_id = $instance['id'];
                $record->instance_name = $instance['instancename'];
                $record->multivm_id = $instance['multivmid'];
                $record->status = $instance['status'];
                $record->image_id = $instance['imageid'];
                $record->module_id=$module_id;
                $record->student_id=$USER->id;
                $record->meshcentral_id=$instance['mc_node_id'];
                $record->image_name=$image_name;
                $record->added_on=date('Y-m-d H:i:s');
                $record->added_by=$USER->id;
                // Insert the record into the mdl_cmsu_vmlab_instances table
                $instanceid = $DB->insert_record('cmsu_vmlab_instances', $record, true);
                // Check if the insertion was successful
                if ($instanceid) {

                    $response_data['instance']['id'] = $instanceid; // Update the instance ID

                    $response_data['message'] = "Instance created successfully.";
                } else {
                    $response_data['error'] = "Failed to insert data into database.";
                }
            }
        } //condition ended



        }
      //  } // if isset close
    //    } // if server request close

        // Get HTTP response code
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        // Close curl
        curl_close($curl);

        // Set content type to JSON
        header('Content-Type: application/json');

        // Output the response data
        echo json_encode(array("status" => $http_status, "response" => $response_data));

