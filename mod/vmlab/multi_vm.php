<?php
// URL of the API endpoint
$url = 'http://cmsuvmabackend.azurewebsites.net/api/multivm/get';

// Fetch content from the API
$response = file_get_contents($url);

// Check if request was successful
if ($response === false) {
    // Handle error
    echo "Error occurred while fetching data.";
} else {
    // Output the response
    echo $response;
}
