<?php
$pageTitle = 'Our Halls - White Palace Events';
require_once 'includes/header.php';

// Fetch all halls
$stmt = $pdo->query("SELECT * FROM halls WHERE is_active = 1 ORDER BY sort_order");
$halls = $stmt->fetchAll();
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>Our Halls</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Our Halls</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Halls Overview -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Our Venues</span>
            <h2 class="section-title">Choose Your Perfect Hall</h2>
            <p class="section-subtitle">
                Three magnificent halls designed to accommodate events of all sizes. Each hall is equipped with modern amenities and can be customized to match your vision.
            </p>
        </div>
        
        <!-- Capacity Overview -->
        <div class="capacity-overview" data-aos="fade-up">
            <div class="row">
                <div class="col-md-4">
                    <div class="capacity-card">
                        <i class="fas fa-building"></i>
                        <h4>Ground Floor Hall</h4>
                        <span class="capacity-number">500</span>
                        <span class="capacity-label">Guests</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="capacity-card">
                        <i class="fas fa-hotel"></i>
                        <h4>First Floor Hall</h4>
                        <span class="capacity-number">600</span>
                        <span class="capacity-label">Guests</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="capacity-card">
                        <i class="fas fa-campground"></i>
                        <h4>Royal Marquee</h4>
                        <span class="capacity-number">500</span>
                        <span class="capacity-label">Guests</span>
                    </div>
                </div>
            </div>
            <div class="total-capacity" data-aos="fade-up" data-aos-delay="200">
                <span>Combined Capacity: <strong>1,600+ Guests</strong></span>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Hall Sections -->
<?php foreach ($halls as $index => $hall): 
    $features = json_decode($hall['features'], true) ?? [];
    $amenities = json_decode($hall['amenities'], true) ?? [];
    $images = json_decode($hall['images'], true) ?? [];
    $isEven = $index % 2 === 0;
?>
<section class="section hall-detail-section <?php echo $isEven ? 'section-bg' : ''; ?>" id="<?php echo $hall['slug']; ?>">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 <?php echo $isEven ? '' : 'order-lg-2'; ?>" data-aos="fade-<?php echo $isEven ? 'right' : 'left'; ?>">
                <div class="hall-gallery">
                    <div class="hall-main-image">
                        <img src="<?php echo $images[0] ?? 'images/hall-placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($hall['name']); ?>" 
                             class="img-fluid rounded">
                    </div>
                    <?php if (count($images) > 1): ?>
                    <div class="hall-thumbnails">
                        <?php foreach (array_slice($images, 1, 3) as $img): ?>
                        <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($hall['name']); ?>" class="rounded">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 <?php echo $isEven ? '' : 'order-lg-1'; ?>" data-aos="fade-<?php echo $isEven ? 'left' : 'right'; ?>">
                <div class="hall-info">
                    <span class="hall-label">Hall <?php echo $index + 1; ?></span>
                    <h2 class="hall-name"><?php echo htmlspecialchars($hall['name']); ?></h2>
                    <div class="hall-capacity-badge">
                        <i class="fas fa-users"></i> Capacity: <strong><?php echo $hall['capacity']; ?> Guests</strong>
                    </div>
                    <p class="hall-description"><?php echo htmlspecialchars($hall['description']); ?></p>
                    
                    <div class="hall-features-section">
                        <h4><i class="fas fa-star"></i> Key Features</h4>
                        <div class="features-grid">
                            <?php foreach ($features as $feature): ?>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo htmlspecialchars($feature); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="hall-amenities-section">
                        <h4><i class="fas fa-concierge-bell"></i> Amenities</h4>
                        <div class="amenities-list">
                            <?php foreach ($amenities as $amenity): ?>
                            <span class="amenity-tag">
                                <i class="fas fa-check"></i> <?php echo htmlspecialchars($amenity); ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="hall-pricing">
                        <div class="price-box">
                            <span class="price-label">Starting From</span>
                            <span class="price-value"><?php echo formatCurrency($hall['price_per_day']); ?></span>
                            <span class="price-note">per day</span>
                        </div>
                    </div>
                    
                    <div class="hall-actions">
                        <a href="booking.php?hall=<?php echo $hall['slug']; ?>" class="btn-primary-gold">
                            <i class="fas fa-calendar-check"></i> Book This Hall
                        </a>
                        <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I am interested in booking the ' . $hall['name'] . '. Can you provide more details?'); ?>" 
                           class="btn btn-outline-primary" target="_blank">
                            <i class="fab fa-whatsapp"></i> Enquire on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- Comparison Table -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Compare</span>
            <h2 class="section-title">Hall Comparison</h2>
            <p class="section-subtitle">
                Compare our halls to find the perfect venue for your event.
            </p>
        </div>
        
        <div class="table-responsive" data-aos="fade-up">
            <table class="table comparison-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <?php foreach ($halls as $hall): ?>
                        <th><?php echo htmlspecialchars($hall['name']); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><i class="fas fa-users"></i> Capacity</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><strong><?php echo $hall['capacity']; ?></strong> Guests</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-money-bill-wave"></i> Starting Price</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><?php echo formatCurrency($hall['price_per_day']); ?>/day</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-snowflake"></i> Air Conditioning</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><i class="fas fa-check text-success"></i> Yes</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-car"></i> Parking</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><i class="fas fa-check text-success"></i> Available</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-utensils"></i> Kitchen Facility</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><i class="fas fa-check text-success"></i> Yes</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-wheelchair"></i> Wheelchair Access</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><i class="fas fa-check text-success"></i> Yes</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><i class="fas fa-wifi"></i> WiFi</td>
                        <?php foreach ($halls as $hall): ?>
                        <td><i class="fas fa-check text-success"></i> Free</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td>Action</td>
                        <?php foreach ($halls as $hall): ?>
                        <td>
                            <a href="booking.php?hall=<?php echo $hall['slug']; ?>" class="btn btn-sm btn-gold">
                                Book Now
                            </a>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">Can't Decide Which Hall?</h2>
            <p class="cta-text">
                Our event specialists are here to help you choose the perfect venue for your occasion. Contact us for a personalized consultation.
            </p>
            <div class="hero-buttons">
                <a href="contact.php" class="btn-primary-gold">
                    <i class="fas fa-phone-alt"></i> Contact Us
                </a>
                <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I need help choosing the right hall for my event.'); ?>" 
                   class="btn-outline-light" target="_blank">
                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                </a>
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

