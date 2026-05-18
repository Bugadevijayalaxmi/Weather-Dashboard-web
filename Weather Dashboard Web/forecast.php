<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';
if (!$apiKey) {
    echo json_encode(['cod' => '500', 'message' => 'API key not set']);
    exit;
}

if (isset($_GET['city'])) {
    $city = $_GET['city'];
    $url = "https://api.openweathermap.org/data/2.5/forecast?q=" . urlencode($city) . "&appid=" . $apiKey . "&units=metric";
} elseif (isset($_GET['lat']) && isset($_GET['lon'])) {
    $lat = $_GET['lat'];
    $lon = $_GET['lon'];
    $url = "https://api.openweathermap.org/data/2.5/forecast?lat=" . $lat . "&lon=" . $lon . "&appid=" . $apiKey . "&units=metric";
} else {
    echo json_encode(['cod' => '400', 'message' => 'City or coordinates required']);
    exit;
}

$context = stream_context_create([
    'http' => [
        'timeout' => 10,
    ]
]);

$response = file_get_contents($url, false, $context);
if ($response === false) {
    echo json_encode(['cod' => '500', 'message' => 'API request failed']);
} else {
    echo $response;
}
