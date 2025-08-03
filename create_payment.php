<?php

require_once './secret/config.php';

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];

// Gate-E API parameters
$url = 'https://www.test.gate-e.com/api/process.php';
$data = [
    'unique_id' => $Personal_unique_id,
    'api_type' => 2,
    'action' => 'background',
    'amount' => 1.5,
    'callback_url' => 'http://localhost/E-Gatway-API/callback.php',
    'name' => $name,
    'email' => $email,
    'mobile' => $mobile
];

// Initialize cURL
$ch = curl_init($url);

// cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // return the response as a string instead of printing it directly
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Sets the data to send in the POST body

// Execute request (Send the request to the API)
$response = curl_exec($ch); // stored JSON as a string
curl_close($ch);

// Convert response to array
$result = json_decode($response, true);

// Check result
if ($result && isset($result['status']) && $result['status'] === 'success') {
    // Redirect to payment URL
    header("Location: " . $result['payment_url']);
    exit;
} else {
    echo "<h3>Error initiating payment:</h3>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
}
