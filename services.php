<?php
$pageTitle = 'Services & Menu - White Palace Events';
require_once 'includes/header.php';

// Fetch menu packages
$stmt = $pdo->query("SELECT * FROM menu_packages WHERE is_active = 1 ORDER BY package_type, price_per_person");
$packages = $stmt->fetchAll();

// Fetch menu categories with items
$stmt = $pdo->query("SELECT * FROM menu_categories WHERE is_active = 1 ORDER BY sort_order");
$categories = $stmt->fetchAll();

// Fetch event types
$stmt = $pdo->query("SELECT * FROM event_types WHERE is_active = 1");
$eventTypes = $stmt->fetchAll();
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>Services & Menu</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Services & Menu</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Our Services</span>
            <h2 class="section-title">Complete Event Solutions</h2>
            <p class="section-subtitle">
                From planning to execution, we provide end-to-end event management services tailored to your needs.
            </p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-rings-wedding"></i>
                    </div>
                    <h3>Wedding Events</h3>
                    <p>Complete wedding packages including barat, walima, and mehndi ceremonies with elegant decor and premium catering.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Bridal & Groom Stages</li>
                        <li><i class="fas fa-check"></i> Floral Decorations</li>
                        <li><i class="fas fa-check"></i> Lighting & Sound</li>
                        <li><i class="fas fa-check"></i> Photography Setup</li>
                        <li><i class="fas fa-check"></i> VIP Lounges</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Corporate Events</h3>
                    <p>Professional conference setups, seminars, product launches, and corporate dinners with modern facilities.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Conference Setup</li>
                        <li><i class="fas fa-check"></i> AV Equipment</li>
                        <li><i class="fas fa-check"></i> Projector & Screen</li>
                        <li><i class="fas fa-check"></i> High-Speed WiFi</li>
                        <li><i class="fas fa-check"></i> Tea/Coffee Service</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <h3>Birthday Parties</h3>
                    <p>Memorable birthday celebrations with custom themes, entertainment options, and delicious catering.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Theme Decorations</li>
                        <li><i class="fas fa-check"></i> Balloon Arrangements</li>
                        <li><i class="fas fa-check"></i> Cake Table Setup</li>
                        <li><i class="fas fa-check"></i> Entertainment</li>
                        <li><i class="fas fa-check"></i> Return Gifts</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>Mehndi Ceremonies</h3>
                    <p>Vibrant mehndi events with colorful decor, traditional seating, and lively entertainment arrangements.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Colorful Draping</li>
                        <li><i class="fas fa-check"></i> Traditional Seating</li>
                        <li><i class="fas fa-check"></i> Stage for Performances</li>
                        <li><i class="fas fa-check"></i> Photo Booth</li>
                        <li><i class="fas fa-check"></i> Special Lighting</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Catering Services</h3>
                    <p>Exquisite menu options from Silver to Platinum packages with live cooking stations and premium ingredients.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Multi-Cuisine Options</li>
                        <li><i class="fas fa-check"></i> Live Cooking Stations</li>
                        <li><i class="fas fa-check"></i> Custom Menu Design</li>
                        <li><i class="fas fa-check"></i> Professional Staff</li>
                        <li><i class="fas fa-check"></i> Quality Ingredients</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                <div class="service-detail-card">
                    <div class="service-icon-large">
                        <i class="fas fa-music"></i>
                    </div>
                    <h3>Entertainment</h3>
                    <p>Complete audio-visual solutions, DJ services, live performances, and entertainment arrangements.</p>
                    <ul class="service-list">
                        <li><i class="fas fa-check"></i> Sound Systems</li>
                        <li><i class="fas fa-check"></i> DJ Services</li>
                        <li><i class="fas fa-check"></i> Live Performances</li>
                        <li><i class="fas fa-check"></i> LED Screens</li>
                        <li><i class="fas fa-check"></i> Special Effects</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Packages -->
