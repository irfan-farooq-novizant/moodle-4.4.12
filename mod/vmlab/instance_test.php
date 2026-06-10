<?php

// // Include necessary Moodle files
// require_once(__DIR__ . '/../../config.php');

// use GuzzleHttp\Client;

// // Define the API endpoint
// $url = 'http://cmsuvmabackend.azurewebsites.net/api/Instance';

// // Data to be sent in the request
// $data = array(
//     'ImageId' => 58,
//     'InputSource' => 'Moodle',
//     'CreatedBy' => 'inam318@gmail.com'
// );

// try {
//     // Create a new Guzzle HTTP client
//     $client = new Client();

//     // Send POST request to the API endpoint
//     $response = $client->post($url, [
//         'json' => $data,
//         'headers' => [
//             'Content-Type' => 'application/json'
//         ]
//     ]);

//     // Check if the request was successful
//     if ($response->getStatusCode() == 200) {
//         // Decode JSON response
//         $responseData = json_decode($response->getBody(), true);
        
//         // Check if response is successful
//         if ($responseData !== null && isset($responseData['success']) && $responseData['success']) {
//             echo 'API call successful! Response: ' . $response->getBody();
//         } else {
//             echo 'API call failed. Response: ' . $response->getBody();
//         }
//     } else {
//         echo 'API call failed with status code: ' . $response->getStatusCode();
//     }
// } catch (Exception $e) {
//     echo 'Exception: ' . $e->getMessage();
// }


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
?>