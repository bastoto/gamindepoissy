<?php
// ===================================
// API ENDPOINTS
// ===================================

require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

// Get action from request
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different actions
switch ($action) {
    
    case 'checkSetup':
        echo json_encode([
            'setupComplete' => Auth::isSetupComplete(),
            'loggedIn' => Auth::isLoggedIn(),
            'adminEmail' => Auth::isLoggedIn() ? (isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : null) : null,
            'adminName' => Auth::isLoggedIn() ? (isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : null) : null,
            'adminPicture' => Auth::isLoggedIn() ? (isset($_SESSION['admin_picture']) ? $_SESSION['admin_picture'] : null) : null
        ]);
        break;
    
    case 'registerGoogle':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $idToken = isset($data['idToken']) ? $data['idToken'] : '';
        
        if (empty($idToken)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID token required']);
            break;
        }
        
        $result = Auth::registerWithGoogle($idToken);
        echo json_encode($result);
        break;
    
    case 'loginGoogle':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $idToken = isset($data['idToken']) ? $data['idToken'] : '';
        
        if (empty($idToken)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID token required']);
            break;
        }
        
        $result = Auth::loginWithGoogle($idToken);
        echo json_encode($result);
        break;
    
    case 'logout':
        $result = Auth::logout();
        echo json_encode($result);
        break;
    
    case 'getContent':
        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
        
        $content = readJsonFile(CONTENT_FILE);
        if ($content) {
            echo json_encode(['success' => true, 'data' => $content]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to load content']);
        }
        break;
    
    case 'saveContent':
        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
            break;
        }
        
        // Sanitize the data
        $sanitizedData = sanitizeInput($data);
        
        if (writeJsonFile(CONTENT_FILE, $sanitizedData)) {
            echo json_encode(['success' => true, 'message' => 'Content saved successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to save content']);
        }
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
