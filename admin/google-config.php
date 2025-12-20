<?php
// ===================================
// GOOGLE OAUTH CONFIGURATION
// ===================================

// IMPORTANT: Replace this with your actual Google OAuth Client ID
// Get one from: https://console.cloud.google.com/apis/credentials
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com');

// Check if Client ID is configured (not placeholder)
function isGoogleOAuthConfigured() {
    return defined('GOOGLE_CLIENT_ID') 
        && GOOGLE_CLIENT_ID !== '' 
        && GOOGLE_CLIENT_ID !== 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com'
        && strpos(GOOGLE_CLIENT_ID, '.apps.googleusercontent.com') !== false;
}

// The Client ID should look like: 123456789-abcdefghijk.apps.googleusercontent.com
?>
