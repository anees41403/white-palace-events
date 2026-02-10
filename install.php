<?php
/**
 * White Palace Events - Installation Verification
 * Developer: Anees Abbasi (Computer Scientist)
 * 
 * This script verifies the installation and checks system requirements
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check PHP version
$phpVersion = phpversion();
$phpOk = version_compare($phpVersion, '8.0.0', '>=');

// Check MySQL extension
$mysqlOk = extension_loaded('pdo_mysql');

// Check session support
$sessionOk = extension_loaded('session');

// Check JSON support
$jsonOk = extension_loaded('json');

// Check write permissions
$uploadsOk = is_writable(__DIR__ . '/uploads') || @mkdir(__DIR__ . '/uploads', 0755, true);

// Overall status
$allOk = $phpOk && $mysqlOk && $sessionOk && $jsonOk && $uploadsOk;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - White Palace Events</title>
    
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
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .install-container {
            width: 100%;
            max-width: 700px;
        }
        
        .install-card {
            background: var(--cream);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .install-header {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
            padding: 40px;
            text-align: center;
            color: var(--navy-blue);
        }
        
        .install-logo {
            font-size: 4rem;
            margin-bottom: 15px;
        }
        
        .install-header h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .install-body {
            padding: 40px;
        }
        
        .requirement-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            background: var(--white);
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .requirement-item.success {
            border-left: 4px solid #28a745;
        }
        
        .requirement-item.error {
            border-left: 4px solid #dc3545;
        }
        
        .requirement-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .requirement-item.success .requirement-icon {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .requirement-item.error .requirement-icon {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .requirement-info {
            flex: 1;
        }
        
        .requirement-info h5 {
            margin: 0 0 3px;
            font-size: 1rem;
        }
        
        .requirement-info span {
            font-size: 0.85rem;
            color: #666;
        }
        
        .btn-install {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
            color: var(--navy-blue);
            border: none;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-install:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
        }
        
        .btn-install:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .developer-credit {
            text-align: center;
            margin-top: 30px;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
        }
        
        .developer-credit a {
            color: var(--primary-gold);
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-card">
            <div class="install-header">
                <div class="install-logo">
                    <i class="fas fa-crown"></i>
                </div>
                <h2>White Palace Events</h2>
                <p>Installation Verification</p>
            </div>
            
            <div class="install-body">
                <h4 class="mb-4">System Requirements</h4>
                
                <div class="requirement-item <?php echo $phpOk ? 'success' : 'error'; ?>">
                    <div class="requirement-icon">
                        <i class="fas fa-<?php echo $phpOk ? 'check' : 'times'; ?>"></i>
                    </div>
                    <div class="requirement-info">
                        <h5>PHP Version 8.0+</h5>
                        <span>Current: <?php echo $phpVersion; ?></span>
                    </div>
                </div>
                
                <div class="requirement-item <?php echo $mysqlOk ? 'success' : 'error'; ?>">
                    <div class="requirement-icon">
                        <i class="fas fa-<?php echo $mysqlOk ? 'check' : 'times'; ?>"></i>
                    </div>
                    <div class="requirement-info">
                        <h5>PDO MySQL Extension</h5>
                        <span><?php echo $mysqlOk ? 'Installed' : 'Not installed'; ?></span>
                    </div>
                </div>
                
                <div class="requirement-item <?php echo $sessionOk ? 'success' : 'error'; ?>">
                    <div class="requirement-icon">
                        <i class="fas fa-<?php echo $sessionOk ? 'check' : 'times'; ?>"></i>
                    </div>
                    <div class="requirement-info">
                        <h5>Session Support</h5>
                        <span><?php echo $sessionOk ? 'Enabled' : 'Not enabled'; ?></span>
                    </div>
                </div>
                
                <div class="requirement-item <?php echo $jsonOk ? 'success' : 'error'; ?>">
                    <div class="requirement-icon">
                        <i class="fas fa-<?php echo $jsonOk ? 'check' : 'times'; ?>"></i>
                    </div>
                    <div class="requirement-info">
                        <h5>JSON Support</h5>
                        <span><?php echo $jsonOk ? 'Enabled' : 'Not enabled'; ?></span>
                    </div>
                </div>
                
                <div class="requirement-item <?php echo $uploadsOk ? 'success' : 'error'; ?>">
                    <div class="requirement-icon">
                        <i class="fas fa-<?php echo $uploadsOk ? 'check' : 'times'; ?>"></i>
                    </div>
                    <div class="requirement-info">
                        <h5>Uploads Directory</h5>
                        <span><?php echo $uploadsOk ? 'Writable' : 'Not writable'; ?></span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <?php if ($allOk): ?>
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle"></i> <strong>All requirements met!</strong> You can proceed with the installation.
                    </div>
                    <a href="index.php" class="btn btn-install">
                        <i class="fas fa-rocket"></i> Launch Website
                    </a>
                    <?php else: ?>
                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-exclamation-circle"></i> <strong>Requirements not met!</strong> Please fix the issues above before proceeding.
                    </div>
                    <button class="btn btn-install" disabled>
                        <i class="fas fa-times"></i> Cannot Proceed
                    </button>
                    <?php endif; ?>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="admin/" class="btn btn-outline-primary">
                        <i class="fas fa-lock"></i> Admin Panel
                    </a>
                </div>
            </div>
        </div>
        
        <div class="developer-credit">
            Developed by <a href="about.php#developer">Anees Abbasi</a> | 
            Managed by <a href="about.php#team">Mr. Sarmad Saleem</a>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
