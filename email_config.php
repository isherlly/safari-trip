<?php
// Email Configuration

// ===== CHOOSE YOUR EMAIL METHOD =====
// Option 1: Gmail SMTP (Recommended for testing)
// Option 2: SendGrid API (Best for production)
// Option 3: Mailgun API
// Option 4: Local Mail Function

// ===== GMAIL SMTP SETUP =====
// To use Gmail:
// 1. Enable 2-Factor Authentication on your Google account
// 2. Generate App Password: https://myaccount.google.com/apppasswords
// 3. Use the 16-character app password below

define('MAIL_METHOD', 'smtp'); // Options: 'smtp', 'sendgrid', 'mailgun', 'php_mail'

// SMTP Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com'); // Change this
define('SMTP_PASSWORD', 'your-app-password'); // Change this (16 char app password)
define('SMTP_FROM_EMAIL', 'noreply@smartzonetanzania.com');
define('SMTP_FROM_NAME', 'Smartzone Tanzania Safari');

// SendGrid Configuration
define('SENDGRID_API_KEY', 'your-sendgrid-api-key'); // Change this

// Mailgun Configuration
define('MAILGUN_DOMAIN', 'sandboxXXX.mailgun.org'); // Change this
define('MAILGUN_API_KEY', 'your-mailgun-api-key'); // Change this

// Admin email to receive notifications
define('ADMIN_EMAIL', 'admin@smartzonetanzania.com');

/**
 * Send email using configured method
 */
function sendEmail($to, $subject, $body, $isHTML = true) {
    if (MAIL_METHOD === 'smtp') {
        return sendEmailViaSMTP($to, $subject, $body, $isHTML);
    } elseif (MAIL_METHOD === 'sendgrid') {
        return sendEmailViaSendGrid($to, $subject, $body, $isHTML);
    } elseif (MAIL_METHOD === 'mailgun') {
        return sendEmailViaMailgun($to, $subject, $body, $isHTML);
    } else {
        return sendEmailViaPHPMail($to, $subject, $body);
    }
}

/**
 * Send email via SMTP (Gmail recommended)
 */
function sendEmailViaSMTP($to, $subject, $body, $isHTML = true) {
    $headers = "MIME-Version: 1.0\r\n";
    
    if ($isHTML) {
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    } else {
        $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
    }
    
    $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . SMTP_FROM_EMAIL . "\r\n";
    
    return mail($to, $subject, $body, $headers);
}

/**
 * Send email via SendGrid API
 */
function sendEmailViaSendGrid($to, $subject, $body, $isHTML = true) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    
    $email_data = json_encode([
        'personalizations' => [[
            'to' => [['email' => $to]]
        ]],
        'from' => ['email' => SMTP_FROM_EMAIL, 'name' => SMTP_FROM_NAME],
        'subject' => $subject,
        'content' => [[
            'type' => $isHTML ? 'text/html' : 'text/plain',
            'value' => $body
        ]]
    ]);
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, $email_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . SENDGRID_API_KEY
    ]);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return !empty($result);
}

/**
 * Send email via Mailgun API
 */
function sendEmailViaMailgun($to, $subject, $body, $isHTML = true) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/' . MAILGUN_DOMAIN . '/messages');
    curl_setopt($ch, CURLOPT_USERPWD, 'api:' . MAILGUN_API_KEY);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    
    $postData = [
        'from' => SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>',
        'to' => $to,
        'subject' => $subject,
        $isHTML ? 'html' : 'text' => $body
    ];
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return !empty($result);
}

/**
 * Send email via PHP mail function
 */
function sendEmailViaPHPMail($to, $subject, $body) {
    $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $body, $headers);
}

/**
 * Email template for booking confirmation
 */
function getBookingConfirmationEmail($name, $destination, $date, $people, $attractions) {
    $html = "<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
            .header { background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 5px; }
            .content { padding: 20px; }
            .detail { margin: 15px 0; }
            .label { font-weight: bold; color: #667eea; }
            .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>✅ Booking Confirmed!</h2>
            </div>
            <div class='content'>
                <p>Hello $name,</p>
                <p>Thank you for booking with <strong>Smartzone Tanzania Safari</strong>! We're excited to take you on an amazing adventure.</p>
                
                <div class='detail'>
                    <span class='label'>Destination:</span> $destination
                </div>
                <div class='detail'>
                    <span class='label'>Travel Date:</span> $date
                </div>
                <div class='detail'>
                    <span class='label'>Number of People:</span> $people
                </div>
                <div class='detail'>
                    <span class='label'>Attractions:</span> $attractions
                </div>
                
                <p style='margin-top: 30px;'>Your booking details have been sent to our WhatsApp. Our team will contact you shortly to confirm and provide more information.</p>
                
                <p><strong>Contact Us:</strong><br>
                Phone: +255 777 130 529<br>
                Email: info@smartzonetanzania.com
                </p>
                
                <p>Best regards,<br><strong>Smartzone Tanzania Safari Team</strong></p>
            </div>
            <div class='footer'>
                <p>This is an automated email. Please do not reply. Contact us directly at info@smartzonetanzania.com</p>
            </div>
        </div>
    </body>
    </html>";
    
    return $html;
}

/**
 * Email template for contact form
 */
function getContactConfirmationEmail($name) {
    $html = "<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
            .header { background: #2ecc71; color: white; padding: 20px; text-align: center; border-radius: 5px; }
            .content { padding: 20px; }
            .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>✅ Message Received!</h2>
            </div>
            <div class='content'>
                <p>Hello $name,</p>
                <p>Thank you for reaching out to <strong>Smartzone Tanzania Safari</strong>. We have received your message and will get back to you within 24 hours.</p>
                
                <p>For urgent inquiries, please call us directly:<br>
                <strong>+255 777 130 529</strong>
                </p>
                
                <p>Best regards,<br><strong>Smartzone Tanzania Safari Team</strong></p>
            </div>
            <div class='footer'>
                <p>This is an automated email. Please do not reply. Contact us directly at info@smartzonetanzania.com</p>
            </div>
        </div>
    </body>
    </html>";
    
    return $html;
}
?>
