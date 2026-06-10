<?php
//echo  get_gwt_token();

function get_gwt_token(){

// Set the URL for the token request
$url = 'https://login.microsoftonline.com/bc2fd006-b7e7-42c2-bc10-309b4f349c8e/oauth2/v2.0/token';

// Prepare the data to send in the POST request
$fields = [
    'client_id' => '1b6005e6-aa88-4714-a005-c6e817099dc6',
    'client_secret' => 's2b8Q~-2VEL-p0e.JL6Hoh_PG7UAQdunev-msbQU',
    'grant_type' => 'client_credentials',
    'scope' => 'api://1b6005e6-aa88-4714-a005-c6e817099dc6/.default'
];

// Initialize a cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

// Optionally set headers (including the cookie from Postman)
$headers = [
    'Cookie: esctx=PAQABBwEAAADW6jl31mB3T7ugrWTT8pFe5FhE9VEUVOfk94ihIUgt-cNSbN1VNeRgEe3b0O5JGNls22zwP8QFuAA5BI-zM88esWaGAl7bgUiDvWXwsBnErNkiyTN1Q0nmBBrc4GOHpQN6SgvvNjXK5d7taFqWkbFgZbXZ3HzPaadYCCb6CsCP_DcrKT3Qr2Ych9x0cluV39MgAA; fpc=AtHVuM5rIABLhjWrsGTCvNwancGdAQAAAO18qd4OAAAA; stsservicecookie=estsfd; x-ms-gateway-slice=estsfd'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Disable SSL verification (not recommended for production)
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

// Execute the request and get the response
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'cURL error: ' . curl_error($ch);
} else {
    // Decode the JSON response
    $responseData = json_decode($response, true);
    
    // Print the token from the response
    if (isset($responseData['access_token'])) {
        return  $responseData['access_token'];

    } else {
        return 'Error retrieving access token.';
    }
}

// Close the cURL session
curl_close($ch);
}

function fn_call_api($url, $data){
    $get_token = get_gwt_token();
    $ca_cert_path = __DIR__ . '/plugins/cacert.pem';
    $curl = curl_init();

    if (!$curl) {
        throw new Exception('Failed to initialize cURL session.');
    }

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true); 
    $json_data = json_encode($data);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $json_data);

    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($json_data),
        'Authorization: Bearer ' . $get_token, 
        'ApiKey: 188cac9e-7cba-88a8-8cde-a217168ccb7c'
    ));
    curl_setopt($curl, CURLOPT_CAINFO, $ca_cert_path);
    $response = curl_exec($curl);
    if ($response === false) {
        throw new Exception('cURL execution failed: ' . curl_error($curl));
    }
    $info = curl_getinfo($curl);

    curl_close($curl);
    return $response;
}

function fn_call_api_with_out_data($url){
    
    // echo "<pre>";
    // echo "<br>";
    // print_r($url);
    // echo "</pre>";
     $get_token = get_gwt_token();

    if (empty($get_token)) {
        echo "Token is empty or invalid.\n";
        return;
    }

    $ca_cert_path = __DIR__ . '/plugins/cacert.pem';

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $get_token,
        'ApiKey: 188cac9e-7cba-88a8-8cde-a217168ccb7c'
    ));
    
    // SSL options
    curl_setopt($curl, CURLOPT_CAINFO, $ca_cert_path);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);  // Bypass for testing only
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);  // Bypass for testing only

    // Verbose logging
    $verbose = fopen('php://temp', 'w+');
    curl_setopt($curl, CURLOPT_VERBOSE, true);
    curl_setopt($curl, CURLOPT_STDERR, $verbose);

    $response = curl_exec($curl);
    
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    // echo "HTTP Status Code: " . $http_code . "\n";
    // echo "Raw Response: " . $response . "\n";


    if (curl_errno($curl)) {
        $error_msg = curl_error($curl);
        echo "cURL error: " . $error_msg . "\n";
        rewind($verbose);
        $verbose_log = stream_get_contents($verbose);
        echo "Verbose information:\n" . $verbose_log . "\n";
    }

    curl_close($curl);


    return $response;
}
//}

?>
