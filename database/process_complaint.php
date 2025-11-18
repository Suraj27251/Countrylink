<?php
// Handle complaint form submission and file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $uploadDir = __DIR__ . '/../uploads/';
    $uploadedFile = '';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['file']['tmp_name'];
        $fileName = basename($_FILES['file']['name']);
        $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $fileName);
        $destPath = $uploadDir . uniqid('complaint_', true) . '_' . $fileName;
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $uploadedFile = $destPath;
        }
    }
    // Store complaint in database
    require_once __DIR__ . '/db.php';
    $stmt = $conn->prepare("INSERT INTO complaints (name, email, subject, message, file_path, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param('sssss', $name, $email, $subject, $message, $uploadedFile);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();

    // Email notification
    $adminEmail = 'countrylinkq@gmail.com'; // Admin email updated
    $mailSubject = "New Complaint Received: $subject";
    $mailMessage = "A new complaint has been submitted.\n\n"
        . "Name: $name\n"
        . "Email: $email\n"
        . "Subject: $subject\n"
        . "Message: $message\n";
    if ($uploadedFile) {
        $mailMessage .= "\nUploaded file: " . basename($uploadedFile);
    }
    $headers = "From: noreply@countrylink.com\r\n";
    @mail($adminEmail, $mailSubject, $mailMessage, $headers);

    echo json_encode(['success' => $ok, 'file' => $uploadedFile]);
    exit;
}
?>