<section class="section section-bg" id="menu">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Catering</span>
            <h2 class="section-title">Menu Packages</h2>
            <p class="section-subtitle">
                Choose from our carefully curated menu packages designed to delight your guests.
            </p>
        </div>
        
        <!-- Package Tabs -->
        <div class="package-tabs" data-aos="fade-up">
            <button class="package-tab active" data-target="wedding-packages">
                <i class="fas fa-rings-wedding"></i> Wedding
            </button>
            <button class="package-tab" data-target="corporate-packages">
                <i class="fas fa-briefcase"></i> Corporate
            </button>
            <button class="package-tab" data-target="social-packages">
                <i class="fas fa-glass-cheers"></i> Social
            </button>
        </div>
        
        <!-- Wedding Packages -->
        <div class="package-content active" id="wedding-packages">
            <div class="row">
                <?php 
                $weddingPackages = array_filter($packages, fn($p) => in_array($p['package_type'], ['silver', 'gold', 'platinum']));
                foreach ($weddingPackages as $index => $package): 
                    $isFeatured = $package['package_type'] === 'gold';
                    $items = json_decode($package['items'], true) ?? [];
                    $includes = explode("\n", $package['includes'] ?? '');
                ?>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="menu-package-card <?php echo $isFeatured ? 'featured' : ''; ?>">
                        <?php if ($isFeatured): ?>
                        <div class="package-badge">Most Popular</div>
                        <?php endif; ?>
                        <div class="package-header" style="background: <?php 
                            echo $package['package_type'] === 'silver' ? '#95a5a6' : 
                                 ($package['package_type'] === 'gold' ? '#f39c12' : '#8e44ad'); 
                        ?>">
                            <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                            <div class="package-price"><?php echo formatCurrency($package['price_per_person']); ?><span>/person</span></div>
                            <small>Min <?php echo $package['min_guests']; ?> guests</small>
                        </div>
                        <div class="package-body">
                            <p class="package-desc"><?php echo htmlspecialchars($package['description']); ?></p>
                            
                            <h5><i class="fas fa-utensils"></i> Menu Items</h5>
                            <ul class="menu-items-list">
                                <?php foreach ($items as $item): ?>
                                <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <h5><i class="fas fa-star"></i> Includes</h5>
                            <div class="includes-tags">
                                <?php foreach ($includes as $include): ?>
                                <?php if (trim($include)): ?>
                                <span class="include-tag"><?php echo htmlspecialchars(trim($include)); ?></span>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            
                            <a href="booking.php?package=<?php echo $package['package_type']; ?>" class="btn btn-package-select">
                                Select Package
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Corporate Packages -->
        <div class="package-content" id="corporate-packages">
            <div class="row">
                <?php 
                $corporatePackages = array_filter($packages, fn($p) => $p['package_type'] === 'corporate');
                foreach ($corporatePackages as $index => $package): 
                    $items = json_decode($package['items'], true) ?? [];
                    $includes = explode("\n", $package['includes'] ?? '');
                ?>
                <div class="col-lg-6 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="menu-package-card">
                        <div class="package-header" style="background: #2c3e50;">
                            <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                            <div class="package-price"><?php echo formatCurrency($package['price_per_person']); ?><span>/person</span></div>
                            <small>Min <?php echo $package['min_guests']; ?> guests</small>
                        </div>
                        <div class="package-body">
                            <p class="package-desc"><?php echo htmlspecialchars($package['description']); ?></p>
                            
                            <h5><i class="fas fa-utensils"></i> Menu Items</h5>
                            <ul class="menu-items-list">
                                <?php foreach ($items as $item): ?>
                                <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <h5><i class="fas fa-star"></i> Includes</h5>
                            <div class="includes-tags">
                                <?php foreach ($includes as $include): ?>
                                <?php if (trim($include)): ?>
                                <span class="include-tag"><?php echo htmlspecialchars(trim($include)); ?></span>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            
                            <a href="booking.php?package=corporate" class="btn btn-package-select">
                                Select Package
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Social Packages -->
        <div class="package-content" id="social-packages">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="fade-up">
                    <div class="social-packages-info">
                        <i class="fas fa-glass-cheers"></i>
                        <h3>Custom Social Event Packages</h3>
                        <p>For birthday parties, family gatherings, and social events, we offer customizable packages tailored to your specific needs and budget.</p>
                        <ul class="social-features">
                            <li><i class="fas fa-check"></i> Flexible menu options</li>
                            <li><i class="fas fa-check"></i> Theme-based decorations</li>
                            <li><i class="fas fa-check"></i> Entertainment arrangements</li>
                            <li><i class="fas fa-check"></i> Photography services</li>
                        </ul>
                        <a href="contact.php" class="btn-primary-gold">
                            <i class="fas fa-phone-alt"></i> Contact for Custom Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Price Calculator -->
