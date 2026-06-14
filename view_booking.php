<?php
include 'config.php';
requireAdminLogin();

$booking_id = intval($_GET['id'] ?? 0);
if (!$booking_id) {
    header("Location: dashboard.php");
    exit;
}

$booking = $conn->query("SELECT * FROM bookings WHERE id = $booking_id")->fetch_assoc();
if (!$booking) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Details - Makha Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 700px; margin: 0 auto; }
        .detail-row { display: flex; margin-bottom: 15px; }
        .detail-label { font-weight: bold; width: 150px; }
        .back-btn { margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn btn-secondary back-btn">← Back to Dashboard</a>
    
    <h2>📅 Booking Details</h2>
    <hr>
    
    <div class="detail-row">
        <div class="detail-label">ID:</div>
        <div><?php echo $booking['id']; ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Name:</div>
        <div><?php echo htmlspecialchars($booking['name']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Email:</div>
        <div><?php echo htmlspecialchars($booking['email']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Phone:</div>
        <div><?php echo htmlspecialchars($booking['phone']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Destination:</div>
        <div><?php echo htmlspecialchars($booking['destination']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Travel Date:</div>
        <div><?php echo $booking['date']; ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Number of People:</div>
        <div><?php echo $booking['people']; ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Attractions:</div>
        <div><?php echo htmlspecialchars($booking['message']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Booked On:</div>
        <div><?php echo $booking['created_at']; ?></div>
    </div>
    
    <hr>
    
    <div>
        <a href="https://wa.me/255777130529?text=Hello%20Admin" class="btn btn-success" target="_blank">💬 Send WhatsApp</a>
        <a href="mailto:<?php echo htmlspecialchars($booking['email']); ?>" class="btn btn-info">✉️ Send Email</a>
        <form method="POST" action="dashboard.php" style="display:inline;">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
            <button type="submit" name="delete_booking" class="btn btn-danger" onclick="return confirm('Delete this booking?')">🗑 Delete</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
