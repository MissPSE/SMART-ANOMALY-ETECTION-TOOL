<?php
// upload_handler.php - Handle file uploads and analysis
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
$currentUser = $sessionManager->getCurrentUser();
if (!$currentUser) {
    echo json_encode(['success' => false, 'error' => 'Please login to upload files']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['file'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

$file = $_FILES['file'];
$fileName = $file['name'];
$fileSize = $file['size'];
$fileTmp = $file['tmp_name'];
$fileError = $file['error'];

// Check for upload errors
if ($fileError !== UPLOAD_ERR_OK) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
    ];
    $errorMsg = $errors[$fileError] ?? 'Unknown upload error';
    echo json_encode(['success' => false, 'error' => $errorMsg]);
    exit;
}

// Validate file size (max 100MB)
if ($fileSize > 100 * 1024 * 1024) {
    echo json_encode(['success' => false, 'error' => 'File size exceeds 100MB limit']);
    exit;
}

// Create uploads directory if it doesn't exist
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Generate unique filename
$extension = pathinfo($fileName, PATHINFO_EXTENSION);
$newFileName = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
$uploadPath = $uploadDir . $newFileName;

// Move uploaded file
if (move_uploaded_file($fileTmp, $uploadPath)) {
    // Simulate malware detection (replace with actual detection logic)
    // This is a mock detection - in production, integrate with ClamAV or other antivirus
    $results = ['Clean', 'Suspicious', 'Infected'];
    $risks = ['Low', 'Medium', 'High', 'Critical'];
    
    // Simple heuristic: check file extension for potentially dangerous types
    $dangerousExtensions = ['exe', 'dll', 'scr', 'bat', 'cmd', 'vbs', 'ps1', 'js'];
    $isDangerous = in_array(strtolower($extension), $dangerousExtensions);
    
    if ($isDangerous) {
        // Random result with bias towards suspicious/infected for dangerous extensions
        $randomResult = rand(0, 10) < 3 ? 'Clean' : (rand(0, 1) ? 'Suspicious' : 'Infected');
        $randomRisk = $randomResult === 'Clean' ? 'Low' : (rand(0, 1) ? 'Medium' : 'High');
    } else {
        // Random result with bias towards clean for safe extensions
        $randomResult = rand(0, 10) < 8 ? 'Clean' : (rand(0, 1) ? 'Suspicious' : 'Infected');
        $randomRisk = $randomResult === 'Clean' ? 'Low' : 'Medium';
    }
    
    $threats = $randomResult === 'Clean' ? 0 : rand(1, 8);
    
    // Save to database
    $stmt = $conn->prepare("
        INSERT INTO analysis_history (user_id, filename, file_size, result, risk, threats_found) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isissi", 
        $currentUser['id'], 
        $fileName, 
        $fileSize, 
        $randomResult, 
        $randomRisk, 
        $threats
    );
    $stmt->execute();
    $analysisId = $conn->insert_id;
    
    echo json_encode([
        'success' => true,
        'id' => $analysisId,
        'filename' => $fileName,
        'result' => $randomResult,
        'risk' => $randomRisk,
        'threats' => $threats
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to upload file']);
}
?>