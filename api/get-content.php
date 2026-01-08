<?php
// ===================================
// PUBLIC API: GET CONTENT
// ===================================
// Serves website content from storage (KV or JSON)

require_once __DIR__ . '/../admin/storage.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Disable display_errors to prevent HTML from breaking JSON response
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

try {
    // Get content from storage
    $content = StorageManager::get('content_config');
    
    if ($content) {
        echo json_encode($content, JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode([
            'error' => 'Content not found',
            'message' => 'No content data available'
        ]);
    }
} catch (Exception $e) {
    error_log('[get-content.php] Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ]);
}
?>
