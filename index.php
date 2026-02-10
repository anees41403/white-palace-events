<?php
$pageTitle = 'White Palace Events - Premier Event Venue in Karachi';
require_once 'includes/header.php';

// Fetch halls for display
$stmt = $pdo->query("SELECT * FROM halls WHERE is_active = 1 ORDER BY sort_order");
$halls = $stmt->fetchAll();

// Fetch services
$services = [
    ['icon' => 'fa-rings-wedding', 'title' => 'Wedding Events', 'description' => 'Complete wedding packages including barat, walima, and mehndi ceremonies with elegant decor.'],
    ['icon' => 'fa-briefcase', 'title' => 'Corporate Events', 'description' => 'Professional conference setups, seminars, product launches, and corporate dinners.'],
    ['icon' => 'fa-birthday-cake', 'title' => 'Birthday Parties', 'description' => 'Memorable birthday celebrations with custom themes and entertainment options.'],
    ['icon' => 'fa-utensils', 'title' => 'Catering Services', 'description' => 'Exquisite menu options from Silver to Platinum packages with live cooking stations.'],
    ['icon' => 'fa-paint-brush', 'title' => 'Event Decor', 'description' => 'Stunning floral arrangements, lighting, and custom decorations for any occasion.'],
    ['icon' => 'fa-music', 'title' => 'Entertainment', 'description' => 'Sound systems, DJs, live performances, and complete audio-visual solutions.']
];

// Fetch testimonials
$stmt = $pdo->query("SELECT * FROM testimonials WHERE is_approved = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT 3");
$testimonials = $stmt->fetchAll();

// Fetch featured gallery
$stmt = $pdo->query("SELECT * FROM gallery WHERE is_featured = 1 AND is_active = 1 ORDER BY sort_order LIMIT 6");
$gallery = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide active">
            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1920" alt="Wedding Event at White Palace">
        </div>
        <div class="hero-slide">
            <img src="https://images.unsplash.com/photo-1478146896981-b80c4638f0af?w=1920" alt="Corporate Event at White Palace">
        </div>
        <div class="hero-slide">
            <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=1920" alt="Birthday Celebration at White Palace">
        </div>
    </div>
    
    <div class="hero-content">
        <div class="container">
            <span class="hero-badge" data-aos="fade-down">15+ Years of Excellence</span>
            <h1 class="hero-title" data-aos="fade-up">Create Unforgettable <span>Moments</span></h1>
            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">
                Karachi's premier event venue for weddings, corporate events, and celebrations. 
                World-class facilities with exceptional service.
            </p>
            <div class="hero-buttons" data-aos="fade-up" data-aos-delay="200">
                <a href="booking.php" class="btn-primary-gold">
                    <i class="fas fa-calendar-check"></i> Book Now
                </a>
                <a href="halls.php" class="btn-outline-light">
                    <i class="fas fa-building"></i> Explore Halls
                </a>
            </div>
        </div>
    </div>
    
    <div class="hero-stats">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-6 col-md-3 mb-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card">
                        <span class="stat-number counter" data-target="15">0</span>
                        <span class="stat-label">Years Experience</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card">
                        <span class="stat-number counter" data-target="1600">0</span>
                        <span class="stat-label">Total Capacity</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3" data-aos="fade-up" data-aos-delay="500">
                    <div class="stat-card">
                        <span class="stat-number counter" data-target="500">0</span>
                        <span class="stat-label">Events Hosted</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3" data-aos="fade-up" data-aos-delay="600">
                    <div class="stat-card">
                        <span class="stat-number counter" data-target="3">0</span>
                        <span class="stat-label">Premium Halls</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="slider-controls">
        <span class="slider-dot active"></span>
        <span class="slider-dot"></span>
        <span class="slider-dot"></span>
    </div>
</section>

