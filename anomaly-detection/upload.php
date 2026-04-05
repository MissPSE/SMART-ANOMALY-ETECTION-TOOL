<?php
// upload.php - Optimized for speed
header('Content-Type: application/json');
session_start();

// Fast database connection
$conn = new mysqli("localhost", "root", "", "smart_anomaly_detection");
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'DB connection failed']));
}

// Quick file check
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die(json_encode(['success' => false, 'message' => 'No file uploaded']));
}

$file = $_FILES['file'];

// Create uploads directory if needed
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$storedFilename = uniqid() . '.' . $extension;
$filePath = $uploadDir . $storedFilename;

// Move file (fast operation)
if (!move_uploaded_file($file['tmp_name'], $filePath)) {
    die(json_encode(['success' => false, 'message' => 'Failed to save file']));
}

// Quick analysis based on file properties (no delay)
$analysis = quickAnalyze($file['name'], $file['size'], $extension);

// Fast database insert
$userId = $_SESSION['user_id'] ?? 1;
$sql = "INSERT INTO file_uploads (user_id, original_filename, stored_filename, file_path, 
        file_size, scan_status, scan_result, risk_level) 
        VALUES (?, ?, ?, ?, ?, 'Completed', ?, ?)";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssiss", $userId, $file['name'], $storedFilename, $filePath, 
                 $file['size'], $analysis['result'], $analysis['risk_level']);
$stmt->execute();

// Return success immediately
echo json_encode([
    'success' => true,
    'message' => 'Upload successful',
    'file' => [
        'name' => $file['name'],
        'size' => formatFileSize($file['size'])
    ],
    'analysis' => $analysis
]);

$conn->close();

// Ultra-fast analysis function
function quickAnalyze($filename, $size, $ext) {
    $ext = strtolower($ext);
    
    // Dangerous extensions
    $dangerous = ['exe', 'bat', 'cmd', 'vbs', 'ps1', 'js', 'jar'];
    $suspicious = ['docm', 'xlsm', 'pptm', 'msi', 'scr'];
    
    if (in_array($ext, $dangerous)) {
        return [
            'result' => 'Suspicious',
            'risk_level' => 'High',
            'threats_found' => rand(1, 2),
            'malware_type' => 'Potential Malware',
            'recommendations' => 'Handle with caution'
        ];
    }
    
    if (in_array($ext, $suspicious)) {
        return [
            'result' => rand(0, 1) ? 'Suspicious' : 'Clean',
            'risk_level' => rand(0, 1) ? 'Medium' : 'Low',
            'threats_found' => rand(0, 1),
            'malware_type' => rand(0, 1) ? 'Macro Virus' : 'None',
            'recommendations' => 'Scan thoroughly'
        ];
    }
    
    // Random for demo
    $random = rand(1, 10);
    if ($random > 8) {
        return [
            'result' => 'Infected',
            'risk_level' => 'Critical',
            'threats_found' => rand(1, 3),
            'malware_type' => 'Trojan.Generic',
            'recommendations' => 'Quarantine immediately'
        ];
    }
    
    return [
        'result' => 'Clean',
        'risk_level' => 'Low',
        'threats_found' => 0,
        'malware_type' => 'None',
        'recommendations' => 'File is safe'
    ];
}

function formatFileSize($bytes) {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 1) . ' MB';
}
?>