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
    
// Helper function to translate text using Google Cloud Translation API
function translateText($text, $targetLang = 'en', $sourceLang = 'fr') {
    if (!defined('GOOGLE_API_KEY') || empty(GOOGLE_API_KEY) || empty($text)) {
        return $text; // Return original if no key or empty text
    }

    $url = 'https://translation.googleapis.com/language/translate/v2?key=' . GOOGLE_API_KEY;
    $data = [
        'q' => $text,
        'target' => $targetLang,
        'source' => $sourceLang,
        'format' => 'text'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    // Disable SSL verification for localhost debugging if needed
    $isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']);
    if ($isLocalhost) {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $result = json_decode($response, true);
        if (isset($result['data']['translations'][0]['translatedText'])) {
            // Decode HTML entities that Google might return (e.g. &#39; -> ')
            return html_entity_decode($result['data']['translations'][0]['translatedText'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    } else {
        error_log("Google Translate Error: HTTP $httpCode - Response: $response");
    }

    return $text; // Fallback to original
}

// Helper to recursively process content and translate changed fields
function processAndTranslate(&$newData, $oldData) {
    if (!defined('GOOGLE_API_KEY') || empty(GOOGLE_API_KEY)) {
        return;
    }

    foreach ($newData as $key => &$value) {
        // Translation needed for 'name', 'description', 'description2', 'title', 'note'
        $translatableFields = ['name', 'description', 'description2', 'title', 'note'];
        
        // Handling arrays (like menu categories)
        if (is_array($value)) {
            // If it's an indexed array of items (like menu items list)
            if (isset($value[0]) && is_array($value[0])) {
                foreach ($value as $index => &$item) {
                    $oldItem = isset($oldData[$key][$index]) ? $oldData[$key][$index] : [];
                    
                    foreach ($translatableFields as $field) {
                        if (isset($item[$field])) {
                            $fieldEn = $field . '_en';
                            
                            // Check if field changed OR if English translation is missing
                            $hasChanged = !isset($oldItem[$field]) || $item[$field] !== $oldItem[$field];
                            $missingTrans = !isset($item[$fieldEn]) || empty($item[$fieldEn]);
                            
                            if (($hasChanged || $missingTrans) && !empty($item[$field])) {
                                $item[$fieldEn] = translateText($item[$field]);
                            } elseif (empty($item[$field])) {
                                $item[$fieldEn] = ''; // Clear translation if original is empty
                            } elseif (!$hasChanged && isset($oldItem[$fieldEn])) {
                                // Keep existing translation if not changed
                                $item[$fieldEn] = $oldItem[$fieldEn];
                            }
                        }
                    }
                }
            } else {
                // Recursive call for nested associative arrays (like 'about', 'contact')
                $oldNested = isset($oldData[$key]) ? $oldData[$key] : [];
                processAndTranslate($value, $oldNested);
            }
        } 
        // Handling direct string fields in objects (like about.title)
        elseif (in_array($key, $translatableFields)) {
            $keyEn = $key . '_en';
            
            // Check if field changed OR if English translation is missing
            $hasChanged = !isset($oldData[$key]) || $value !== $oldData[$key];
            $missingTrans = !isset($newData[$keyEn]) || empty($newData[$keyEn]);
            
            if (($hasChanged || $missingTrans) && !empty($value)) {
                $newData[$keyEn] = translateText($value);
            } elseif (empty($value)) {
                $newData[$keyEn] = '';
            } elseif (!$hasChanged && isset($oldData[$keyEn])) {
                // Keep existing translation if not changed
                $newData[$keyEn] = $oldData[$keyEn];
            }
        }
    }
}
?>

<?php
// ... Previous code ...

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
        
        // Perform Translation Logic
        // 1. Load existing content to compare changes
        $oldContent = readJsonFile(CONTENT_FILE);
        
        // 2. Process and translate
        if ($oldContent) {
           processAndTranslate($sanitizedData, $oldContent);
        }
        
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
        
        $currentClientId = defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : '';
        $currentApiKey = defined('GOOGLE_API_KEY') ? GOOGLE_API_KEY : '';
        $isLocked = $currentClientId && 
                   strpos($currentClientId, 'YOUR_GOOGLE_CLIENT_ID_HERE') === false && 
                   strpos($currentClientId, '117827063022') === false && 
                   !Auth::isLoggedIn();

        if ($isLocked) {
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
        
        // Handle partial updates - if a field is missing, keep existing value
        $clientId = isset($data['clientId']) ? trim($data['clientId']) : $currentClientId;
        $apiKey = isset($data['apiKey']) ? trim($data['apiKey']) : $currentApiKey;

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
                         "// Google Cloud API Key for Translation (Optional)\n" .
                         "define('GOOGLE_API_KEY', '" . addslashes($apiKey) . "');\n\n" .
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
