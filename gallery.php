<?php
$pageTitle = 'Gallery - White Palace Events';
require_once 'includes/header.php';

// Fetch all gallery images
$stmt = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY is_featured DESC, sort_order, created_at DESC");
$gallery = $stmt->fetchAll();

// Get unique categories
$categories = array_unique(array_column($gallery, 'category'));
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>Our Gallery</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Memorable Moments</h2>
            <p class="section-subtitle">
                Browse through our collection of beautiful events hosted at White Palace.
            </p>
        </div>
        
        <!-- Gallery Filter -->
        <div class="gallery-filter" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">All Events</button>
            <?php foreach ($categories as $category): ?>
            <button class="filter-btn" data-filter="<?php echo $category; ?>">
                <?php echo ucfirst($category); ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Gallery Grid -->
        <div class="row gallery-grid">
            <?php foreach ($gallery as $index => $item): ?>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>" data-category="<?php echo $item['category']; ?>">
                <div class="gallery-item">
                    <a href="<?php echo $item['image_path']; ?>" 
                       data-lightbox="whitepalace-gallery" 
                       data-title="<?php echo htmlspecialchars($item['title'] ?? ''); ?> - <?php echo ucfirst($item['category']); ?>">
                        <img src="<?php echo $item['image_path']; ?>" 
                             alt="<?php echo htmlspecialchars($item['title'] ?? 'White Palace Event'); ?>" 
                             loading="lazy">
                        <div class="gallery-overlay">
                            <div class="gallery-content">
                                <span class="gallery-category"><?php echo ucfirst($item['category']); ?></span>
                                <h4 class="gallery-title"><?php echo htmlspecialchars($item['title'] ?? 'White Palace Event'); ?></h4>
                                <?php if ($item['description']): ?>
                                <p class="gallery-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="gallery-zoom">
                                <i class="fas fa-expand-alt"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($gallery)): ?>
        <div class="text-center py-5" data-aos="fade-up">
            <i class="fas fa-images fa-4x text-muted mb-3"></i>
            <h4>No images yet</h4>
            <p class="text-muted">Check back soon for our event gallery!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Video Section -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Videos</span>
            <h2 class="section-title">Event Highlights</h2>
            <p class="section-subtitle">
                Watch highlights from our spectacular events.
            </p>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <div class="video-container">
                    <div class="video-placeholder">
                        <i class="fas fa-play-circle"></i>
                        <p>Event highlight videos coming soon!</p>
                        <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank" class="btn btn-gold">
                            <i class="fab fa-youtube"></i> Visit Our YouTube Channel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Client Testimonials -->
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
            <?php
            $stmt = $pdo->query("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6");
            $testimonials = $stmt->fetchAll();
            foreach ($testimonials as $index => $testimonial):
            ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="testimonial-card-modern">
                    <div class="testimonial-header">
                        <img src="<?php echo $testimonial['client_photo'] ?? 'images/avatar-placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>" 
                             class="testimonial-avatar">
                        <div class="testimonial-meta">
                            <h5><?php echo htmlspecialchars($testimonial['client_name']); ?></h5>
                            <span><?php echo htmlspecialchars($testimonial['event_type']); ?></span>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star<?php echo $i > $testimonial['rating'] ? '-o' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['review']); ?>"</p>
                    <div class="testimonial-date">
                        <i class="far fa-calendar-alt"></i> 
                        <?php echo date('F Y', strtotime($testimonial['event_date'] ?? $testimonial['created_at'])); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($testimonials)): ?>
        <div class="text-center py-5" data-aos="fade-up">
            <i class="fas fa-comments fa-4x text-muted mb-3"></i>
            <h4>No testimonials yet</h4>
            <p class="text-muted">Be the first to share your experience!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Share Your Experience -->
<section class="section section-navy">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h2 class="text-white mb-3">Share Your Experience</h2>
                <p class="text-white-50 mb-0">
                    Had an event at White Palace? We'd love to hear about your experience. 
                    Share your feedback and photos with us!
                </p>
            </div>
            <div class="col-lg-4 text-lg-end" data-aos="fade-left">
                <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I would like to share my feedback about my event at White Palace.'); ?>" 
                   class="btn btn-gold btn-lg" target="_blank">
                    <i class="fab fa-whatsapp"></i> Share Feedback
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

.gallery-filter {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.filter-btn {
    background: var(--white);
    border: 2px solid var(--gray-300);
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition-normal);
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-gold);
    border-color: var(--primary-gold);
    color: var(--white);
}

.gallery-item-wrapper {
    margin-bottom: 24px;
}

.gallery-item {
    position: relative;
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.gallery-item img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    transition: var(--transition-slow);
}

.gallery-item:hover img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(10, 36, 99, 0.95) 0%, rgba(10, 36, 99, 0.5) 50%, transparent 100%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 25px;
    opacity: 0;
    transition: var(--transition-normal);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-content {
    transform: translateY(20px);
    transition: var(--transition-normal);
}

.gallery-item:hover .gallery-content {
    transform: translateY(0);
}

.gallery-category {
    display: inline-block;
    background: var(--primary-gold);
    color: var(--navy-blue);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.gallery-title {
    color: var(--white);
    font-family: var(--font-heading);
    margin-bottom: 5px;
}

.gallery-desc {
    color: var(--gray-300);
    font-size: 0.9rem;
    margin: 0;
}

.gallery-zoom {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 45px;
    height: 45px;
    background: var(--primary-gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.2rem;
    transform: scale(0);
    transition: var(--transition-normal);
}

.gallery-item:hover .gallery-zoom {
    transform: scale(1);
}

.video-container {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.video-placeholder {
    aspect-ratio: 16/9;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
    color: var(--white);
    text-align: center;
    padding: 40px;
}

.video-placeholder i {
    font-size: 5rem;
    color: var(--primary-gold);
    margin-bottom: 20px;
}

.video-placeholder p {
    font-size: 1.2rem;
    margin-bottom: 20px;
}

.testimonial-card-modern {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 30px;
    box-shadow: var(--shadow-md);
    height: 100%;
    transition: var(--transition-normal);
}

.testimonial-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.testimonial-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.testimonial-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-gold);
}

.testimonial-meta h5 {
    font-family: var(--font-heading);
    margin-bottom: 3px;
}

.testimonial-meta span {
    color: var(--gray-500);
    font-size: 0.9rem;
}

.testimonial-rating {
    margin-bottom: 15px;
}

.testimonial-rating i {
    color: var(--primary-gold);
}

.testimonial-text {
    color: var(--gray-600);
    font-style: italic;
    line-height: 1.8;
    margin-bottom: 15px;
}

.testimonial-date {
    color: var(--gray-400);
    font-size: 0.85rem;
}

.testimonial-date i {
    margin-right: 5px;
}

.section-navy {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
}

.text-white-50 {
    color: rgba(255,255,255,0.7) !important;
}
</style>

<?php require_once 'includes/footer.php'; ?>
