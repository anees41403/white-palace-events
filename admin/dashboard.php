<?php
require_once '../includes/config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Admin Dashboard - White Palace Events';

// Get statistics
$stats = [];

// Total bookings
$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
$stats['total_bookings'] = $stmt->fetch()['total'];

// Pending bookings
$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE booking_status = 'pending'");
$stats['pending_bookings'] = $stmt->fetch()['total'];

// Confirmed bookings
$stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings WHERE booking_status = 'confirmed'");
$stats['confirmed_bookings'] = $stmt->fetch()['total'];

// Total revenue
$stmt = $pdo->query("SELECT SUM(total_amount) as total FROM bookings WHERE booking_status != 'cancelled'");
$stats['total_revenue'] = $stmt->fetch()['total'] ?? 0;

// Recent bookings
$stmt = $pdo->query("SELECT b.*, h.name as hall_name FROM bookings b LEFT JOIN halls h ON b.hall_id = h.id ORDER BY b.created_at DESC LIMIT 10");
$recentBookings = $stmt->fetchAll();

// Today's events
$stmt = $pdo->query("SELECT b.*, h.name as hall_name FROM bookings b LEFT JOIN halls h ON b.hall_id = h.id WHERE b.event_date = CURDATE() AND b.booking_status = 'confirmed'");
$todayEvents = $stmt->fetchAll();

// Upcoming events (next 7 days)
$stmt = $pdo->query("SELECT b.*, h.name as hall_name FROM bookings b LEFT JOIN halls h ON b.hall_id = h.id WHERE b.event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND b.booking_status = 'confirmed' ORDER BY b.event_date");
$upcomingEvents = $stmt->fetchAll();