.breadcrumb-item.active {
    color: var(--primary-gold);
}

.capacity-overview {
    margin-bottom: 50px;
}

.capacity-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 40px 20px;
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: var(--transition-normal);
    margin-bottom: 20px;
}

.capacity-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.capacity-card i {
    font-size: 3rem;
    color: var(--primary-gold);
    margin-bottom: 15px;
}

.capacity-card h4 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
}

.capacity-number {
    display: block;
    font-size: 3rem;
    font-weight: 700;
    color: var(--navy-blue);
    line-height: 1;
}

.capacity-label {
    color: var(--gray-500);
}

.total-capacity {
    text-align: center;
    padding: 20px;
    background: var(--primary-gold);
    color: var(--navy-blue);
    border-radius: var(--border-radius-md);
    font-size: 1.2rem;
}

.total-capacity strong {
    font-size: 1.5rem;
}

.hall-detail-section {
    padding: 80px 0;
}

.hall-gallery {
    position: relative;
}

.hall-main-image {
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    margin-bottom: 15px;
}

.hall-main-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.hall-thumbnails {
    display: flex;
    gap: 10px;
}

.hall-thumbnails img {
    width: calc(33.333% - 7px);
    height: 100px;
    object-fit: cover;
    cursor: pointer;
    transition: var(--transition-normal);
}

.hall-thumbnails img:hover {
    transform: scale(1.05);
}

.hall-info {
    padding: 20px 0;
}

.hall-label {
    display: inline-block;
    background: rgba(212, 175, 55, 0.15);
    color: var(--primary-gold);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.hall-name {
    font-family: var(--font-heading);
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.hall-capacity-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--navy-blue);
    color: var(--white);
    padding: 10px 20px;
    border-radius: 30px;
    margin-bottom: 20px;
}

.hall-capacity-badge i {
    color: var(--primary-gold);
}

.hall-description {
    color: var(--gray-600);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 30px;
}

.hall-features-section,
.hall-amenities-section {
    margin-bottom: 25px;
}

.hall-features-section h4,
.hall-amenities-section h4 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.hall-features-section h4 i,
.hall-amenities-section h4 i {
    color: var(--primary-gold);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.feature-item i {
    color: var(--primary-gold);
}

.amenities-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.amenity-tag {
    background: var(--cream);
    color: var(--brown);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
}

.amenity-tag i {
    color: var(--primary-gold);
}

.hall-pricing {
    margin-bottom: 25px;
}

.price-box {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    color: var(--white);
    padding: 20px 30px;
    border-radius: var(--border-radius-md);
    display: inline-block;
}

.price-label {
    display: block;
    font-size: 0.9rem;
    opacity: 0.9;
}

.price-value {
    display: block;
    font-size: 2rem;
    font-weight: 700;
}

.price-note {
    font-size: 0.85rem;
    opacity: 0.9;
}

.hall-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.comparison-table {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.comparison-table thead {
    background: var(--navy-blue);
    color: var(--white);
}

.comparison-table th,
.comparison-table td {
    padding: 15px 20px;
    vertical-align: middle;
}

.comparison-table tbody tr:hover {
    background: var(--cream);
}

.comparison-table td:first-child {
    font-weight: 600;
    color: var(--navy-blue);
}

.comparison-table td:first-child i {
    color: var(--primary-gold);
    margin-right: 8px;
}
</style>

<?php require_once 'includes/footer.php'; ?>
