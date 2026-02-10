<?php
require_once '../includes/config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Manage Bookings - White Palace Events';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if (in_array($action, ['confirm', 'cancel', 'complete'])) {
        $status = $action === 'confirm' ? 'confirmed' : ($action === 'cancel' ? 'cancelled' : 'completed');
        try {
            $stmt = $pdo->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            setFlashMessage('success', 'Booking status updated successfully');
            logActivity('booking_update', "Updated booking #{$id} status to {$status}");
        } catch (PDOException $e) {
            setFlashMessage('error', 'Error updating booking status');
        }
        redirect('bookings.php');
    }
}

// Get filter parameters
$status = $_GET['status'] ?? '';
$hall = $_GET['hall'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

// Build query
$query = "SELECT b.*, h.name as hall_name, e.name as event_type_name 
          FROM bookings b 
          LEFT JOIN halls h ON b.hall_id = h.id 
          LEFT JOIN event_types e ON b.event_type_id = e.id 
          WHERE 1=1";
$params = [];

if ($status) {
    $query .= " AND b.booking_status = ?";
    $params[] = $status;
}

if ($hall) {
    $query .= " AND b.hall_id = ?";
    $params[] = $hall;
}

if ($dateFrom) {
    $query .= " AND b.event_date >= ?";
    $params[] = $dateFrom;
}

if ($dateTo) {
    $query .= " AND b.event_date <= ?";
    $params[] = $dateTo;
}

$query .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

// Get halls for filter
$stmt = $pdo->query("SELECT id, name FROM halls WHERE is_active = 1");
$halls = $stmt->fetchAll();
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
        
        .filter-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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
            border: none;
        }
        .btn-view { background: rgba(10, 36, 99, 0.1); color: var(--navy-blue); }
        .btn-edit { background: rgba(212, 175, 55, 0.1); color: var(--primary-gold); }
        .btn-success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .btn-danger { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .btn-action:hover { transform: scale(1.1); }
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
                <h2>Manage Bookings</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">Bookings</li>
                    </ol>
                </nav>
            </div>
            <a href="booking-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Booking</a>
        </div>
        
        <!-- Flash Messages -->
        <?php $flash = getFlashMessage(); ?>
        <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Filters -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5><i class="fas fa-filter"></i> Filters</h5>
            </div>
            <div class="p-4">
                <form method="GET" class="filter-form">
                    <select name="status" class="form-select" style="width: auto;">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    
                    <select name="hall" class="form-select" style="width: auto;">
                        <option value="">All Halls</option>
                        <?php foreach ($halls as $h): ?>
                        <option value="<?php echo $h['id']; ?>" <?php echo $hall == $h['id'] ? 'selected' : ''; ?>><?php echo $h['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    
                    <input type="date" name="date_from" class="form-control" placeholder="From Date" value="<?php echo $dateFrom; ?>" style="width: auto;">
                    <input type="date" name="date_to" class="form-control" placeholder="To Date" value="<?php echo $dateTo; ?>" style="width: auto;">
                    
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                    <a href="bookings.php" class="btn btn-outline-secondary"><i class="fas fa-reset"></i> Reset</a>
                </form>
            </div>
        </div>
        
        <!-- Bookings Table -->
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-list"></i> All Bookings (<?php echo count($bookings); ?>)</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking Code</th>
                            <th>Customer</th>
                            <th>Hall</th>
                            <th>Event Date</th>
                            <th>Guests</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><strong><?php echo $booking['booking_code']; ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($booking['customer_name']); ?><br>
                                <small class="text-muted"><?php echo $booking['customer_phone']; ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($booking['hall_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['event_date'])); ?></td>
                            <td><?php echo $booking['guest_count']; ?></td>
                            <td>Rs. <?php echo number_format($booking['total_amount'] ?? 0); ?></td>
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
                                <a href="booking-view.php?id=<?php echo $booking['id']; ?>" class="btn-action btn-view" title="View"><i class="fas fa-eye"></i></a>
                                <a href="booking-edit.php?id=<?php echo $booking['id']; ?>" class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                <?php if ($booking['booking_status'] === 'pending'): ?>
                                <a href="bookings.php?action=confirm&id=<?php echo $booking['id']; ?>" class="btn-action btn-success" title="Confirm" onclick="return confirm('Confirm this booking?')"><i class="fas fa-check"></i></a>
                                <?php endif; ?>
                                <?php if ($booking['booking_status'] !== 'cancelled'): ?>
                                <a href="bookings.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn-action btn-danger" title="Cancel" onclick="return confirm('Cancel this booking?')"><i class="fas fa-times"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
