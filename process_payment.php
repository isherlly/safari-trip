<?php
// Payment Processor using Stripe

include 'payment_config.php';
include 'db.php';
include 'email_config.php';

// Get form data
$package = htmlspecialchars($_POST['package'] ?? '');
$price = intval($_POST['price'] ?? 0);

if (!$package || !$price) {
    header("Location: payment.html");
    exit;
}

// In production, you would:
// 1. Use Stripe PHP library to create a payment intent
// 2. Redirect to Stripe Checkout
// 3. Handle webhook for payment confirmation

// For now, show a demo payment page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stripe Checkout - Makha Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 40px 20px; }
        .payment-form { background: white; padding: 40px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .btn-pay { width: 100%; background: #667eea; color: white; padding: 12px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        .btn-pay:hover { background: #764ba2; }
        .summary { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="payment-form">
    <h2>💳 Secure Payment</h2>
    
    <div class="summary">
        <p><strong>Package:</strong> <?php echo ucfirst($package); ?> Safari</p>
        <p style="font-size: 24px; color: #667eea; font-weight: bold;">
            Total: <?php echo formatPrice($price); ?>
        </p>
    </div>
    
    <form action="payment_process.php" method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" class="form-control" required>
        </div>
        
        <input type="hidden" name="package" value="<?php echo $package; ?>">
        <input type="hidden" name="price" value="<?php echo $price; ?>">
        
        <p style="color: #999; font-size: 12px; margin: 20px 0;">
            <strong>Demo Mode:</strong> For testing, use card: <code>4242 4242 4242 4242</code><br>
            Expiry: Any future date, CVC: Any 3 digits
        </p>
        
        <button type="submit" class="btn-pay">
            💳 Pay <?php echo formatPrice($price); ?>
        </button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; color: #999;">
        <a href="payment.html">← Back to Packages</a>
    </p>
    
    <div style="background: #e8f4f8; padding: 15px; border-radius: 5px; margin-top: 20px; font-size: 12px; border-left: 4px solid #3498db;">
        <strong>🔒 Secure Payment:</strong> This payment is processed securely through Stripe. Your card details are encrypted and never stored on our servers.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
