<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: tenant_dashboard.php");
    }
    exit();
}

$conn = new mysqli("localhost", "root", "", "dongallorental");
$stats = array('total_rooms' => 0, 'available_rooms' => 0, 'occupied_rooms' => 0);

if (!$conn->connect_error) {
    $result = $conn->query("SELECT status, COUNT(*) as count FROM room GROUP BY status");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($row['status'] == 'available') $stats['available_rooms'] = $row['count'];
            if ($row['status'] == 'occupied') $stats['occupied_rooms'] = $row['count'];
        }
        $stats['total_rooms'] = $stats['available_rooms'] + $stats['occupied_rooms'];
    }
    
    $rooms = $conn->query("SELECT room, room_number, room_rate FROM room WHERE status = 'available' LIMIT 4");
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Don Gallo Apartment Rental System</title>
    <link rel="stylesheet" href="index-styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Don Gallo Apartment Rental System</h1>
            <p class="subtitle">Quality Apartment Management</p>
        </header>

        <main>
            <div class="welcome-section">
                <h2>Welcome to Don Gallo Apartments</h2>
                <p>Professional apartment rental and management system.</p>
            </div>

            <?php if (isset($stats) && $stats['total_rooms'] > 0): ?>
            <div class="stats-section">
                <h3>Current Status</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_rooms']; ?></div>
                        <div class="stat-label">Total Rooms</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['available_rooms']; ?></div>
                        <div class="stat-label">Available</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['occupied_rooms']; ?></div>
                        <div class="stat-label">Occupied</div>
                    </div>
                </div>
            </div>

            <?php if (isset($rooms) && $rooms->num_rows > 0): ?>
            <div class="available-rooms">
                <h3>Available Rooms</h3>
                <div class="rooms-grid">
                    <?php while ($room = $rooms->fetch_assoc()): ?>
                    <div class="room-card">
                        <h4><?php echo $room['room']; ?></h4>
                        <p>Room #<?php echo $room['room_number']; ?></p>
                        <p class="room-rate">₱<?php echo number_format($room['room_rate'], 2); ?>/month</p>
                        <div class="room-status">Available</div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>

            <div class="services-section">
                <h3>Our Services</h3>
                <div class="services-grid">
                    <div class="service">
                        <h4>Room Management</h4>
                        <p>Professional room rental and maintenance</p>
                    </div>
                    <div class="service">
                        <h4>Contract System</h4>
                        <p>Secure rental agreements and payments</p>
                    </div>
                    <div class="service">
                        <h4>Tenant Support</h4>
                        <p>24/7 customer service and maintenance</p>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn">Register</a>
            </div>

            <div class="info-sections">
                <div class="info-block">
                    <h3>For Tenants</h3>
                    <ul>
                        <li>View contract details</li>
                        <li>Check payment history</li>
                        <li>Submit maintenance requests</li>
                        <li>Update contact information</li>
                    </ul>
                </div>

                <div class="info-block">
                    <h3>For New Applicants</h3>
                    <ul>
                        <li>Browse available rooms</li>
                        <li>Register tenant account</li>
                        <li>Apply for contracts</li>
                        <li>Contact management</li>
                    </ul>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Don Gallo Apartment Rental System</p>
        </footer>
    </div>
</body>
</html>