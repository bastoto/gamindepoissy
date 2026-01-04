<?php
/**
 * SMTP Configuration for Contact Form
 * 
 * Configure your SMTP settings here.
 * For Gmail, you'll need to use an App Password (not your regular password)
 * https://support.google.com/accounts/answer/185833
 */

return [
    // SMTP Server Settings
    'smtp_host' => 'smtp.gmail.com',  // Gmail SMTP server (change if using different provider)
    'smtp_port' => 587,                // Port for TLS (use 465 for SSL)
    'smtp_secure' => 'tls',            // 'tls' or 'ssl'
    
    // SMTP Authentication
    'smtp_username' => '',  // Your Gmail address (e.g., bastien.berardi@gmail.com)
    'smtp_password' => '',  // Your Gmail App Password (NOT your regular password!)
    
    // Email Settings
    'from_email' => '',     // From email (usually same as smtp_username)
    'from_name' => 'Le Gamin de Poissy',  // From name
    
    // Debug (set to 0 in production)
    'smtp_debug' => 0,  // 0 = off, 1 = client messages, 2 = client and server messages
];
