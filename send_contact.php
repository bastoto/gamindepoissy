<?php
/**
 * Contact Form Email Handler with Dual Email System
 * Sends confirmation to sender and notification to admin using HTML templates
 */

// Set headers for JSON response
header('Content-Type: application/json');

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Load PHPMailer at the top
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Response array
$response = [
    'success' => false,
    'message' => ''
];

try {
    // Check if request is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Load content configuration
    $configFile = __DIR__ . '/admin/data/content.json';
    if (!file_exists($configFile)) {
        throw new Exception('Configuration file not found');
    }

    $config = json_decode(file_get_contents($configFile), true);
    if (!$config || !isset($config['contact']['email'])) {
        throw new Exception('Email configuration not found');
    }

    $toEmail = $config['contact']['email'];
    $smtpConfig = isset($config['contact']['smtp']) ? $config['contact']['smtp'] : null;
    $emailTemplates = isset($config['emailTemplates']) ? $config['emailTemplates'] : null;

    // Get and sanitize form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address';
    }

    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }

    if (empty($message)) {
        $errors[] = 'Message is required';
    }

    // Check for errors
    if (!empty($errors)) {
        throw new Exception(implode(', ', $errors));
    }

    // Sanitize inputs
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $message = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    // Function to replace template variables
    function replaceTemplateVariables($template, $data) {
        $variables = [
            '{{sendername}}' => $data['name'],
            '{{senderemail}}' => $data['email'],
            '{{senderphone}}' => $data['phone'] ?: 'Non renseigné',
            '{{sendertopic}}' => $data['subject'],
            '{{sendermessage}}' => $data['message']
        ];
        
        return str_replace(array_keys($variables), array_values($variables), $template);
    }

    // Prepare template data
    $templateData = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message
    ];

    $emailsSent = 0;

    // Try SMTP if enabled and configured
    if ($smtpConfig && 
        isset($smtpConfig['enabled']) && 
        $smtpConfig['enabled'] && 
        !empty($smtpConfig['username']) && 
        !empty($smtpConfig['password'])) {
        
        try {
            // Send confirmation email to sender
            if ($emailTemplates && isset($emailTemplates['confirmation'])) {
                $mail = new PHPMailer(true);
                
                // Server settings
                $mail->isSMTP();
                $mail->Host       = $smtpConfig['host'];
                $mail->SMTPAuth   = true;
                $mail->Username   = $smtpConfig['username'];
                $mail->Password   = $smtpConfig['password'];
                $mail->SMTPSecure = $smtpConfig['secure'];
                $mail->Port       = intval($smtpConfig['port']);
                $mail->CharSet    = 'UTF-8';
                $mail->SMTPDebug  = 0;

                // Recipients
                $fromEmail = !empty($smtpConfig['username']) ? $smtpConfig['username'] : $toEmail;
                $fromName = !empty($smtpConfig['from_name']) ? $smtpConfig['from_name'] : 'Contact Form';
                
                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($email, $name);

                // Content
                $mail->isHTML(true);
                $mail->Subject = $emailTemplates['confirmation']['subject'];
                $mail->Body = replaceTemplateVariables($emailTemplates['confirmation']['html'], $templateData);

                // Send
                $mail->send();
                $emailsSent++;
            }

            // Send notification email to admin
            if ($emailTemplates && isset($emailTemplates['notification'])) {
                $mail = new PHPMailer(true);
                
                // Server settings
                $mail->isSMTP();
                $mail->Host       = $smtpConfig['host'];
                $mail->SMTPAuth   = true;
                $mail->Username   = $smtpConfig['username'];
                $mail->Password   = $smtpConfig['password'];
                $mail->SMTPSecure = $smtpConfig['secure'];
                $mail->Port       = intval($smtpConfig['port']);
                $mail->CharSet    = 'UTF-8';
                $mail->SMTPDebug  = 0;

                // Recipients
                $fromEmail = !empty($smtpConfig['username']) ? $smtpConfig['username'] : $toEmail;
                $fromName = !empty($smtpConfig['from_name']) ? $smtpConfig['from_name'] : 'Contact Form';
                
                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($toEmail);
                $mail->addReplyTo($email, $name);

                // Content
                $mail->isHTML(true);
                $mail->Subject = $emailTemplates['notification']['subject'];
                $mail->Body = replaceTemplateVariables($emailTemplates['notification']['html'], $templateData);

                // Send
                $mail->send();
                $emailsSent++;
            }
            
        } catch (Exception $e) {
            // SMTP failed
            error_log('SMTP Error: ' . $e->getMessage());
            throw new Exception('SMTP Error: ' . $e->getMessage());
        }
    } else {
        // Fallback to PHP mail() if SMTP not configured
        $headers = [];
        $headers[] = "From: " . $toEmail;
        $headers[] = "Reply-To: " . $email;
        $headers[] = "X-Mailer: PHP/" . phpversion();
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-Type: text/html; charset=UTF-8";

        // Send to admin
        if ($emailTemplates && isset($emailTemplates['notification'])) {
            $emailBody = replaceTemplateVariables($emailTemplates['notification']['html'], $templateData);
            if (@mail($toEmail, $emailTemplates['notification']['subject'], $emailBody, implode("\r\n", $headers))) {
                $emailsSent++;
            }
        }

        // Send confirmation to sender
        if ($emailTemplates && isset($emailTemplates['confirmation'])) {
            $emailBody = replaceTemplateVariables($emailTemplates['confirmation']['html'], $templateData);
            if (@mail($email, $emailTemplates['confirmation']['subject'], $emailBody, implode("\r\n", $headers))) {
                $emailsSent++;
            }
        }
    }

    // Success response
    if ($emailsSent > 0) {
        $response['success'] = true;
        $response['message'] = 'Message sent successfully!';
    } else {
        throw new Exception('Failed to send emails. Please configure SMTP settings in the admin panel.');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    
    // Log error for debugging
    error_log('Contact form error: ' . $e->getMessage());
}

// Output JSON response
echo json_encode($response);
exit;
