<?php
// complete_upload.php - Assemble chunks and process file
header('Content-Type: application/json');
session_start();

require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);
$fileId = $input['fileId'];
$fileName = $input['fileName'];
$fileSize = $input['fileSize'];

$response = ['success' => false, 'message' => ''];

$tempDir = 'uploads/temp/' . $fileId;
$finalPath = 'uploads/' . uniqid() . '_' . $fileName;

// Check if all chunks exist
$chunks = glob($tempDir . '/chunk_*');
$totalChunks = count($chunks);

if ($totalChunks == 0) {
    $response['message'] = 'No chunks found';
    echo json_encode($response);
    exit;
}

// Assemble chunks
$finalFile = fopen($finalPath, 'wb');
for ($i = 0; $i < $totalChunks; $i++) {
    $chunkPath = $tempDir . '/chunk_' . $i;
    $chunkData = file_get_contents($chunkPath);
    fwrite($finalFile, $chunkData);
}
fclose($finalFile);

// Clean up temp directory
array_map('unlink', glob("$tempDir/*.*"));
rmdir($tempDir);

// Verify file size
if (filesize($finalPath) != $fileSize) {
    unlink($finalPath);
    $response['message'] = 'File size mismatch';
    echo json_encode($response);
    exit;
}

// Calculate hashes
$md5Hash = md5_file($finalPath);
$sha256Hash = hash_file('sha256', $finalPath);

// Insert into database
$userId = $_SESSION['user_id'] ?? 1;

$sql = "INSERT INTO file_uploads (user_id, original_filename, stored_filename, file_path, 
        file_size, file_type, md5_hash, sha256_hash, scan_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";

$stmt = $conn->prepare($sql);
$fileType = mime_content_type($finalPath);
$storedFilename = basename($finalPath);

$stmt->bind_param("isssisss", 
    $userId, $fileName, $storedFilename, $finalPath, 
    $fileSize, $fileType, $md5Hash, $sha256Hash
);

if (!$stmt->execute()) {
    $response['message'] = 'Database error';
    echo json_encode($response);
    exit;
}

$uploadId = $stmt->insert_id;

// Perform analysis
$analysisResult = performAnalysis($finalPath, $fileName);

// Update with results
$updateSql = "UPDATE file_uploads SET scan_status = 'Completed', 
              scan_result = ?, risk_level = ?, analyzed_at = NOW() 
              WHERE id = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param("ssi", 
    $analysisResult['result'], 
    $analysisResult['risk_level'], 
    $uploadId
);
$updateStmt->execute();

// Insert analysis details
$detailsSql = "INSERT INTO analysis_results (upload_id, threats_found, clean_files, 
               suspicious_files, scan_duration, malware_type, recommendations) 
               VALUES (?, ?, ?, ?, ?, ?, ?)";
$detailsStmt = $conn->prepare($detailsSql);
$detailsStmt->bind_param("iiissss", 
    $uploadId, 
    $analysisResult['threats_found'], 
    $analysisResult['clean_files'], 
    $analysisResult['suspicious_files'], 
    $analysisResult['scan_duration'], 
    $analysisResult['malware_type'], 
    $analysisResult['recommendations']
);
$detailsStmt->execute();

$response['success'] = true;
$response['message'] = 'File uploaded and analyzed successfully';
$response['analysis'] = $analysisResult;

echo json_encode($response);

// Analysis function
function performAnalysis($filePath, $filename) {
    // Simulate longer analysis for large files
    $fileSize = filesize($filePath);
    $analysisTime = min(10, max(2, floor($fileSize / (1024 * 1024))));
    sleep($analysisTime);
    
    // Mock analysis based on file size
    if ($fileSize > 1024 * 1024 * 1024) { // > 1GB
        $threatsFound = rand(0, 5);
        $result = $threatsFound > 0 ? 'Suspicious' : 'Clean';
        $riskLevel = $threatsFound > 2 ? 'High' : ($threatsFound > 0 ? 'Medium' : 'Low');
    } elseif ($fileSize > 100 * 1024 * 1024) { // > 100MB
        $threatsFound = rand(0, 3);
        $result = $threatsFound > 0 ? 'Suspicious' : 'Clean';
        $riskLevel = $threatsFound > 1 ? 'Medium' : 'Low';
    } else {
        $threatsFound = rand(0, 2);
        $result = $threatsFound > 0 ? 'Suspicious' : 'Clean';
        $riskLevel = $threatsFound > 0 ? 'Medium' : 'Low';
    }
    
    return [
        'result' => $result,
        'risk_level' => $riskLevel,
        'threats_found' => $threatsFound,
        'clean_files' => $threatsFound == 0 ? 1 : 0,
        'suspicious_files' => $threatsFound,
        'scan_duration' => $analysisTime . 's',
        'malware_type' => $threatsFound > 0 ? 'Generic Malware' : 'None',
        'recommendations' => getRecommendations($riskLevel, $fileSize)
    ];
}

function getRecommendations($riskLevel, $fileSize) {
    if ($fileSize > 1024 * 1024 * 1024) {
        return "Large file detected. Consider scanning with multiple engines. Ensure you have sufficient disk space.";
    }
    
    switch($riskLevel) {
        case 'High':
            return "Multiple threats detected. Quarantine file immediately and run full system scan.";
        case 'Medium':
            return "Suspicious patterns detected. Review file in sandbox environment before use.";
        default:
            return "File appears safe. Continue with normal operations.";
    }
}
?>