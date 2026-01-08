<?php
// ===================================
// API ENDPOINTS
// ===================================

require_once 'config.php';
require_once 'oauth-config.php';
require_once 'auth.php';

// Include Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

use Dejurin\GoogleTranslateForFree;

header('Content-Type: application/json');

// Disable display_errors to prevent HTML from breaking JSON response
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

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
    
    case 'registerGoogleAccessToken':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $accessToken = isset($data['accessToken']) ? $data['accessToken'] : '';
        
        if (empty($accessToken)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Access token required']);
            break;
        }
        
        // Verify access token and get user info
        $userData = Auth::verifyAccessToken($accessToken);
        if (!$userData) {
            echo json_encode(['success' => false, 'message' => 'Invalid access token']);
            break;
        }
        
        // Check if already set up
        if (Auth::isSetupComplete()) {
            echo json_encode(['success' => false, 'message' => 'Admin already registered. Please sign in.']);
            break;
        }
        
        // Register this email as the admin
        $adminData = [
            'setupComplete' => true,
            'authorizedEmail' => $userData['email'],
            'googleId' => $userData['googleId'],
            'adminName' => $userData['name'],
            'registeredAt' => date('c'),
            'lastLogin' => date('c')
        ];
        
        if (writeJsonFile(ADMIN_FILE, $adminData)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $userData['email'];
            $_SESSION['admin_name'] = $userData['name'];
            $_SESSION['admin_picture'] = $userData['picture'];
            $_SESSION['login_time'] = time();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Admin account created successfully',
                'email' => $userData['email'],
                'name' => $userData['name']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create admin account']);
        }
        break;
    
    case 'loginGoogleAccessToken':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $accessToken = isset($data['accessToken']) ? $data['accessToken'] : '';
        
        if (empty($accessToken)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Access token required']);
            break;
        }
        
        // Verify access token
        $userData = Auth::verifyAccessToken($accessToken);
        if (!$userData) {
            echo json_encode(['success' => false, 'message' => 'Invalid access token']);
            break;
        }
        
        // Check if setup is complete
        if (!Auth::isSetupComplete()) {
            echo json_encode(['success' => false, 'message' => 'No admin registered. Please set up first.', 'needsSetup' => true]);
            break;
        }
        
        // Check if email matches registered admin
        $adminData = readJsonFile(ADMIN_FILE);
        if (!$adminData || strtolower($userData['email']) !== strtolower($adminData['authorizedEmail'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'This Google account is not authorized.',
                'unauthorized' => true
            ]);
            break;
        }
        
        // Login successful
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $userData['email'];
        $_SESSION['admin_name'] = $userData['name'];
        $_SESSION['admin_picture'] = $userData['picture'];
        $_SESSION['login_time'] = time();
        
        $adminData['lastLogin'] = date('c');
        writeJsonFile(ADMIN_FILE, $adminData);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'email' => $userData['email'],
            'name' => $userData['name'],
            'picture' => $userData['picture']
        ]);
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
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data) {
                throw new Exception("Invalid JSON data");
            }
            
            // Sanitize the data
            $sanitizedData = sanitizeInput($data);
            
            // Perform Translation Logic
            // 1. Load existing content to compare changes
            $oldContent = readJsonFile(CONTENT_FILE);
            
            // 2. Process and translate
             // Increase time limit for translations (python is slower)
             set_time_limit(300);
             if ($oldContent) {
                // Determine active languages
                $activeLanguages = isset($sanitizedData['settings']['languages']) ? $sanitizedData['settings']['languages'] : ['fr', 'en'];
                processAndTranslate($sanitizedData, $oldContent, $activeLanguages);
             }
            
            if (writeJsonFile(CONTENT_FILE, $sanitizedData)) {
                echo json_encode(['success' => true, 'message' => 'Content saved successfully']);
            } else {
                throw new Exception("Failed to write to content file");
            }
        } catch (Exception $e) {
            error_log("Save Error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'saveGoogleConfig':
        // Only allow saving if not already configured or if admin is logged in
        require_once 'oauth-config.php';
        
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

        // Sanitized content for oauth-config.php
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
                         "}\n";

        if (file_put_contents('oauth-config.php', $configContent)) {
            // Invalidate opcache to ensure immediate effect
            if (function_exists('opcache_invalidate')) {
                opcache_invalidate('oauth-config.php', true);
            }
            echo json_encode(['success' => true, 'message' => 'Configuration saved successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to save configuration']);
        }
        break;
    
    case 'migrateToKV':
        // Migration endpoint: copies data from JSON files to Vercel KV
        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
        
        if (!StorageManager::isUsingKV()) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'message' => 'Vercel KV is not available. Migration is only needed when KV is configured.'
            ]);
            break;
        }
        
        try {
            $migrated = [];
            $errors = [];
            
            // Migrate admin.json
            $adminFile = DATA_DIR . 'admin.json';
            if (file_exists($adminFile)) {
                $adminData = json_decode(file_get_contents($adminFile), true);
                if ($adminData && StorageManager::set('admin_config', $adminData)) {
                    $migrated[] = 'admin_config';
                } else {
                    $errors[] = 'Failed to migrate admin_config';
                }
            }
            
            // Migrate content.json
            $contentFile = DATA_DIR . 'content.json';
            if (file_exists($contentFile)) {
                $contentData = json_decode(file_get_contents($contentFile), true);
                if ($contentData && StorageManager::set('content_config', $contentData)) {
                    $migrated[] = 'content_config';
                } else {
                    $errors[] = 'Failed to migrate content_config';
                }
            }
            
            if (count($errors) > 0) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Migration completed with errors',
                    'migrated' => $migrated,
                    'errors' => $errors
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'Data successfully migrated to Vercel KV',
                    'migrated' => $migrated
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Migration failed: ' . $e->getMessage()
            ]);
        }
        break;
    
    case 'storageStatus':
        // Get storage backend status (for debugging)
        if (!Auth::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
        
        echo json_encode([
            'success' => true,
            'usingKV' => StorageManager::isUsingKV(),
            'backend' => StorageManager::isUsingKV() ? 'Vercel KV' : 'JSON Files',
            'kvUrl' => getenv('KV_REST_API_URL') ? 'configured' : 'not configured',
            'kvToken' => getenv('KV_REST_API_TOKEN') ? 'configured' : 'not configured'
        ]);
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

// ===================================
// HELPER FUNCTIONS
// ===================================

// Helper function to translate text using PHP library
function translateText($text, $targetLang = 'en', $sourceLang = 'fr') {
    if (empty($text)) {
        return $text;
    }

    try {
        $translator = new GoogleTranslateForFree();
        $translated = $translator->translate($sourceLang, $targetLang, $text, 3); // 3 attempts

        if ($translated && $translated !== $text) {
             return html_entity_decode($translated, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    } catch (Exception $e) {
        // Silently fail or log to standard error log if needed
    }
    
    return $text; // Fallback
}

// Helper to recursively process content and translate changed fields
function processAndTranslate(&$newData, $oldData, $languages = ['en']) {
    $translatableFields = ['name', 'description', 'description2', 'title', 'note', 'section_name'];
    
    // Special handling for static translations (UI text)
    if (isset($newData['translations']) && isset($newData['translations']['fr'])) {
        foreach ($languages as $lang) {
            if ($lang === 'fr') continue;

            if (!isset($newData['translations'][$lang])) {
                $newData['translations'][$lang] = [];
            }

            foreach ($newData['translations']['fr'] as $key => $frValue) {
                // If translation missing or empty, translate it
                if (!isset($newData['translations'][$lang][$key]) || empty($newData['translations'][$lang][$key])) {
                    // Avoid translating structural keys if any, but here we assume flat key-value
                    $newData['translations'][$lang][$key] = translateText($frValue, $lang);
                }
            }
        }
    }
    
    foreach ($newData as $key => &$value) {
        // Handling arrays
        if (is_array($value)) {
            // If it's an indexed array (like menu sections or items)
            if (isset($value[0]) && is_array($value[0])) {
                foreach ($value as $index => &$item) {
                    // Find the old item by id if available, otherwise by index
                    $oldItem = [];
                    if (isset($item['id']) && isset($oldData[$key])) {
                        foreach ($oldData[$key] as $oldCandidate) {
                            if (isset($oldCandidate['id']) && $oldCandidate['id'] === $item['id']) {
                                $oldItem = $oldCandidate;
                                break;
                            }
                        }
                    } elseif (isset($oldData[$key][$index])) {
                        $oldItem = $oldData[$key][$index];
                    }
                    
                    // Translate translatable fields in this item
                    foreach ($translatableFields as $field) {
                        if (isset($item[$field])) {
                            foreach ($languages as $lang) {
                                if ($lang === 'fr') continue;

                                $fieldLang = $field . '_' . $lang;
                                
                                $hasChanged = !isset($oldItem[$field]) || $item[$field] !== $oldItem[$field];
                                $translationExists = isset($oldItem[$fieldLang]) && !empty($oldItem[$fieldLang]);
                                
                                if (($hasChanged || !$translationExists) && !empty($item[$field])) {
                                    $item[$fieldLang] = translateText($item[$field], $lang);
                                } elseif (empty($item[$field])) {
                                    $item[$fieldLang] = '';
                                } elseif (!$hasChanged && $translationExists) {
                                    $item[$fieldLang] = $oldItem[$fieldLang];
                                }
                            }
                        }
                    }
                    
                    // Recursively process nested arrays (like 'items' inside menu sections)
                    if (isset($item['items']) && is_array($item['items'])) {
                        processAndTranslate($item, $oldItem, $languages);
                    }
                }
            } else {
                // Recursive call for nested associative arrays (like 'about', 'services', etc.)
                $oldNested = isset($oldData[$key]) ? $oldData[$key] : [];
                processAndTranslate($value, $oldNested, $languages);
            }
        } 
        // Handling direct string fields
        elseif (in_array($key, $translatableFields)) {
            $hasChanged = !isset($oldData[$key]) || $value !== $oldData[$key];

            foreach ($languages as $lang) {
                if ($lang === 'fr') continue;

                $keyLang = $key . '_' . $lang;
                $translationExists = isset($oldData[$keyLang]) && !empty($oldData[$keyLang]);
                
                if (($hasChanged || !$translationExists) && !empty($value)) {
                    $newData[$keyLang] = translateText($value, $lang);
                } elseif (empty($value)) {
                    $newData[$keyLang] = '';
                } elseif (!$hasChanged && $translationExists) {
                    $newData[$keyLang] = $oldData[$keyLang];
                }
            }
        }
    }
}
?>
