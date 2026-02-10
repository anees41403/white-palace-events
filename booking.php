<?php
$pageTitle = 'Book Your Event - White Palace Events';
require_once 'includes/header.php';

// Fetch halls for dropdown
$stmt = $pdo->query("SELECT * FROM halls WHERE is_active = 1 ORDER BY sort_order");
$halls = $stmt->fetchAll();

// Fetch event types
$stmt = $pdo->query("SELECT * FROM event_types WHERE is_active = 1");
$eventTypes = $stmt->fetchAll();

// Fetch menu packages
$stmt = $pdo->query("SELECT * FROM menu_packages WHERE is_active = 1");
$packages = $stmt->fetchAll();

// Get pre-selected values from URL
$preSelectedHall = $_GET['hall'] ?? '';
$preSelectedPackage = $_GET['package'] ?? '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request. Please try again.');
        redirect('booking.php');
    }
    
    // Sanitize inputs
    $hallId = sanitizeInput($_POST['hall_id'] ?? '');
    $eventTypeId = sanitizeInput($_POST['event_type'] ?? '');
    $eventDate = sanitizeInput($_POST['event_date'] ?? '');
    $guestCount = (int)($_POST['guest_count'] ?? 0);
    $packageType = sanitizeInput($_POST['package_type'] ?? 'silver');
    $customerName = sanitizeInput($_POST['customer_name'] ?? '');
    $customerEmail = sanitizeInput($_POST['customer_email'] ?? '');
    $customerPhone = sanitizeInput($_POST['customer_phone'] ?? '');
    $customerCnic = sanitizeInput($_POST['customer_cnic'] ?? '');
    $specialRequests = sanitizeInput($_POST['special_requests'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($hallId)) $errors[] = 'Please select a hall';
    if (empty($eventDate)) $errors[] = 'Please select an event date';
    if ($guestCount < 50) $errors[] = 'Minimum 50 guests required';
    if (empty($customerName)) $errors[] = 'Please enter your name';
    if (empty($customerPhone)) $errors[] = 'Please enter your phone number';
    
    // Check availability again
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE hall_id = ? AND event_date = ? AND booking_status != 'cancelled'");
    $stmt->execute([$hallId, $eventDate]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = 'This hall is already booked for the selected date';
    }
    
    if (empty($errors)) {
        // Generate booking code
        $bookingCode = generateBookingCode();
        
        // Calculate total amount
        $packagePrice = 0;
        foreach ($packages as $pkg) {
            if ($pkg['package_type'] === $packageType) {
                $packagePrice = $pkg['price_per_person'];
                break;
            }
        }
        $totalAmount = $packagePrice * $guestCount;
        $advanceAmount = $totalAmount * 0.30; // 30% advance
        
        try {
            $stmt = $pdo->prepare("INSERT INTO bookings (
                booking_code, hall_id, event_type_id, customer_name, customer_email, 
                customer_phone, customer_cnic, event_date, guest_count, package_type,
                total_amount, advance_amount, special_requests
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $bookingCode, $hallId, $eventTypeId, $customerName, $customerEmail,
                $customerPhone, $customerCnic, $eventDate, $guestCount, $packageType,
                $totalAmount, $advanceAmount, $specialRequests
            ]);
            
            $bookingId = $pdo->lastInsertId();
            
            // Send WhatsApp message to manager
            $whatsappMessage = "New Booking Request!\n\n" .
                "Booking Code: {$bookingCode}\n" .
                "Customer: {$customerName}\n" .
                "Phone: {$customerPhone}\n" .
                "Event Date: {$eventDate}\n" .
                "Hall: " . ($halls[array_search($hallId, array_column($halls, 'id'))]['name'] ?? 'N/A') . "\n" .
                "Guests: {$guestCount}\n" .
                "Total: Rs. " . number_format($totalAmount);
            
            $whatsappLink = generateWhatsAppLink(WHATSAPP_NUMBER, $whatsappMessage);
            
            // Update booking with WhatsApp sent status
            $stmt = $pdo->prepare("UPDATE bookings SET whatsapp_sent = 1 WHERE id = ?");
            $stmt->execute([$bookingId]);
            
            setFlashMessage('success', 'Booking request submitted successfully! Your booking code is: ' . $bookingCode);
            
            // Redirect to WhatsApp
            echo "<script>window.open('{$whatsappLink}', '_blank');</script>";
            
        } catch (PDOException $e) {
            setFlashMessage('error', 'Error processing booking. Please try again.');
            error_log("Booking error: " . $e->getMessage());
        }
    } else {
        setFlashMessage('error', implode('<br>', $errors));
    }
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>Book Your Event</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Book Now</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Booking Form -->
            <div class="col-lg-8">
                <div class="booking-form-card" data-aos="fade-up">
                    <div class="booking-form-header">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Event Booking Form</h3>
                        <p>Fill in the details below to book your event at White Palace</p>
                    </div>
                    
                    <form action="booking.php" method="POST" class="booking-form" data-validate>
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="availability_status" id="availabilityStatus" value="">
                        
                        <!-- Event Details -->
                        <div class="form-section">
                            <h4><i class="fas fa-info-circle"></i> Event Details</h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="hallSelect" class="form-label">Select Hall <span class="text-danger">*</span></label>
                                    <select class="form-select" id="hallSelect" name="hall_id" required>
                                        <option value="">Choose a hall...</option>
                                        <?php foreach ($halls as $hall): ?>
                                        <option value="<?php echo $hall['id']; ?>" 
                                                data-capacity="<?php echo $hall['capacity']; ?>"
                                                <?php echo $preSelectedHall === $hall['slug'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($hall['name']); ?> (<?php echo $hall['capacity']; ?> guests)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="eventType" class="form-label">Event Type</label>
                                    <select class="form-select" id="eventType" name="event_type">
                                        <option value="">Select event type...</option>
                                        <?php foreach ($eventTypes as $type): ?>
                                        <option value="<?php echo $type['id']; ?>">
                                            <?php echo htmlspecialchars($type['name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="eventDate" class="form-label">Event Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="eventDate" name="event_date" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="guestCount" class="form-label">Number of Guests <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="guestCount" name="guest_count" 
                                           min="50" max="1600" placeholder="Minimum 50 guests" required>
                                    <small class="form-text text-muted">Minimum 50 guests, Maximum <span id="maxCapacity">1600</span> guests</small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <button type="button" class="btn btn-check-availability" id="checkAvailability">
                                    <i class="fas fa-search"></i> Check Availability
                                </button>
                                <span id="availabilityMessage" class="availability-message"></span>
                            </div>
                        </div>
                        
                        <!-- Package Selection -->
                        <div class="form-section">
                            <h4><i class="fas fa-utensils"></i> Menu Package</h4>
                            
                            <div class="mb-3">
                                <label for="packageSelect" class="form-label">Select Package</label>
                                <select class="form-select" id="packageSelect" name="package_type">
                                    <?php foreach ($packages as $package): ?>
                                    <option value="<?php echo $package['package_type']; ?>" 
                                            data-price="<?php echo $package['price_per_person']; ?>"
                                            <?php echo $preSelectedPackage === $package['package_type'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($package['name']); ?> - <?php echo formatCurrency($package['price_per_person']); ?>/person
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="price-estimate-box">
                                <div class="estimate-row">
                                    <span>Estimated Cost:</span>
                                    <span id="totalPrice" class="price-value">Rs. 0</span>
                                </div>
                                <small class="text-muted">*Final price may vary based on additional services</small>
                            </div>
                        </div>
                        
                        <!-- Customer Details -->
                        <div class="form-section">
                            <h4><i class="fas fa-user"></i> Your Details</h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customerName" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="customerName" name="customer_name" 
                                           placeholder="Enter your full name" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="customerPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="customerPhone" name="customer_phone" 
                                           placeholder="e.g., +92 300 1234567" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customerEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="customerEmail" name="customer_email" 
                                           placeholder="your@email.com">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="customerCnic" class="form-label">CNIC Number</label>
                                    <input type="text" class="form-control" id="customerCnic" name="customer_cnic" 
                                           placeholder="XXXXX-XXXXXXX-X">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="specialRequests" class="form-label">Special Requests</label>
                                <textarea class="form-control" id="specialRequests" name="special_requests" 
                                          rows="3" placeholder="Any special requirements or requests..."></textarea>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-submit-booking">
                                <i class="fas fa-calendar-check"></i> Submit Booking Request
                            </button>
                            <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I would like to inquire about booking White Palace for an event.'); ?>" 
                               class="btn btn-whatsapp" target="_blank">
                                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Booking Info -->
                <div class="booking-sidebar-card" data-aos="fade-up" data-aos-delay="100">
                    <h4><i class="fas fa-info-circle"></i> Booking Information</h4>
                    <ul class="booking-info-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Advance Payment</strong>
                                <span>30% advance required to confirm booking</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Cancellation Policy</strong>
                                <span>Free cancellation up to 7 days before event</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Payment Methods</strong>
                                <span>Cash, Bank Transfer, Credit Card</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Confirmation</strong>
                                <span>You'll receive confirmation within 24 hours</span>
                            </div>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact Card -->
                <div class="booking-sidebar-card" data-aos="fade-up" data-aos-delay="200">
                    <h4><i class="fas fa-phone-alt"></i> Need Help?</h4>
                    <p>Our event specialists are here to assist you with your booking.</p>
                    <div class="contact-info">
                        <a href="tel:<?php echo WHATSAPP_NUMBER; ?>" class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo WHATSAPP_NUMBER; ?></span>
                        </a>
                        <a href="mailto:<?php echo getSetting('contact_email', 'info@whitepalace.com'); ?>" class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo getSetting('contact_email', 'info@whitepalace.com'); ?></span>
                        </a>
                    </div>
                    <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I need help with booking an event at White Palace.'); ?>" 
                       class="btn btn-whatsapp w-100" target="_blank">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                </div>
                
                <!-- Hall Quick Info -->
                <div class="booking-sidebar-card" data-aos="fade-up" data-aos-delay="300">
                    <h4><i class="fas fa-building"></i> Our Halls</h4>
                    <div class="hall-quick-list">
                        <?php foreach ($halls as $hall): ?>
                        <div class="hall-quick-item">
                            <span class="hall-name"><?php echo htmlspecialchars($hall['name']); ?></span>
                            <span class="hall-capacity"><i class="fas fa-users"></i> <?php echo $hall['capacity']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="halls.php" class="btn btn-outline-primary w-100 mt-3">
                        <i class="fas fa-building"></i> View Hall Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-header {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
    padding: 100px 0 60px;
    color: var(--white);
    text-align: center;
}

.page-header h1 {
    font-family: var(--font-heading);
    font-size: 3rem;
    margin-bottom: 15px;
    color: var(--white);
}

.breadcrumb {
    justify-content: center;
    background: transparent;
}

.breadcrumb-item a {
    color: var(--cream);
}

.booking-form-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.booking-form-header {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
    color: var(--white);
    padding: 40px;
    text-align: center;
}

.booking-form-header i {
    font-size: 3rem;
    color: var(--primary-gold);
    margin-bottom: 15px;
}

.booking-form-header h3 {
    font-family: var(--font-heading);
    color: var(--white);
    margin-bottom: 10px;
}

.booking-form {
    padding: 40px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid var(--gray-200);
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h4 {
    font-family: var(--font-heading);
    margin-bottom: 20px;
    color: var(--navy-blue);
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-section h4 i {
    color: var(--primary-gold);
}

.form-label {
    font-weight: 500;
    color: var(--gray-700);
}

.form-control,
.form-select {
    padding: 12px 15px;
    border: 2px solid var(--gray-200);
    border-radius: var(--border-radius-md);
    transition: var(--transition-normal);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-gold);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
}

.btn-check-availability {
    background: var(--navy-blue);
    color: var(--white);
    padding: 12px 25px;
    border-radius: var(--border-radius-md);
    font-weight: 600;
    transition: var(--transition-normal);
}

.btn-check-availability:hover {
    background: var(--primary-gold);
    color: var(--navy-blue);
}

.availability-message {
    margin-left: 15px;
    font-weight: 500;
}

.availability-message.available {
    color: #28a745;
}

.availability-message.unavailable {
    color: #dc3545;
}

.price-estimate-box {
    background: var(--cream);
    border-radius: var(--border-radius-md);
    padding: 20px;
    margin-top: 20px;
}

.estimate-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--navy-blue);
}

.form-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-submit-booking {
    flex: 1;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    color: var(--white);
    padding: 15px 30px;
    border-radius: var(--border-radius-md);
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
    transition: var(--transition-normal);
}

.btn-submit-booking:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}

.btn-whatsapp {
    background: #25d366;
    color: var(--white);
    padding: 15px 30px;
    border-radius: var(--border-radius-md);
    font-weight: 600;
    transition: var(--transition-normal);
}

.btn-whatsapp:hover {
    background: #128c7e;
    color: var(--white);
    transform: translateY(-2px);
}

.booking-sidebar-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-md);
}

