<?php
// Contact form handler - Save to database and send emails

include 'email_config.php';
include 'security_config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Verify CSRF token
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf_token)) {
        logSecurityEvent('CSRF_VIOLATION', 'Contact form CSRF token mismatch', 'warning');
        die("Security error: Invalid request. Please try again.");
    }
    
    // Rate limiting
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!checkRateLimit($ip, 20, 3600)) {
        logSecurityEvent('RATE_LIMIT_EXCEEDED', "IP: $ip exceeded contact limit", 'warning');
        die("Too many contact attempts. Please try again later.");
    }
    
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    if (!$name || strlen($name) < 2) {
        die("Invalid name");
    }
    
    if (!validateEmail($email)) {
        die("Invalid email address");
    }
    
    if (!$message || strlen($message) < 10) {
        die("Message must be at least 10 characters");
    }
    
    // Check for SQL injection attempts
    if (detectSQLInjection($message)) {
        logSecurityEvent('SQL_INJECTION_ATTEMPT', "IP: $ip, Name: $name", 'critical');
        die("Invalid message content");
    }

    // Save to database
    include 'db.php';
    
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    
    if($stmt){
        $stmt->bind_param("sss", $name, $email, $message);
        $saved = $stmt->execute();
        $stmt->close();
        
        if($saved) {
            // SEND CONFIRMATION EMAIL TO CUSTOMER
            $email_subject = "We Received Your Message - Smartzone Tanzania Safari";
            $email_body = getContactConfirmationEmail($name);
            sendEmail($email, $email_subject, $email_body);
            
            // SEND NOTIFICATION TO ADMIN
            $admin_body = "<h3>New Contact Form Submission</h3>
                           <p><strong>Name:</strong> $name</p>
                           <p><strong>Email:</strong> $email</p>
                           <p><strong>Message:</strong></p>
                           <p>$message</p>";
            sendEmail(ADMIN_EMAIL, "New Contact: $name", $admin_body);
            
            logSecurityEvent('CONTACT_FORM_SUBMITTED', "Name: $name, Email: $email", 'info');
        }
    } else {
        $saved = false;
    }

    // Optional: Send email (uncomment if configured)
    // $to = "info@smartzonetanzania.com";
    // $subject = "New Contact Form Submission from $name";
    // $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    // $headers = "From: $email";
    // mail($to, $subject, $body, $headers);
?>
<!DOCTYPE html>
<html>
<head>
<title>Message Sent</title>
<style>
body{
    font-family: Arial;
    text-align: center;
    padding-top: 100px;
    background: #f4f4f4;
}
.container{
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
.btn{
    padding: 10px 20px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    margin-top: 20px;
}
.btn:hover{
    background: #0056b3;
}
</style>
</head>
<body>

<div class="container">
<h2>✅ Message Sent Successfully!</h2>
<p>Thank you <?php echo $name; ?> for reaching out to us.</p>
<p>We have received your message and will get back to you soon at <strong><?php echo $email; ?></strong></p>
<p>For urgent inquiries, you can also contact us directly:</p>
<p><strong>Phone:</strong> +255 777 130 529</p>
<p><strong>Email:</strong> info@smartzonetanzania.com</p>

<a href="index.html" class="btn">← Back to Home</a>
</div>

</body>
</html>
<?php
} else {
    header("Location: contact.html");
}
?>
