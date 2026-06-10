<?php

// API URL
$url = 'http://cmsuvmabackend.azurewebsites.net/api/Instance';

// Data to be sent
$data = array(
    "ImageId" => 58,
    "InputSource" => "Moodle",
    "CreatedBy" => "inam318@gmail.com"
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
    echo "Error occurred: $error_message\n";
} else {
    // Print response
    echo "Response: $response\n";
}

// Get HTTP response code
$http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
echo "HTTP Status Code: $http_status\n";

// Close curl
curl_close($curl);


// check condition if result is not empty....
// $module_id='165';
// //$student_id='2';
// $instance_id='76';
// $instance_name='ABCPrismInstacne1003';
// $meshcentral_id='423';
// $status='Pending';
// $multivm_id='3';
// $image_id='21';
// $image_name='Prsim CT';

// $instance_obj=new stdClass();
// $instance_obj->module_id=$module_id;
// $instance_obj->student_id=$USER->id;
// $instance_obj->instance_id=$instance_id;
// $instance_obj->instance_name=$instance_name;
// $instance_obj->meshcentral_id=$meshcentral_id;
// $instance_obj->added_on=date('Y-m-d H:i:s');
// $instance_obj->added_by=$USER->id;
// $instance_obj->status=$status;
// $instance_obj->multivm_id=$multivm_id;
// $instance_obj->image_id=$image_id;
// $instance_obj->image_name=$image_name;
 
// $instance_id = $DB->insert_record('cmsu_vmlab_instances', $instance_obj);

// return $instance_id;

