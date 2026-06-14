<?php
include 'config.php';
requireAdminLogin();

// Get dashboard statistics
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$contacts_count = $conn->query("SELECT COUNT(*) as count FROM contacts")->fetch_assoc()['count'];
$recent_bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");
$recent_contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");

// Delete booking if requested
if (isset($_POST['delete_booking']) && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $conn->query("DELETE FROM bookings WHERE id = $booking_id");
    header("Location: dashboard.php");
    exit;
}

// Delete contact if requested
if (isset($_POST['delete_contact']) && isset($_POST['contact_id'])) {
    $contact_id = intval($_POST['contact_id']);
    $conn->query("DELETE FROM contacts WHERE id = $contact_id");
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Makha Safari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
            margin: 0;
        }
        .sidebar {
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            padding: 20px 0;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }
        .sidebar a {
            color: #ecf0f1;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #34495e;
            color: #fff;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stat-card {
            text-align: center;
            padding: 20px;
            border-left: 5px solid;
        }
        .stat-card.bookings {
            border-left-color: #3498db;
        }
        .stat-card.contacts {
            border-left-color: #2ecc71;
        }
        .stat-card h3 {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        .stat-card p {
            color: #7f8c8d;
            margin: 0;
        }
        .navbar-custom {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-custom {
            background: white;
            border-radius: 10px;
        }
        .btn-sm {
            margin: 2px;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #c0392b;
            color: white;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar" style="width: 250px;">
        <h4>🦁 Makha Safari</h4>
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="#bookings">📅 Bookings</a>
        <a href="#contacts">💬 Contacts</a>
        <a href="logout.php" style="margin-top: 30px; background: #e74c3c;">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" style="flex: 1;">
        <div class="navbar-custom">
            <h2>📊 Admin Dashboard</h2>
            <div>
                <span>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card stat-card bookings">
                    <h3><?php echo $bookings_count; ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card contacts">
                    <h3><?php echo $contacts_count; ?></h3>
                    <p>Total Contact Messages</p>
                </div>
            </div>
        </div>

        <!-- RECENT BOOKINGS -->
        <div class="card mt-4" id="bookings">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📅 Recent Bookings</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Destination</th>
                            <th>Date</th>
                            <th>People</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['destination']); ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['people']; ?></td>
                                <td>
                                    <a href="view_booking.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">👁 View</a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_booking" class="btn btn-sm btn-danger" onclick="return confirm('Delete this booking?')">🗑 Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RECENT CONTACTS -->
        <div class="card mt-4" id="contacts">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">💬 Recent Contact Messages</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_contacts->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars(substr($row['message'], 0, 50)) . '...'; ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <a href="view_contact.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">👁 View</a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="contact_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_contact" class="btn btn-sm btn-danger" onclick="return confirm('Delete this message?')">🗑 Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