<!-- Our Halls Section -->
<section class="section" id="halls">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Our Venues</span>
            <h2 class="section-title">Elegant Halls for Every Occasion</h2>
            <p class="section-subtitle">
                Choose from our three magnificent halls, each designed to create the perfect ambiance for your special event.
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($halls as $index => $hall): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="hall-card">
                    <div class="hall-image">
                        <img src="<?php echo $hall['images'] ? json_decode($hall['images'])[0] : 'images/hall-placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($hall['name']); ?>">
                        <div class="hall-capacity">
                            <i class="fas fa-users"></i> <?php echo $hall['capacity']; ?> Guests
                        </div>
                    </div>
                    <div class="hall-content">
                        <h3 class="hall-title"><?php echo htmlspecialchars($hall['name']); ?></h3>
                        <p class="hall-description"><?php echo htmlspecialchars($hall['description']); ?></p>
                        <div class="hall-features">
                            <?php 
                            $features = json_decode($hall['features'], true);
                            if ($features) {
                                foreach (array_slice($features, 0, 3) as $feature): 
                            ?>
                            <span class="hall-feature"><?php echo htmlspecialchars($feature); ?></span>
                            <?php 
                                endforeach;
                            }
                            ?>
                        </div>
                        <div class="hall-footer">
                            <div class="hall-price">
                                Starting from <span><?php echo formatCurrency($hall['price_per_day']); ?></span>/day
                            </div>
                            <a href="halls.php#<?php echo $hall['slug']; ?>" class="btn btn-sm btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="halls.php" class="btn-primary-gold">
                <i class="fas fa-building"></i> View All Halls
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section section-bg" id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">What We Offer</span>
            <h2 class="section-title">Our Premium Services</h2>
            <p class="section-subtitle">
                From planning to execution, we provide comprehensive event management services to make your occasion truly special.
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($services as $index => $service): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas <?php echo $service['icon']; ?>"></i>
                    </div>
                    <h3 class="service-title"><?php echo $service['title']; ?></h3>
                    <p class="service-description"><?php echo $service['description']; ?></p>
                    <a href="services.php" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Pricing</span>
            <h2 class="section-title">Wedding Packages</h2>
            <p class="section-subtitle">
                Choose from our carefully curated packages designed to suit different budgets and preferences.
            </p>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="package-card">
                    <div class="package-header">
                        <h3 class="package-name">Silver Package</h3>
                        <div class="package-price">Rs. 1,200<span>/person</span></div>
                    </div>
                    <div class="package-body">
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> 2 Starters</li>
                            <li><i class="fas fa-check"></i> 3 Main Courses</li>
                            <li><i class="fas fa-check"></i> 2 Rice Dishes</li>
                            <li><i class="fas fa-check"></i> Assorted Naan</li>
                            <li><i class="fas fa-check"></i> 2 Desserts</li>
                            <li><i class="fas fa-check"></i> Soft Drinks</li>
                            <li><i class="fas fa-check"></i> Basic Decor</li>
                            <li><i class="fas fa-times"></i> Live Stations</li>
                        </ul>
                        <a href="booking.php?package=silver" class="btn btn-package btn-package-outline">Select Package</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="package-card featured">
                    <div class="package-badge">Most Popular</div>
                    <div class="package-header">
                        <h3 class="package-name">Gold Package</h3>
                        <div class="package-price">Rs. 1,800<span>/person</span></div>
                    </div>
                    <div class="package-body">
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> 4 Starters</li>
                            <li><i class="fas fa-check"></i> 5 Main Courses</li>
                            <li><i class="fas fa-check"></i> 3 Rice Dishes</li>
                            <li><i class="fas fa-check"></i> Naan & Roti</li>
                            <li><i class="fas fa-check"></i> 3 Desserts</li>
                            <li><i class="fas fa-check"></i> Welcome Drink</li>
                            <li><i class="fas fa-check"></i> Premium Decor</li>
                            <li><i class="fas fa-check"></i> Basic Lighting</li>
                        </ul>
                        <a href="booking.php?package=gold" class="btn btn-package btn-package-gold">Select Package</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="package-card">
                    <div class="package-header">
                        <h3 class="package-name">Platinum Package</h3>
                        <div class="package-price">Rs. 2,500<span>/person</span></div>
                    </div>
                    <div class="package-body">
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> 6 Starters (Live)</li>
                            <li><i class="fas fa-check"></i> 7 Main Courses</li>
                            <li><i class="fas fa-check"></i> 4 Rice Dishes</li>
                            <li><i class="fas fa-check"></i> Assorted Breads</li>
                            <li><i class="fas fa-check"></i> 4 Desserts (Live)</li>
                            <li><i class="fas fa-check"></i> Premium Beverages</li>
                            <li><i class="fas fa-check"></i> Luxury Decor</li>
                            <li><i class="fas fa-check"></i> Valet Parking</li>
                        </ul>
                        <a href="booking.php?package=platinum" class="btn btn-package btn-package-outline">Select Package</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="section section-bg" id="gallery">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Our Event Gallery</h2>
            <p class="section-subtitle">
                Browse through our collection of memorable events hosted at White Palace.
            </p>
        </div>
        
        <div class="gallery-filter" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="wedding">Wedding</button>
            <button class="filter-btn" data-filter="corporate">Corporate</button>
            <button class="filter-btn" data-filter="birthday">Birthday</button>
        </div>
        
        <div class="row">
            <?php foreach ($gallery as $index => $item): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="gallery-item" data-category="<?php echo $item['category']; ?>">
                    <a href="<?php echo $item['image_path']; ?>" data-lightbox="gallery" data-title="<?php echo htmlspecialchars($item['title']); ?>">
                        <img src="<?php echo $item['image_path']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <div class="gallery-overlay">
                            <h4 class="gallery-title"><?php echo htmlspecialchars($item['title']); ?></h4>
                            <span class="gallery-category"><?php echo ucfirst($item['category']); ?></span>
                        </div>
                        <div class="gallery-zoom">
                            <i class="fas fa-expand"></i>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="gallery.php" class="btn-primary-gold">
                <i class="fas fa-images"></i> View Full Gallery
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">
                Hear from our satisfied clients about their experience with White Palace Events.
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($testimonials as $index => $testimonial): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star<?php echo $i > $testimonial['rating'] ? '-o' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['review']); ?>"</p>
                    <div class="testimonial-author">
                        <img src="<?php echo $testimonial['client_photo'] ?? 'images/avatar-placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>" 
                             class="testimonial-avatar">
                        <div class="testimonial-info">
                            <h5><?php echo htmlspecialchars($testimonial['client_name']); ?></h5>
                            <span><?php echo htmlspecialchars($testimonial['event_type']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">Ready to Plan Your Event?</h2>
            <p class="cta-text">
                Contact us today to discuss your requirements and let us help you create an unforgettable experience.
            </p>
            <div class="hero-buttons">
                <a href="booking.php" class="btn-primary-gold">
                    <i class="fas fa-calendar-check"></i> Book Now
                </a>
                <a href="contact.php" class="btn-outline-light">
                    <i class="fas fa-phone-alt"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
