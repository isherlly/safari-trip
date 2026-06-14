<?php
// Payment Processing Handler

include 'payment_config.php';
include 'db.php';
include 'email_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = htmlspecialchars($_POST['full_name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $package = htmlspecialchars($_POST['package'] ?? '');
    $price = intval($_POST['price'] ?? 0);
    
    if (!$full_name || !$email || !$phone || !$package || !$price) {
        header("Location: payment.html");
        exit;
    }
    
    // In production, use Stripe's PHP library:
    // require 'vendor/autoload.php';
    // $stripe = new \Stripe\StripeClient(STRIPE_SECRET_KEY);
    // $paymentIntent = $stripe->paymentIntents->create([...]);
    
    // For demo, just show success
    $package_info = getPackage($package);
    $amount = formatPrice($price);
    
    // Save payment record to database (optional)
    $payment_date = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO payments (name, email, phone, package, amount, status, payment_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $status = 'pending';
        $stmt->bind_param("sssssss", $full_name, $email, $phone, $package, $amount, $status, $payment_date);
        $stmt->execute();
        $stmt->close();
    }
    
    // Send payment receipt email
    $receipt_email = "<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
            .header { background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 5px; }
            .content { padding: 20px; }
            .receipt { background: #f9f9f9; padding: 15px; border-left: 4px solid #2ecc71; margin: 20px 0; }
            .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>💳 Payment Received</h2>
            </div>
            <div class='content'>
                <p>Hello $full_name,</p>
                <p>Thank you for your payment! Your safari package has been reserved.</p>
                
                <div class='receipt'>
                    <p><strong>Package:</strong> " . $package_info['name'] . "</p>
                    <p><strong>Duration:</strong> " . $package_info['duration'] . "</p>
                    <p><strong>Amount Paid:</strong> $amount</p>
                    <p><strong>Payment Date:</strong> " . date('M d, Y') . "</p>
                </div>
                
                <p>Your booking is now confirmed. Our team will contact you shortly with more details.</p>
                
                <p><strong>Contact Information:</strong><br>
                Phone: +255 777 130 529<br>
                Email: info@smartzonetanzania.com
                </p>
            </div>
            <div class='footer'>
                <p>This is an automated email. Please do not reply. Contact us directly.</p>
            </div>
        </div>
    </body>
    </html>";
    
    sendEmail($email, "Payment Confirmation - Smartzone Safari", $receipt_email);
    
    // Send admin notification
    $admin_body = "<h3>New Payment Received</h3>
                   <p><strong>Name:</strong> $full_name</p>
                   <p><strong>Email:</strong> $email</p>
                   <p><strong>Phone:</strong> $phone</p>
                   <p><strong>Package:</strong> $package</p>
                   <p><strong>Amount:</strong> $amount</p>
                   <p><strong>Date:</strong> " . date('M d, Y H:i:s') . "</p>";
    
    sendEmail(ADMIN_EMAIL, "New Payment: $full_name", $admin_body);
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful - Makha Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 40px 20px; }
        .success-container { background: white; padding: 50px; border-radius: 10px; max-width: 600px; margin: 0 auto; text-align: center; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .success-icon { font-size: 60px; margin-bottom: 20px; }
        .btn-home { background: #667eea; color: white; padding: 12px 30px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 20px; }
        .btn-home:hover { background: #764ba2; color: white; }
    </style>
</head>
<body>

<div class="success-container">
    <div class="success-icon">✅</div>
    <h2>Payment Successful!</h2>
    <p style="font-size: 18px; color: #666; margin: 20px 0;">
        Thank you, <strong><?php echo htmlspecialchars($full_name); ?></strong>!
    </p>
    
    <div style="background: #f9f9f9; padding: 20px; border-radius: 5px; margin: 20px 0;">
        <p><strong>Package:</strong> <?php echo htmlspecialchars($package_info['name']); ?></p>
        <p><strong>Amount Paid:</strong> <?php echo $amount; ?></p>
        <p style="color: #999; font-size: 14px;">A confirmation email has been sent to <?php echo htmlspecialchars($email); ?></p>
    </div>
    
    <p style="color: #666;">Your safari booking is now confirmed. Our team will contact you within 24 hours to arrange the final details.</p>
    
    <a href="index.html" class="btn-home">🏠 Back to Home</a>
</div>

</body>
</html>

<?php
} else {
    header("Location: payment.html");
}
?>
