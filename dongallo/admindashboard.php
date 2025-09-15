<?php
// admin_dashboard.php - Don Gallo Apartment Rental System
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "dongallorental");
$stats = [];
$rooms = [];
$contracts = [];

if (!$conn->connect_error) {
    // Get basic statistics
    $stats['total_rooms'] = $conn->query("SELECT COUNT(*) FROM room")->fetch_row()[0];
    $stats['available_rooms'] = $conn->query("SELECT COUNT(*) FROM room WHERE status = 'available'")->fetch_row()[0];
    $stats['active_contracts'] = $conn->query("SELECT COUNT(*) FROM contract WHERE status = 'active'")->fetch_row()[0];
    
    // Get rooms
    $rooms = $conn->query("SELECT room_number, room, room_rate, status FROM room ORDER BY room_number")->fetch_all(MYSQLI_ASSOC);
    
    // Get active contracts
    $contracts = $conn->query("
        SELECT t.name, r.room_number, c.monthly_rent, c.start_date 
        FROM contract c 
        JOIN tenant t ON c.tenant_id = t.tenant_id 
        JOIN room r ON c.room_id = r.room_id 
        WHERE c.status = 'active'
        ORDER BY c.start_date DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Don Gallo Apartment Rental System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                Welcome, Administrator
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>

        <main class="dashboard-main">
            <div class="stats-overview">
                <h2>System Overview</h2>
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
                        <div class="stat-number"><?php echo $stats['active_contracts']; ?></div>
                        <div class="stat-label">Active Contracts</div>
                    </div>
                </div>
            </div>

            <div class="rooms-section">
                <h2>Room Management</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Room Number</th>
                                <th>Type</th>
                                <th>Rate</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td><?php echo $room['room_number']; ?></td>
                                <td><?php echo $room['room']; ?></td>
                                <td>₱<?php echo number_format($room['room_rate'], 2); ?></td>
                                <td class="status-<?php echo $room['status']; ?>">
                                    <?php echo ucfirst($room['status']); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="contracts-section">
                <h2>Active Contracts</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tenant</th>
                                <th>Room</th>
                                <th>Rent</th>
                                <th>Start Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contracts as $contract): ?>
                            <tr>
                                <td><?php echo $contract['name']; ?></td>
                                <td><?php echo $contract['room_number']; ?></td>
                                <td>₱<?php echo number_format($contract['monthly_rent'], 2); ?></td>
                                <td><?php echo $contract['start_date']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>