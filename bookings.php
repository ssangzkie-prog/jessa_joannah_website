<?php
// Start session at the very top
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Debug: Check if user is logged in
error_log("=== BOOKING PAGE ACCESS ===");
error_log("User ID: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not set'));
error_log("User Name: " . (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Not set'));

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("=== BOOKING FORM SUBMITTED ===");
    error_log("POST Data: " . print_r($_POST, true));
    
    $service_id = $_POST['service_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $location = $_POST['location'];
    $notes = $_POST['notes'];
    
    // Validate required fields
    if (empty($service_id) || empty($booking_date) || empty($booking_time) || empty($location)) {
        $error = "Please fill in all required fields!";
        error_log("❌ Validation failed: Missing required fields");
    } else {
        // Check if user session is valid
        if (!isset($_SESSION['user_id'])) {
            $error = "Please login again to book a service.";
            error_log("❌ User session invalid");
        } else {
            if (createBooking($_SESSION['user_id'], $service_id, $booking_date, $booking_time, $location, $notes)) {
                $success = "Booking submitted successfully! We will contact you to confirm your appointment.";
                error_log("✅ Booking created successfully in database");
                
                // Clear form after successful submission
                $_POST = array();
            } else {
                $error = "Failed to submit booking. Please try again. If the problem persists, contact us directly.";
                error_log("❌ Booking creation failed in database");
            }
        }
    }
}

// Get services from database
$services = getServices();
$selected_service = isset($_GET['service']) ? $_GET['service'] : '';

// Debug: Check services
error_log("Services count: " . count($services));
error_log("=== BOOKING PAGE LOADED ===");
?>

<div class="container">
    <div class="booking-form-container">
        <h2 class="section-title">Book a Consultation</h2>
        
        <?php if (isset($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="booking-form" id="bookingForm">
            <div class="form-group">
                <label for="service_id">Service *</label>
                <select id="service_id" name="service_id" required>
                    <option value="">Select a service</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?php echo $service['id']; ?>" 
                                <?php echo (isset($_POST['service_id']) && $_POST['service_id'] == $service['id']) ? 'selected' : ''; ?>
                                <?php echo $selected_service == $service['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($service['name']); ?> - P<?php echo number_format($service['price'], 2); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="booking_date">Preferred Date *</label>
                <input type="date" id="booking_date" name="booking_date" 
                       value="<?php echo isset($_POST['booking_date']) ? htmlspecialchars($_POST['booking_date']) : ''; ?>" 
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="booking_time">Preferred Time *</label>
                <select id="booking_time" name="booking_time" required>
                    <option value="">Select a time</option>
                    <option value="09:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '09:00') ? 'selected' : ''; ?>>9:00 AM</option>
                    <option value="10:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '10:00') ? 'selected' : ''; ?>>10:00 AM</option>
                    <option value="11:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '11:00') ? 'selected' : ''; ?>>11:00 AM</option>
                    <option value="13:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '13:00') ? 'selected' : ''; ?>>1:00 PM</option>
                    <option value="14:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '14:00') ? 'selected' : ''; ?>>2:00 PM</option>
                    <option value="15:00" <?php echo (isset($_POST['booking_time']) && $_POST['booking_time'] == '15:00') ? 'selected' : ''; ?>>3:00 PM</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" id="location" name="location" 
                       value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>" 
                       placeholder="Enter your address" required>
            </div>
            
            <div class="form-group">
                <label for="notes">Special Requests</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Any special requests or notes..."><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn" id="submitBtn">Book Now</button>
        </form>
    </div>
</div>

<style>
.booking-form-container {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(139, 90, 124, 0.1);
}

.booking-form .form-group {
    margin-bottom: 20px;
}

.booking-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: var(--dark);
}

.booking-form input,
.booking-form select,
.booking-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--accent);
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.booking-form input:focus,
.booking-form select:focus,
.booking-form textarea:focus {
    border-color: var(--primary);
    outline: none;
}

.success-message {
    background: #4CAF50;
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.error-message {
    background: #ff6b6b;
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.btn:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function() {
        // Disable button to prevent double submission
        submitBtn.disabled = true;
        submitBtn.textContent = 'Booking...';
    });
    
    // Form validation
    form.addEventListener('input', function() {
        const service = document.getElementById('service_id').value;
        const date = document.getElementById('booking_date').value;
        const time = document.getElementById('booking_time').value;
        const location = document.getElementById('location').value;
        
        const isValid = service && date && time && location;
        submitBtn.disabled = !isValid;
    });
});
</script>

<?php include 'includes/footer.php'; ?>
