<?php
// upload_chunk.php - Handle chunked file uploads
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_FILES['fileChunk']['error'] !== UPLOAD_ERR_OK) {
    $response['message'] = 'Chunk upload failed';
    echo json_encode($response);
    exit;
}

$chunkIndex = $_POST['chunkIndex'];
$totalChunks = $_POST['totalChunks'];
$fileId = $_POST['fileId'];
$fileName = $_POST['fileName'];
$fileSize = $_POST['fileSize'];

// Create temp directory for chunks
$tempDir = 'uploads/temp/' . $fileId;
if (!file_exists($tempDir)) {
    mkdir($tempDir, 0777, true);
}

// Save chunk
$chunkPath = $tempDir . '/chunk_' . $chunkIndex;
if (!move_uploaded_file($_FILES['fileChunk']['tmp_name'], $chunkPath)) {
    $response['message'] = 'Failed to save chunk';
    echo json_encode($response);
    exit;
}

$response['success'] = true;
$response['message'] = 'Chunk ' . ($chunkIndex + 1) . ' of ' . $totalChunks . ' uploaded';
echo json_encode($response);
?>