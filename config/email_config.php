<?php
/**
 * Email Configuration File for SKYLAB BISTRO
 * Centralized email settings for the payment system
 */

// Email Configuration Constants
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'skylabbistr0@gmail.com');
define('SMTP_PASSWORD', 'leloghvepgxqbzxh');
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_FROM_EMAIL', 'skylabbistr0@gmail.com');
define('SMTP_FROM_NAME', 'SKYLAB BISTRO');

// Email Templates Configuration
define('EMAIL_TEMPLATES', [
    'payment_confirmation' => [
        'subject' => 'Payment Confirmation - SKYLAB BISTRO',
        'reply_to' => 'skylabbistr0@gmail.com',
        'reply_to_name' => 'SKYLAB BISTRO Support'
    ],
    'invoice' => [
        'subject' => 'Invoice - SKYLAB BISTRO',
        'reply_to' => 'skylabbistr0@gmail.com',
        'reply_to_name' => 'SKYLAB BISTRO Billing'
    ],
    'payment_reminder' => [
        'subject' => 'Payment Reminder - SKYLAB BISTRO',
        'reply_to' => 'skylabbistr0@gmail.com',
        'reply_to_name' => 'SKYLAB BISTRO Billing'
    ],
    'order_confirmation' => [
        'subject' => 'Order Confirmation - SKYLAB BISTRO',
        'reply_to' => 'skylabbistr0@gmail.com',
        'reply_to_name' => 'SKYLAB BISTRO Orders'
    ]
]);

// SMTP Configuration Array
$smtp_config = [
    'host' => SMTP_HOST,
    'port' => SMTP_PORT,
    'username' => SMTP_USERNAME,
    'password' => SMTP_PASSWORD,
    'encryption' => SMTP_ENCRYPTION,
    'from_email' => SMTP_FROM_EMAIL,
    'from_name' => SMTP_FROM_NAME,
    'debug' => false, // Set to true for debugging
    'timeout' => 30,
    'verify_peer' => true,
    'verify_peer_name' => true
];

// Email Validation Function
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Email Sanitization Function
function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

// Get SMTP Configuration
function getSMTPConfig() {
    global $smtp_config;
    return $smtp_config;
}

// Get Email Template Configuration
function getEmailTemplate($template_name) {
    if (isset(EMAIL_TEMPLATES[$template_name])) {
        return EMAIL_TEMPLATES[$template_name];
    }
    return false;
}

// Check if email configuration is complete
function isEmailConfigComplete() {
    return !empty(SMTP_HOST) && 
           !empty(SMTP_USERNAME) && 
           !empty(SMTP_PASSWORD) && 
           !empty(SMTP_FROM_EMAIL);
}

// Log email configuration status
if (!isEmailConfigComplete()) {
    error_log("Email configuration incomplete in " . __FILE__);
}
?>
