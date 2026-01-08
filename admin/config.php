<?php
// ===================================
// CONFIGURATION
// ===================================

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include storage abstraction layer
require_once __DIR__ . '/storage.php';

// Paths
define('DATA_DIR', __DIR__ . '/data/');
define('ADMIN_FILE', DATA_DIR . 'admin.json');
define('CONTENT_FILE', DATA_DIR . 'content.json');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
session_name('RESTAURANT_ADMIN');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to read JSON file (now uses storage abstraction)
function readJsonFile($filepath) {
    // Convert file path to storage key
    $key = StorageManager::filePathToKey($filepath);
    
    if ($key) {
        // Use storage manager for known config files
        return StorageManager::get($key);
    }
    
    // Fallback to direct file read for other files
    if (!file_exists($filepath)) {
        return null;
    }
    $content = file_get_contents($filepath);
    return json_decode($content, true);
}

// Helper function to write JSON file (now uses storage abstraction)
function writeJsonFile($filepath, $data) {
    // Convert file path to storage key
    $key = StorageManager::filePathToKey($filepath);
    
    if ($key) {
        // Use storage manager for known config files
        return StorageManager::set($key, $data);
    }
    
    // Fallback to direct file write for other files
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($filepath, $json) !== false;
}

// Helper function to sanitize input
function sanitizeInput($data, $key = null) {
    if (is_array($data)) {
        $sanitized = [];
        foreach ($data as $k => $v) {
            $sanitized[$k] = sanitizeInput($v, $k);
        }
        return $sanitized;
    }

    // Allow HTML for 'content' and 'html' fields (used in legal section and email templates) - just remove scripts
    if ($key === 'content' || $key === 'html') {
        $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $data);
        return trim($clean);
    }

    // Decode first to prevent double-encoding, then sanitize
    $decoded = html_entity_decode(trim($data), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $stripped = strip_tags($decoded);
    return htmlspecialchars($stripped, ENT_QUOTES, 'UTF-8');
}
