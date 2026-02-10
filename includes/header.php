<?php
require_once __DIR__ . '/config.php';

// Get current page for active menu
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentPage = $currentPage === 'index' ? 'home' : $currentPage;

// Get site settings
$siteTitle = getSetting('site_title', 'White Palace Events');
$siteDescription = getSetting('site_description', 'Premier Event Venue in Karachi');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <meta name="keywords" content="event venue, wedding hall, corporate events, Karachi, White Palace">
    <meta name="author" content="Anees Abbasi - Computer Scientist">
    <meta name="developer" content="Anees Abbasi">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($siteTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    
    <title><?php echo htmlspecialchars($pageTitle ?? $siteTitle); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/favicon.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <?php if (isset($extraCSS)): ?>
    <?php echo $extraCSS; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="preloader-content">
            <div class="preloader-logo">
                <i class="fas fa-crown"></i>
            </div>
            <div class="preloader-text">White Palace</div>
            <div class="preloader-loader"></div>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="top-bar-info">
                        <span><i class="fas fa-phone-alt"></i> <a href="tel:<?php echo WHATSAPP_NUMBER; ?>"><?php echo WHATSAPP_NUMBER; ?></a></span>
                        <span><i class="fas fa-envelope"></i> <a href="mailto:<?php echo getSetting('contact_email', 'info@whitepalace.com'); ?>"><?php echo getSetting('contact_email', 'info@whitepalace.com'); ?></a></span>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="top-bar-social">
                        <a href="<?php echo getSetting('facebook_url', '#'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo getSetting('instagram_url', '#'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I am interested in booking White Palace for an event.'); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark main-nav" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <div class="logo-container">
                    <i class="fas fa-crown"></i>
                    <div class="logo-text">
                        <span class="logo-main">White Palace</span>
                        <span class="logo-sub">Events & Celebrations</span>
                    </div>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'home' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'halls' ? 'active' : ''; ?>" href="halls.php">
                            <i class="fas fa-building"></i> Our Halls
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'services' ? 'active' : ''; ?>" href="services.php">
                            <i class="fas fa-utensils"></i> Services & Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'gallery' ? 'active' : ''; ?>" href="gallery.php">
                            <i class="fas fa-images"></i> Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'about' ? 'active' : ''; ?>" href="about.php">
                            <i class="fas fa-info-circle"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'contact' ? 'active' : ''; ?>" href="contact.php">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item nav-cta">
                        <a class="btn btn-gold" href="booking.php">
                            <i class="fas fa-calendar-check"></i> Book Now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php $flash = getFlashMessage(); ?>
    <?php if ($flash): ?>
    <div class="flash-message-container">
        <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>
