<?php
include 'db.php';
include 'email_config.php';
include 'security_config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Verify CSRF token
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf_token)) {
        logSecurityEvent('CSRF_VIOLATION', 'Booking form CSRF token mismatch', 'warning');
        die("Security error: Invalid request. Please try again.");
    }
    
    // Rate limiting
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!checkRateLimit($ip, 20, 3600)) {
        logSecurityEvent('RATE_LIMIT_EXCEEDED', "IP: $ip exceeded booking limit", 'warning');
        die("Too many booking attempts. Please try again later.");
    }

    // Sanitize and validate input
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $destination = sanitizeInput($_POST['country'] ?? '');
    $date = $_POST['date'] ?? '';
    $people = intval($_POST['people'] ?? 0);
    
    // Validation
    if (!$name || strlen($name) < 2) {
        die("Invalid name");
    }
    
    if (!validateEmail($email)) {
        die("Invalid email address");
    }
    
    if (!validatePhone($phone)) {
        die("Invalid phone number");
    }
    
    if (!validateDate($date)) {
        die("Invalid date");
    }
    
    if ($people < 1) {
        die("Invalid number of people");
    }
    
    // Handle both single and multiple place selections
    if(isset($_POST['place'])){
        if(is_array($_POST['place'])){
            $places = implode(", ", array_map('sanitizeInput', $_POST['place']));
        } else {
            $places = sanitizeInput($_POST['place']);
        }
    } else {
        $places = "";
    }
    
    $message = $places;

    // SAVE TO DATABASE
    $stmt = $conn->prepare("INSERT INTO bookings (name,email,phone,destination,date,people,message) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssis",$name,$email,$phone,$destination,$date,$people,$message);

    if($stmt->execute()){
        
        // SEND CONFIRMATION EMAIL
        $email_subject = "Booking Confirmation - Smartzone Tanzania Safari";
        $email_body = getBookingConfirmationEmail($name, $destination, $date, $people, $places);
        sendEmail($email, $email_subject, $email_body);
        
        // SEND ADMIN NOTIFICATION
        $admin_body = "<h3>New Booking Received</h3>
                       <p><strong>Name:</strong> $name</p>
                       <p><strong>Email:</strong> $email</p>
                       <p><strong>Phone:</strong> $phone</p>
                       <p><strong>Destination:</strong> $destination</p>
                       <p><strong>Date:</strong> $date</p>
                       <p><strong>People:</strong> $people</p>
                       <p><strong>Attractions:</strong> $places</p>";
        sendEmail(ADMIN_EMAIL, "New Booking: $name", $admin_body);

        // WHATSAPP MESSAGE
        $msg = urlencode("Hello smartzone,
Name: $name
Phone: $phone
Destination: $destination
Places: $places
People: $people
Date: $date");

?>
<!DOCTYPE html>
<html>
<head>
<title>Booking Success</title>
<style>
body{
    font-family: Arial;
    text-align:center;
    padding-top:100px;
    background:#f4f4f4;
}
.container {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
.btn{
    padding:15px 25px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    font-size:18px;
    cursor:pointer;
    margin: 10px 5px;
}
.btn:hover { background: darkgreen; }
</style>
</head>
<body>

<div class="container">
<h2>✅ Booking Successful!</h2>
<p>A confirmation email has been sent to <strong><?php echo htmlspecialchars($email); ?></strong></p>
<p>Click below to continue to WhatsApp</p>

<a href="https://api.whatsapp.com/send?phone=255777130529&text=<?php echo $msg; ?>" target="_blank">
    <button class="btn">📱 Continue to WhatsApp</button>
</a>

<a href="index.html">
    <button class="btn" style="background: #3498db;">🏠 Back to Home</button>
</a>
</div>

</body>
</html>

<?php
    } else {
        echo "ERROR: ".$stmt->error;
    }
}
?>