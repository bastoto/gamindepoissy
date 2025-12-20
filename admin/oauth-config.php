<?php
// ===================================
// GOOGLE OAUTH CONFIGURATION
// ===================================

// IMPORTANT: Replace this with your actual Google OAuth Client ID
// Get one from: https://console.cloud.google.com/apis/credentials
define('GOOGLE_CLIENT_ID', '117827063022-th73015csiaq9knh7tli6kkr2ct0h5q0.apps.googleusercontent.com');

// Google Cloud API Key for Translation (Removed)
// define('GOOGLE_API_KEY', '');

// Check if Client ID is configured (not placeholder)
function isGoogleOAuthConfigured() {
    return defined('GOOGLE_CLIENT_ID') 
        && GOOGLE_CLIENT_ID !== '' 
        && GOOGLE_CLIENT_ID !== 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com'
        && strpos(GOOGLE_CLIENT_ID, '.apps.googleusercontent.com') !== false;
}