<section class="section" id="calculator">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="calculator-card" data-aos="fade-up">
                    <div class="calculator-header">
                        <i class="fas fa-calculator"></i>
                        <h3>Event Price Calculator</h3>
                        <p>Get an instant estimate for your event</p>
                    </div>
                    <div class="calculator-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="calcPackage" class="form-label">Select Package</label>
                                <select class="form-select" id="calcPackage">
                                    <option value="" data-price="0">Choose a package...</option>
                                    <?php foreach ($packages as $package): ?>
                                    <option value="<?php echo $package['id']; ?>" data-price="<?php echo $package['price_per_person']; ?>">
                                        <?php echo htmlspecialchars($package['name']); ?> - <?php echo formatCurrency($package['price_per_person']); ?>/person
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="calcGuests" class="form-label">Number of Guests</label>
                                <input type="number" class="form-control" id="calcGuests" min="50" max="1600" placeholder="Enter guest count">
                            </div>
                        </div>
                        <div class="calculator-result">
                            <div class="result-row">
                                <span>Package Cost:</span>
                                <span id="calcPackageCost">Rs. 0</span>
                            </div>
                            <div class="result-row">
                                <span>Service Charges (10%):</span>
                                <span id="calcServiceCharges">Rs. 0</span>
                            </div>
                            <div class="result-row total">
                                <span>Estimated Total:</span>
                                <span id="calcTotal">Rs. 0</span>
                            </div>
                        </div>
                        <a href="booking.php" class="btn btn-gold w-100 mt-3">
                            <i class="fas fa-calendar-check"></i> Proceed to Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Types -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Events We Host</span>
            <h2 class="section-title">Types of Events</h2>
            <p class="section-subtitle">
                We specialize in hosting a wide variety of events with customized solutions.
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($eventTypes as $index => $eventType): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                <div class="event-type-card">
                    <div class="event-icon">
                        <i class="fas <?php echo $eventType['icon'] ?? 'fa-calendar'; ?>"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($eventType['name']); ?></h4>
                    <p><?php echo htmlspecialchars($eventType['description']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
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

.service-detail-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 40px 30px;
    box-shadow: var(--shadow-md);
    height: 100%;
    transition: var(--transition-normal);
}

.service-detail-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.service-icon-large {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    font-size: 2rem;
    color: var(--white);
}

.service-detail-card h3 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
}

.service-detail-card > p {
    color: var(--gray-600);
    margin-bottom: 20px;
}

.service-list {
    list-style: none;
    padding: 0;
}

.service-list li {
    padding: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid var(--gray-200);
}

.service-list li:last-child {
    border-bottom: none;
}

.service-list i {
    color: var(--primary-gold);
}

.package-tabs {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.package-tab {
    background: var(--white);
    border: 2px solid var(--gray-300);
    padding: 15px 30px;
    border-radius: 30px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition-normal);
    display: flex;
    align-items: center;
    gap: 10px;
}

.package-tab:hover,
.package-tab.active {
    background: var(--primary-gold);
    border-color: var(--primary-gold);
    color: var(--white);
}

.package-content {
    display: none;
}

.package-content.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.menu-package-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition-normal);
    height: 100%;
    position: relative;
}

.menu-package-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.menu-package-card.featured {
    border: 2px solid var(--primary-gold);
    transform: scale(1.02);
}

.menu-package-card.featured:hover {
    transform: scale(1.02) translateY(-5px);
}

.package-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: var(--primary-gold);
    color: var(--navy-blue);
    padding: 8px 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border-bottom-left-radius: var(--border-radius-md);
    z-index: 1;
}

.package-header {
    color: var(--white);
    padding: 30px;
    text-align: center;
}

.package-header h3 {
    font-family: var(--font-heading);
    margin-bottom: 10px;
    color: var(--white);
}

.package-price {
    font-size: 2rem;
    font-weight: 700;
}

.package-price span {
    font-size: 1rem;
    font-weight: 400;
    opacity: 0.9;
}

