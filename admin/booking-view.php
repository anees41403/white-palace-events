<?php
require_once '../includes/config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'View Booking - White Palace Events';

// Get booking ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    setFlashMessage('error', 'Invalid booking ID');
    redirect('bookings.php');
}

// Fetch booking details
$stmt = $pdo->prepare("
    SELECT b.*, h.name as hall_name, h.capacity as hall_capacity, e.name as event_type_name 
    FROM bookings b 
    LEFT JOIN halls h ON b.hall_id = h.id 
    LEFT JOIN event_types e ON b.event_type_id = e.id 
    WHERE b.id = ?
");
$stmt->execute([$id]);
$booking = $stmt->fetch();

if (!$booking) {
    setFlashMessage('error', 'Booking not found');
    redirect('bookings.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary-gold: #D4AF37;
            --primary-gold-dark: #B8960C;
            --navy-blue: #0A2463;
            --navy-blue-light: #1A3A7A;
            --cream: #FFF8E7;
            --sidebar-width: 260px;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; background: #f5f6fa; }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy-blue);
            color: var(--cream);
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo { font-size: 3rem; color: var(--primary-gold); margin-bottom: 10px; }
        .sidebar-header h4 { font-family: 'Playfair Display', serif; margin: 0; }
        .sidebar-header p { font-size: 0.8rem; opacity: 0.7; margin: 0; }
        
        .sidebar-menu { padding: 20px 0; }
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--cream);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: var(--primary-gold);
            color: var(--primary-gold);
        }
        .menu-item i { width: 25px; margin-right: 10px; }
        
        .sidebar-footer {
            padding: 20px 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy-blue);
            font-weight: 600;
        }
        .user-details { flex: 1; }
        .user-details span { display: block; font-size: 0.85rem; }
        .user-details small { opacity: 0.7; font-size: 0.75rem; }
        
        .btn-logout {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: none;
            color: var(--cream);
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-logout:hover { background: #dc3545; }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h2 {
            font-family: 'Playfair Display', serif;
            color: var(--navy-blue);
            margin: 0;
        }
        
        .content-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .content-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .content-card-header h5 {
            font-family: 'Playfair Display', serif;
            margin: 0;
            color: var(--navy-blue);
        }
        
        .booking-status {
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label {
            width: 200px;
            font-weight: 600;
            color: var(--navy-blue);
        }
        .detail-value { flex: 1; }
        
        .amount-box {
            background: var(--cream);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }
        .amount-box h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 10px;
        }
        .amount-box .amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-gold);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><i class="fas fa-crown"></i></div>
            <h4>White Palace</h4>
            <p>Admin Panel</p>
        </div>
        
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="bookings.php" class="menu-item active"><i class="fas fa-calendar-check"></i> Bookings</a>
            <a href="halls.php" class="menu-item"><i class="fas fa-building"></i> Halls</a>
            <a href="menu.php" class="menu-item"><i class="fas fa-utensils"></i> Menu</a>
            <a href="gallery.php" class="menu-item"><i class="fas fa-images"></i> Gallery</a>
            <a href="testimonials.php" class="menu-item"><i class="fas fa-comments"></i> Testimonials</a>
            <a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a>
            <a href="settings.php" class="menu-item"><i class="fas fa-cog"></i> Settings</a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?></div>
                <div class="user-details">
                    <span><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></span>
                    <small><?php echo ucfirst($_SESSION['user_role'] ?? 'Administrator'); ?></small>
                </div>
            </div>
            <a href="logout.php" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h2>Booking Details</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="bookings.php">Bookings</a></li>
                        <li class="breadcrumb-item active"><?php echo $booking['booking_code']; ?></li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="booking-edit.php?id=<?php echo $booking['id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                <a href="bookings.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h5><i class="fas fa-info-circle"></i> Booking Information</h5>
                        <span class="booking-status badge bg-<?php 
                            echo $booking['booking_status'] === 'confirmed' ? 'success' : 
                                 ($booking['booking_status'] === 'pending' ? 'warning' : 
                                 ($booking['booking_status'] === 'cancelled' ? 'danger' : 'info')); 
                        ?>">
                            <?php echo ucfirst($booking['booking_status']); ?>
                        </span>
                    </div>
                    <div class="p-4">
                        <div class="detail-row">
                            <div class="detail-label">Booking Code</div>
                            <div class="detail-value"><strong><?php echo $booking['booking_code']; ?></strong></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Customer Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_email'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Phone</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_phone']); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">CNIC</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_cnic'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Hall</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['hall_name']); ?> (Capacity: <?php echo $booking['hall_capacity']; ?>)</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Event Type</div>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['event_type_name'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Event Date</div>
                            <div class="detail-value"><?php echo date('l, F d, Y', strtotime($booking['event_date'])); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Number of Guests</div>
                            <div class="detail-value"><?php echo $booking['guest_count']; ?> guests</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Package Type</div>
                            <div class="detail-value"><span class="badge bg-primary"><?php echo ucfirst($booking['package_type']); ?></span></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Special Requests</div>
                            <div class="detail-value"><?php echo nl2br(htmlspecialchars($booking['special_requests'] ?? 'None')); ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Booking Date</div>
                            <div class="detail-value"><?php echo date('F d, Y H:i', strtotime($booking['created_at'])); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h5><i class="fas fa-money-bill-wave"></i> Payment Details</h5>
                    </div>
                    <div class="p-4">
                        <div class="amount-box mb-3">
                            <h4>Total Amount</h4>
                            <div class="amount">Rs. <?php echo number_format($booking['total_amount'] ?? 0); ?></div>
                        </div>
                        <div class="amount-box mb-3">
                            <h4>Advance Amount (30%)</h4>
                            <div class="amount">Rs. <?php echo number_format($booking['advance_amount'] ?? 0); ?></div>
                        </div>
                        <div class="amount-box">
                            <h4>Balance Due</h4>
                            <div class="amount">Rs. <?php echo number_format(($booking['total_amount'] ?? 0) - ($booking['advance_amount'] ?? 0)); ?></div>
                        </div>
                        <hr>
                        <div class="detail-row">
                            <div class="detail-label">Payment Status</div>
                            <div class="detail-value">
                                <span class="badge bg-<?php echo $booking['payment_status'] === 'paid' ? 'success' : ($booking['payment_status'] === 'partial' ? 'warning' : 'danger'); ?>">
                                    <?php echo ucfirst($booking['payment_status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="content-card">
                    <div class="content-card-header">
                        <h5><i class="fas fa-cogs"></i> Actions</h5>
                    </div>
                    <div class="p-4">
                        <?php if ($booking['booking_status'] === 'pending'): ?>
                        <a href="bookings.php?action=confirm&id=<?php echo $booking['id']; ?>" class="btn btn-success w-100 mb-2" onclick="return confirm('Confirm this booking?')"><i class="fas fa-check"></i> Confirm Booking</a>
                        <?php endif; ?>
                        <?php if ($booking['booking_status'] !== 'cancelled'): ?>
                        <a href="bookings.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn btn-danger w-100 mb-2" onclick="return confirm('Cancel this booking?')"><i class="fas fa-times"></i> Cancel Booking</a>
                        <?php endif; ?>
                        <a href="<?php echo generateWhatsAppLink($booking['customer_phone'], 'Hello ' . $booking['customer_name'] . ', regarding your booking ' . $booking['booking_code'] . ' at White Palace Events.'); ?>" class="btn btn-success w-100" target="_blank"><i class="fab fa-whatsapp"></i> Contact Customer</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