// Unread messages
$stmt = $pdo->query("SELECT COUNT(*) as total FROM contact_messages WHERE is_read = 0");
$stats['unread_messages'] = $stmt->fetch()['total'];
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f6fa;
        }
        
        /* Sidebar */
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
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo {
            font-size: 3rem;
            color: var(--primary-gold);
            margin-bottom: 10px;
        }
        
        .sidebar-header h4 {
            font-family: 'Playfair Display', serif;
            margin: 0;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.7;
            margin: 0;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--cream);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: var(--primary-gold);
            color: var(--primary-gold);
        }
        
        .menu-item i {
            width: 25px;
            margin-right: 10px;
        }
        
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
        
        .user-details {
            flex: 1;
        }
        
        .user-details span {
            display: block;
            font-size: 0.85rem;
        }
        
        .user-details small {
            opacity: 0.7;
            font-size: 0.75rem;
        }
        
        .btn-logout {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: none;
            color: var(--cream);
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #dc3545;
        }
        
        /* Main Content */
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
        
        .breadcrumb {
            margin: 0;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.blue { background: rgba(10, 36, 99, 0.1); color: var(--navy-blue); }
        .stat-icon.gold { background: rgba(212, 175, 55, 0.1); color: var(--primary-gold); }
        .stat-icon.green { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .stat-icon.red { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        
        .stat-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: var(--navy-blue);
        }
        
        .stat-info span {
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        
        /* Content Cards */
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
        
        .content-card-body {
            padding: 0;
        }
        
        /* Tables */
        .table {
            margin: 0;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--navy-blue);
            border: none;
            padding: 15px;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 3px;
            transition: all 0.3s ease;
        }
        
        .btn-view { background: rgba(10, 36, 99, 0.1); color: var(--navy-blue); }
        .btn-edit { background: rgba(212, 175, 55, 0.1); color: var(--primary-gold); }
        .btn-delete { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        /* Events List */
        .event-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            border-bottom: 1px solid #eee;
        }
        
        .event-item:last-child {
            border-bottom: none;
        }
        
        .event-date {
            width: 60px;
            height: 60px;
            background: var(--cream);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .event-date .day {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy-blue);
            line-height: 1;
        }
        
        .event-date .month {
            font-size: 0.75rem;
            color: var(--gray-500);
            text-transform: uppercase;
        }
        
        .event-info {
            flex: 1;
        }
        
        .event-info h6 {
            margin: 0 0 5px;
            color: var(--navy-blue);
        }
        
        .event-info span {
            font-size: 0.85rem;
            color: var(--gray-500);
        }
        
        .event-info span i {
            color: var(--primary-gold);
            margin-right: 5px;
        }
        
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-crown"></i>
            </div>
            <h4>White Palace</h4>
            <p>Admin Panel</p>
        </div>
        
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="bookings.php" class="menu-item">
                <i class="fas fa-calendar-check"></i> Bookings
            </a>
            <a href="halls.php" class="menu-item">
                <i class="fas fa-building"></i> Halls
            </a>
            <a href="menu.php" class="menu-item">
                <i class="fas fa-utensils"></i> Menu
            </a>
            <a href="gallery.php" class="menu-item">
                <i class="fas fa-images"></i> Gallery
            </a>
            <a href="testimonials.php" class="menu-item">
                <i class="fas fa-comments"></i> Testimonials
            </a>
            <a href="messages.php" class="menu-item">
                <i class="fas fa-envelope"></i> Messages
                <?php if ($stats['unread_messages'] > 0): ?>
                <span class="badge bg-danger ms-auto"><?php echo $stats['unread_messages']; ?></span>
                <?php endif; ?>
            </a>
            <a href="settings.php" class="menu-item">
                <i class="fas fa-cog"></i> Settings
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?>
                </div>
                <div class="user-details">
                    <span><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></span>
                    <small><?php echo ucfirst($_SESSION['user_role'] ?? 'Administrator'); ?></small>
                </div>
            </div>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h2>Dashboard</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>
            <a href="../index.php" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_bookings']; ?></h3>
                    <span>Total Bookings</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['pending_bookings']; ?></h3>
                    <span>Pending Bookings</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['confirmed_bookings']; ?></h3>
                    <span>Confirmed Bookings</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3>Rs. <?php echo number_format($stats['total_revenue']); ?></h3>
                    <span>Total Revenue</span>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Recent Bookings -->
            <div class="col-lg-8 mb-4">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5><i class="fas fa-calendar-check"></i> Recent Bookings</h5>
                        <a href="bookings.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="content-card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Booking Code</th>
                                        <th>Customer</th>
                                        <th>Hall</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentBookings as $booking): ?>
                                    <tr>
                                        <td><strong><?php echo $booking['booking_code']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['hall_name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($booking['event_date'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $booking['booking_status'] === 'confirmed' ? 'success' : 
                                                     ($booking['booking_status'] === 'pending' ? 'warning' : 
                                                     ($booking['booking_status'] === 'cancelled' ? 'danger' : 'info')); 
                                            ?>">
                                                <?php echo ucfirst($booking['booking_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="booking-view.php?id=<?php echo $booking['id']; ?>" class="btn-action btn-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="booking-edit.php?id=<?php echo $booking['id']; ?>" class="btn-action btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upcoming Events -->
            <div class="col-lg-4 mb-4">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5><i class="fas fa-calendar-day"></i> Upcoming Events</h5>
                    </div>
                    <div class="content-card-body">
                        <?php if (empty($upcomingEvents)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No upcoming events</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($upcomingEvents as $event): ?>
                        <div class="event-item">
                            <div class="event-date">
                                <span class="day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                <span class="month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                            </div>
                            <div class="event-info">
                                <h6><?php echo htmlspecialchars($event['customer_name']); ?></h6>
                                <span><i class="fas fa-building"></i> <?php echo htmlspecialchars($event['hall_name']); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Today's Events -->
        <?php if (!empty($todayEvents)): ?>
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5><i class="fas fa-star"></i> Today's Events</h5>
                <span class="badge bg-success"><?php echo count($todayEvents); ?> Events</span>
            </div>
            <div class="content-card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Hall</th>
                                <th>Guests</th>
                                <th>Package</th>
                                <th>Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todayEvents as $event): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($event['customer_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($event['hall_name']); ?></td>
                                <td><?php echo $event['guest_count']; ?> guests</td>
                                <td><span class="badge bg-primary"><?php echo ucfirst($event['package_type']); ?></span></td>
                                <td>
                                    <a href="tel:<?php echo $event['customer_phone']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-phone"></i> <?php echo $event['customer_phone']; ?>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="content-card-body p-4">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="booking-add.php" class="btn btn-primary w-100 py-3">
                                    <i class="fas fa-plus-circle"></i> New Booking
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="gallery-add.php" class="btn btn-success w-100 py-3">
                                    <i class="fas fa-image"></i> Add Gallery Image
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="menu-add.php" class="btn btn-warning w-100 py-3">
                                    <i class="fas fa-utensils"></i> Add Menu Item
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="reports.php" class="btn btn-info w-100 py-3">
                                    <i class="fas fa-chart-bar"></i> View Reports
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
