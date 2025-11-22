<?php
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getUser($_SESSION['user_id']);
$bookings = getUserBookings($_SESSION['user_id']);

$user = getUser($_SESSION['user_id']);
$bookings = $pdo->prepare("SELECT b.*, s.name as service_name FROM bookings b JOIN services s ON b.service_id = s.id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$bookings->execute([$_SESSION['user_id']]);
$bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="profile-container">
        <h2 class="section-title">My Profile</h2>
        
        <div class="profile-info">
            <div class="info-card">
                <h3>Personal Information</h3>
                <div class="info-item">
                    <label>Full Name:</label>
                    <span><?php echo htmlspecialchars($user['name']); ?></span>
                </div>
                <div class="info-item">
                    <label>Email:</label>
                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <div class="info-item">
                    <label>Phone:</label>
                    <span><?php echo htmlspecialchars($user['phone']); ?></span>
                </div>
                <div class="info-item">
                    <label>Member Since:</label>
                    <span><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                </div>
            </div>
            
            <div class="bookings-card">
                <h3>My Bookings</h3>
                <?php if (empty($bookings)): ?>
                    <p>No bookings yet. <a href="booking.php">Book a service now!</a></p>
                <?php else: ?>
                    <div class="bookings-list">
                        <?php foreach ($bookings as $booking): ?>
                            <div class="booking-item">
                                <h4><?php echo htmlspecialchars($booking['service_name']); ?></h4>
                                <p>Date: <?php echo date('F j, Y', strtotime($booking['booking_date'])); ?></p>
                                <p>Time: <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></p>
                                <p>Status: <span class="status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="profile-actions">
            <a href="logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
}

.profile-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.info-card, .bookings-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(139, 90, 124, 0.1);
}

.info-card h3, .bookings-card h3 {
    margin-bottom: 20px;
    color: var(--dark);
    font-family: 'Dancing Script', cursive;
}

.info-item {
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid var(--accent);
    padding-bottom: 10px;
}

.booking-item {
    background: var(--light);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.status-pending { color: #ffa726; }
.status-confirmed { color: #4CAF50; }
.status-completed { color: #2196F3; }

.profile-actions {
    text-align: center;
}

.logout-btn {
    background: #ff6b6b;
}

.logout-btn:hover {
    background: #ff5252;
}
</style>

<?php include 'includes/footer.php'; ?>