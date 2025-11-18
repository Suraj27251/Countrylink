<?php
// process_registration.php: Handles registration form submission and file uploads

// Set response header
header('Content-Type: text/plain');

// Helper: Save uploaded file and return its path
function save_upload($file, $folder = 'uploads') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return '';
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('file_', true) . '.' . $ext;
    $target = __DIR__ . '/../' . $folder . '/' . $filename;
    if (!is_dir(__DIR__ . '/../' . $folder)) {
        mkdir(__DIR__ . '/../' . $folder, 0777, true);
    }
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $folder . '/' . $filename;
    }
    return '';
}

// Collect POST data
$fields = [
    'firstname', 'lastname', 'email', 'phone', 'address',
    'installation_type', 'wifi_router', 'location', 'plan', 'plan_duration',
    'router_deposit', 'plan_amount', 'total_amount'
];
$data = [];
foreach ($fields as $f) {
    $data[$f] = isset($_POST[$f]) ? trim($_POST[$f]) : '';
}

// Handle file uploads
$id_proof_path = save_upload($_FILES['id_proof'] ?? null);
$address_proof_path = save_upload($_FILES['address_proof'] ?? null);

// Store in database (example: MySQL)
require_once 'db.php';
$stmt = $conn->prepare("INSERT INTO registrations (firstname, lastname, email, phone, address, installation_type, wifi_router, location, plan, plan_duration, router_deposit, plan_amount, total_amount, id_proof, address_proof, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param(
    'sssssssssssssss',
    $data['firstname'], $data['lastname'], $data['email'], $data['phone'], $data['address'],
    $data['installation_type'], $data['wifi_router'], $data['location'], $data['plan'], $data['plan_duration'],
    $data['router_deposit'], $data['plan_amount'], $data['total_amount'],
    $id_proof_path, $address_proof_path
);
if ($stmt->execute()) {
    echo 'Registration saved successfully.';
} else {
    http_response_code(500);
    echo 'Database error: ' . $stmt->error;
}
$stmt->close();
$conn->close();
