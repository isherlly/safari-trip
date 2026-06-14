<?php
include 'config.php';
requireAdminLogin();

$contact_id = intval($_GET['id'] ?? 0);
if (!$contact_id) {
    header("Location: dashboard.php");
    exit;
}

$contact = $conn->query("SELECT * FROM contacts WHERE id = $contact_id")->fetch_assoc();
if (!$contact) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Message - Makha Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 700px; margin: 0 auto; }
        .detail-row { display: flex; margin-bottom: 15px; }
        .detail-label { font-weight: bold; width: 150px; }
        .back-btn { margin-bottom: 20px; }
        .message-box { background: #f9f9f9; padding: 20px; border-left: 4px solid #2ecc71; margin: 20px 0; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn btn-secondary back-btn">← Back to Dashboard</a>
    
    <h2>💬 Contact Message</h2>
    <hr>
    
    <div class="detail-row">
        <div class="detail-label">ID:</div>
        <div><?php echo $contact['id']; ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Name:</div>
        <div><?php echo htmlspecialchars($contact['name']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Email:</div>
        <div><?php echo htmlspecialchars($contact['email']); ?></div>
    </div>
    
    <div class="detail-row">
        <div class="detail-label">Received:</div>
        <div><?php echo $contact['created_at']; ?></div>
    </div>
    
    <div class="message-box">
        <strong>Message:</strong><br><br>
        <?php echo htmlspecialchars($contact['message']); ?>
    </div>
    
    <hr>
    
    <div>
        <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="btn btn-info">✉️ Reply via Email</a>
        <a href="https://wa.me/255777130529?text=Hello%20Admin" class="btn btn-success" target="_blank">💬 Send WhatsApp</a>
        <form method="POST" action="dashboard.php" style="display:inline;">
            <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
            <button type="submit" name="delete_contact" class="btn btn-danger" onclick="return confirm('Delete this message?')">🗑 Delete</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