.package-body {
    padding: 30px;
}

.package-desc {
    color: var(--gray-600);
    margin-bottom: 20px;
}

.package-body h5 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.package-body h5 i {
    color: var(--primary-gold);
}

.menu-items-list {
    list-style: none;
    padding: 0;
    margin-bottom: 20px;
}

.menu-items-list li {
    padding: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid var(--gray-200);
}

.menu-items-list i {
    color: var(--success);
}

.includes-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}

.include-tag {
    background: var(--cream);
    color: var(--brown);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.btn-package-select {
    width: 100%;
    background: var(--navy-blue);
    color: var(--white);
    padding: 12px;
    border-radius: var(--border-radius-md);
    font-weight: 600;
    transition: var(--transition-normal);
}

.btn-package-select:hover {
    background: var(--primary-gold);
    color: var(--navy-blue);
}

.social-packages-info {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 50px;
    box-shadow: var(--shadow-md);
}

.social-packages-info > i {
    font-size: 4rem;
    color: var(--primary-gold);
    margin-bottom: 20px;
}

.social-packages-info h3 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
}

.social-packages-info > p {
    color: var(--gray-600);
    margin-bottom: 25px;
}

.social-features {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-bottom: 30px;
}

.social-features li {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--cream);
    padding: 10px 20px;
    border-radius: 30px;
}

.social-features i {
    color: var(--primary-gold);
}

.calculator-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.calculator-header {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
    color: var(--white);
    padding: 40px;
    text-align: center;
}

.calculator-header i {
    font-size: 3rem;
    color: var(--primary-gold);
    margin-bottom: 15px;
}

.calculator-header h3 {
    font-family: var(--font-heading);
    color: var(--white);
    margin-bottom: 10px;
}

.calculator-body {
    padding: 40px;
}

.calculator-result {
    background: var(--cream);
    border-radius: var(--border-radius-md);
    padding: 20px;
    margin-top: 20px;
}

.result-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px dashed var(--gray-300);
}

.result-row:last-child {
    border-bottom: none;
}

.result-row.total {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--navy-blue);
    margin-top: 10px;
    padding-top: 15px;
    border-top: 2px solid var(--primary-gold);
}

.event-type-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 30px 20px;
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: var(--transition-normal);
    height: 100%;
}

.event-type-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.event-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.5rem;
    color: var(--white);
}

.event-type-card h4 {
    font-family: var(--font-heading);
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.event-type-card p {
    font-size: 0.9rem;
    color: var(--gray-600);
    margin: 0;
}
</style>

<script>
// Package Tabs
document.querySelectorAll('.package-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        
        document.querySelectorAll('.package-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        document.querySelectorAll('.package-content').forEach(c => c.classList.remove('active'));
        document.getElementById(target).classList.add('active');
    });
});

// Price Calculator
const calcPackage = document.getElementById('calcPackage');
const calcGuests = document.getElementById('calcGuests');
const calcPackageCost = document.getElementById('calcPackageCost');
const calcServiceCharges = document.getElementById('calcServiceCharges');
const calcTotal = document.getElementById('calcTotal');

function calculateTotal() {
    const packageOption = calcPackage.options[calcPackage.selectedIndex];
    const pricePerPerson = parseFloat(packageOption?.getAttribute('data-price')) || 0;
    const guests = parseInt(calcGuests.value) || 0;
    
    if (pricePerPerson > 0 && guests > 0) {
        const packageCost = pricePerPerson * guests;
        const serviceCharges = packageCost * 0.10;
        const total = packageCost + serviceCharges;
        
        calcPackageCost.textContent = 'Rs. ' + packageCost.toLocaleString();
        calcServiceCharges.textContent = 'Rs. ' + serviceCharges.toLocaleString();
        calcTotal.textContent = 'Rs. ' + total.toLocaleString();
    } else {
        calcPackageCost.textContent = 'Rs. 0';
        calcServiceCharges.textContent = 'Rs. 0';
        calcTotal.textContent = 'Rs. 0';
    }
}

if (calcPackage) calcPackage.addEventListener('change', calculateTotal);
if (calcGuests) calcGuests.addEventListener('input', calculateTotal);
</script>

<?php require_once 'includes/footer.php'; ?>
