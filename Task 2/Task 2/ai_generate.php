<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$type = isset($_POST['property_type']) ? trim($_POST['property_type']) : '';
$city = isset($_POST['city']) ? trim($_POST['city']) : '';

if (!$title || !$type || !$city) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Title, property type and city are required for description generation.']);
    exit;
}

if (OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE' || empty(OPENAI_API_KEY)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'OpenAI API key is not configured in config.php.']);
    exit;
}

$prompt = "Write a professional real estate listing description for a property with this information:\nTitle: {$title}\nType: {$type}\nCity: {$city}\nInclude benefits, lifestyle language, and a concise sales tone. Keep it under 120 words.";

$payload = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [[
        'role' => 'user',
        'content' => $prompt,
    ]],
    'max_tokens' => 220,
    'temperature' => 0.8,
];

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_API_KEY,
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to connect to OpenAI: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);
if ($httpCode !== 200 || empty($data['choices'][0]['message']['content'])) {
    http_response_code(500);
    $errorText = $data['error']['message'] ?? 'Unexpected API response.';
    echo json_encode(['success' => false, 'message' => 'OpenAI error: ' . $errorText]);
    exit;
}

$description = trim($data['choices'][0]['message']['content']);

echo json_encode(['success' => true, 'description' => $description]);