.booking-sidebar-card h4 {
    font-family: var(--font-heading);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.booking-sidebar-card h4 i {
    color: var(--primary-gold);
}

.booking-info-list {
    list-style: none;
    padding: 0;
}

.booking-info-list li {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid var(--gray-200);
}

.booking-info-list li:last-child {
    border-bottom: none;
}

.booking-info-list i {
    color: var(--primary-gold);
    font-size: 1.2rem;
    margin-top: 3px;
}

.booking-info-list strong {
    display: block;
    color: var(--navy-blue);
    margin-bottom: 3px;
}

.booking-info-list span {
    font-size: 0.9rem;
    color: var(--gray-600);
}

.contact-info {
    margin-bottom: 20px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    color: var(--gray-700);
}

.contact-item i {
    color: var(--primary-gold);
    width: 20px;
}

.hall-quick-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.hall-quick-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    background: var(--cream);
    border-radius: var(--border-radius-md);
}

.hall-quick-item .hall-name {
    font-weight: 500;
    color: var(--navy-blue);
}

.hall-quick-item .hall-capacity {
    color: var(--gray-600);
    font-size: 0.9rem;
}

.hall-quick-item .hall-capacity i {
    color: var(--primary-gold);
}
</style>

<?php require_once 'includes/footer.php'; ?>
