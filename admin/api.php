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

    case 'saveGoogleConfig':
        // Only allow saving if not already configured or if admin is logged in
        require_once 'google-config.php';
        if (defined('GOOGLE_CLIENT_ID') && strpos(GOOGLE_CLIENT_ID, 'YOUR_GOOGLE_CLIENT_ID_HERE') === false && strpos(GOOGLE_CLIENT_ID, '117827063022') === false && !Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Configuration locked. Login required to change.']);
            break;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $clientId = isset($data['clientId']) ? trim($data['clientId']) : '';

        // Validate Client ID format
        if (empty($clientId) || strpos($clientId, '.apps.googleusercontent.com') === false) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid Google Client ID format']);
            break;
        }

        // Sanitized content for google-config.php
        $configContent = "<?php\n" .
                         "// ===================================\n" .
                         "// GOOGLE OAUTH CONFIGURATION\n" .
                         "// ===================================\n\n" .
                         "// IMPORTANT: Replace this with your actual Google OAuth Client ID\n" .
                         "// Get one from: https://console.cloud.google.com/apis/credentials\n" .
                         "define('GOOGLE_CLIENT_ID', '" . addslashes($clientId) . "');\n\n" .
                         "// Check if Client ID is configured (not placeholder)\n" .
                         "function isGoogleOAuthConfigured() {\n" .
                         "    return defined('GOOGLE_CLIENT_ID') \n" .
                         "        && GOOGLE_CLIENT_ID !== '' \n" .
                         "        && GOOGLE_CLIENT_ID !== 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com'\n" .
                         "        && strpos(GOOGLE_CLIENT_ID, '.apps.googleusercontent.com') !== false;\n" .
                         "}\n" .
                         "?>";

        if (file_put_contents('google-config.php', $configContent)) {
            // Invalidate opcache to ensure immediate effect
            if (function_exists('opcache_invalidate')) {
                opcache_invalidate('google-config.php', true);
            }
            echo json_encode(['success' => true, 'message' => 'Configuration saved successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to save configuration']);
        }
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
