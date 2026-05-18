<?php
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$propertyId = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (!$propertyId || !$name || !$mobile || !$email || !$message) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO enquiries (property_id, name, mobile, email, message, created_at) VALUES (:property_id, :name, :mobile, :email, :message, NOW())');
$stmt->execute([
    'property_id' => $propertyId,
    'name' => $name,
    'mobile' => $mobile,
    'email' => $email,
    'message' => $message,
]);

echo json_encode(['success' => true, 'message' => 'Your enquiry has been submitted. We will contact you shortly.']);
