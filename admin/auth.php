<?php
// ===================================
// AUTHENTICATION
// ===================================

require_once 'config.php';

class Auth {
    
    // Check if admin setup is complete
    public static function isSetupComplete() {
        $adminData = readJsonFile(ADMIN_FILE);
        return $adminData && isset($adminData['setupComplete']) && $adminData['setupComplete'] === true;
    }
    
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
    
    // Setup admin account (first time)
    public static function setup($password) {
        if (self::isSetupComplete()) {
            return ['success' => false, 'message' => 'Admin already set up'];
        }
        
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }
        
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        $adminData = [
            'setupComplete' => true,
            'passwordHash' => $passwordHash,
            'lastLogin' => null
        ];
        
        if (writeJsonFile(ADMIN_FILE, $adminData)) {
            return ['success' => true, 'message' => 'Admin account created successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to create admin account'];
    }
    
    // Login
    public static function login($password) {
        if (!self::isSetupComplete()) {
            return ['success' => false, 'message' => 'Admin not set up'];
        }
        
        $adminData = readJsonFile(ADMIN_FILE);
        
        if (!$adminData || !isset($adminData['passwordHash'])) {
            return ['success' => false, 'message' => 'Invalid admin data'];
        }
        
        if (password_verify($password, $adminData['passwordHash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['login_time'] = time();
            
            // Update last login
            $adminData['lastLogin'] = date('c');
            writeJsonFile(ADMIN_FILE, $adminData);
            
            return ['success' => true, 'message' => 'Login successful'];
        }
        
        return ['success' => false, 'message' => 'Invalid password'];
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
?>
