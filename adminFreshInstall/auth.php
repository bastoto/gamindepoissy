<?php
// ===================================
// GOOGLE OAUTH AUTHENTICATION
// ===================================

require_once 'config.php';
require_once 'oauth-config.php';

class Auth {
    
    // Check if admin setup is complete (Google account linked)
    public static function isSetupComplete() {
        $adminData = readJsonFile(ADMIN_FILE);
        return $adminData && isset($adminData['setupComplete']) && $adminData['setupComplete'] === true;
    }
    
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
    
    // Get the registered admin email
    public static function getAdminEmail() {
        $adminData = readJsonFile(ADMIN_FILE);
        return $adminData && isset($adminData['authorizedEmail']) ? $adminData['authorizedEmail'] : null;
    }
    
    // Verify Google ID token
    public static function verifyGoogleToken($idToken) {
        // Use Google's tokeninfo endpoint to verify the token
        $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Disable SSL verification ONLY for localhost/WAMP debugging
        // In production, this MUST be true for security
        $isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !$isLocalhost);
        
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            error_log("Google Auth Error: HTTP $httpCode - Response: $response - Curl Error: $curlError");
            return null;
        }
        
        $tokenData = json_decode($response, true);
        
        // Verify the token contains required fields
        if (!isset($tokenData['email']) || !isset($tokenData['sub'])) {
            error_log("Google Auth Error: Missing email or sub in token data.");
            return null;
        }
        
        // Verify audience (Client ID) matches ours
        if (defined('GOOGLE_CLIENT_ID') && isset($tokenData['aud']) && $tokenData['aud'] !== GOOGLE_CLIENT_ID) {
            error_log("Google Auth Error: Audience mismatch. Token aud: " . $tokenData['aud'] . " !== Config ID: " . GOOGLE_CLIENT_ID);
            return null;
        }
        
        // Verify email is verified
        if (!isset($tokenData['email_verified']) || $tokenData['email_verified'] !== 'true') {
            error_log("Google Auth Error: Email not verified.");
            return null;
        }
        
        return [
            'email' => $tokenData['email'],
            'googleId' => $tokenData['sub'],
            'name' => isset($tokenData['name']) ? $tokenData['name'] : null,
            'picture' => isset($tokenData['picture']) ? $tokenData['picture'] : null
        ];
    }
    
    // Verify Google Access Token (for OAuth popup fallback)
    public static function verifyAccessToken($accessToken) {
        // Use Google's userinfo endpoint to verify the access token
        $url = 'https://www.googleapis.com/oauth2/v3/userinfo';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken
        ]);
        
        // Disable SSL verification ONLY for localhost/WAMP debugging
        $isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !$isLocalhost);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            error_log("Google Access Token Error: HTTP $httpCode - Response: $response - Curl Error: $curlError");
            return null;
        }
        
        $userData = json_decode($response, true);
        
        // Verify required fields
        if (!isset($userData['email']) || !isset($userData['sub'])) {
            error_log("Google Access Token Error: Missing email or sub in userinfo response.");
            return null;
        }
        
        // Verify email is verified
        if (!isset($userData['email_verified']) || $userData['email_verified'] !== true) {
            error_log("Google Access Token Error: Email not verified.");
            return null;
        }
        
        return [
            'email' => $userData['email'],
            'googleId' => $userData['sub'],
            'name' => isset($userData['name']) ? $userData['name'] : null,
            'picture' => isset($userData['picture']) ? $userData['picture'] : null
        ];
    }
    
    // Register first admin with Google (first-time setup)
    public static function registerWithGoogle($idToken) {
        if (self::isSetupComplete()) {
            return ['success' => false, 'message' => 'Admin already registered. Please sign in.'];
        }
        
        // Verify the Google token
        $userData = self::verifyGoogleToken($idToken);
        
        if (!$userData) {
            return ['success' => false, 'message' => 'Invalid Google authentication'];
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
            // Log them in
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $userData['email'];
            $_SESSION['admin_name'] = $userData['name'];
            $_SESSION['admin_picture'] = $userData['picture'];
            $_SESSION['login_time'] = time();
            
            return [
                'success' => true, 
                'message' => 'Admin account created successfully',
                'email' => $userData['email'],
                'name' => $userData['name']
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to create admin account'];
    }
    
    // Login with Google
    public static function loginWithGoogle($idToken) {
        if (!self::isSetupComplete()) {
            return ['success' => false, 'message' => 'No admin registered. Please set up first.', 'needsSetup' => true];
        }
        
        // Verify the Google token
        $userData = self::verifyGoogleToken($idToken);
        
        if (!$userData) {
            return ['success' => false, 'message' => 'Invalid Google authentication'];
        }
        
        // Check if email matches the registered admin
        $adminData = readJsonFile(ADMIN_FILE);
        
        if (!$adminData || !isset($adminData['authorizedEmail'])) {
            return ['success' => false, 'message' => 'Invalid admin configuration'];
        }
        
        if (strtolower($userData['email']) !== strtolower($adminData['authorizedEmail'])) {
            return [
                'success' => false, 
                'message' => 'This Google account is not authorized to access the admin panel.',
                'unauthorized' => true
            ];
        }
        
        // Login successful
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $userData['email'];
        $_SESSION['admin_name'] = $userData['name'];
        $_SESSION['admin_picture'] = $userData['picture'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        $adminData['lastLogin'] = date('c');
        writeJsonFile(ADMIN_FILE, $adminData);
        
        return [
            'success' => true, 
            'message' => 'Login successful',
            'email' => $userData['email'],
            'name' => $userData['name'],
            'picture' => $userData['picture']
        ];
    }
    
    // Logout
    public static function logout() {
        $_SESSION = [];
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    // Require authentication (redirect if not logged in)
    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
    }
}
