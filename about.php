<?php
$pageTitle = 'About Us - White Palace Events';
require_once 'includes/header.php';

// Fetch team members
$stmt = $pdo->query("SELECT * FROM team WHERE is_active = 1 ORDER BY sort_order");
$teamMembers = $stmt->fetchAll();
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>About Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-images">
                    <div class="about-main-image">
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=800" alt="White Palace Events" class="img-fluid rounded">
                    </div>
                    <div class="about-experience-badge">
                        <span class="exp-number">15+</span>
                        <span class="exp-text">Years of<br>Excellence</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="about-content">
                    <span class="section-label">About White Palace</span>
                    <h2 class="section-title text-start">Creating Unforgettable Moments Since 2009</h2>
                    <p class="about-text">
                        White Palace Events has been Karachi's premier destination for weddings, corporate events, and celebrations for over 15 years. Our commitment to excellence and attention to detail has made us the preferred choice for those seeking a truly memorable event experience.
                    </p>
                    <p class="about-text">
                        With three magnificent halls capable of accommodating up to 1,600 guests, state-of-the-art facilities, and a dedicated team of event professionals, we transform your vision into reality. From intimate gatherings to grand celebrations, every event at White Palace is crafted with passion and precision.
                    </p>
                    
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>3 Premium Halls</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>1,600+ Capacity</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert Event Team</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Premium Catering</span>
                        </div>
                    </div>
                    
                    <a href="halls.php" class="btn-primary-gold mt-4">
                        <i class="fas fa-building"></i> Explore Our Halls
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section section-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-up">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        To create extraordinary event experiences that exceed our clients' expectations through innovative design, impeccable service, and unwavering attention to detail. We strive to make every celebration at White Palace a cherished memory that lasts a lifetime.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="mission-card">
                    <div class="mission-icon vision">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        To be recognized as Pakistan's leading event venue, setting new standards in hospitality and event management. We envision White Palace as the first choice for discerning clients who seek nothing but the best for their special occasions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-box">
                    <i class="fas fa-calendar-check"></i>
                    <span class="stat-number counter" data-target="500">0</span>
                    <span class="stat-label">Events Hosted</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-box">
                    <i class="fas fa-users"></i>
                    <span class="stat-number counter" data-target="50000">0</span>
                    <span class="stat-label">Happy Guests</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-box">
                    <i class="fas fa-smile"></i>
                    <span class="stat-number counter" data-target="98">0</span>
                    <span class="stat-label">% Satisfaction</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-box">
                    <i class="fas fa-award"></i>
                    <span class="stat-number counter" data-target="15">0</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section section-bg" id="team">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Our Team</span>
            <h2 class="section-title">Meet The Experts</h2>
            <p class="section-subtitle">
                Our dedicated team of professionals is committed to making your event a grand success.
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($teamMembers as $index => $member): ?>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="team-card <?php echo $member['is_featured'] ? 'featured' : ''; ?>">
                    <div class="team-image">
                        <img src="<?php echo $member['photo'] ?? 'images/team-placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($member['name']); ?>">
                        <div class="team-social">
                            <?php if ($member['email']): ?>
                            <a href="mailto:<?php echo $member['email']; ?>"><i class="fas fa-envelope"></i></a>
                            <?php endif; ?>
                            <?php if ($member['phone']): ?>
                            <a href="tel:<?php echo $member['phone']; ?>"><i class="fas fa-phone"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="team-info">
                        <h4><?php echo htmlspecialchars($member['name']); ?></h4>
                        <span class="team-designation"><?php echo htmlspecialchars($member['designation']); ?></span>
                        <?php if ($member['bio']): ?>
                        <p class="team-bio"><?php echo htmlspecialchars($member['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Developer Section -->
<section class="section" id="developer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <div class="developer-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600" alt="Anees Abbasi - Computer Scientist" class="img-fluid rounded">
                    <div class="developer-badge">
                        <i class="fas fa-code"></i>
                        <span>Full Stack Developer</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="developer-content">
                    <span class="section-label">Development Team</span>
                    <h2 class="section-title text-start">Meet The Developer</h2>
                    <h3 class="developer-name">Anees Abbasi</h3>
                    <span class="developer-title">Computer Scientist & Full Stack Developer</span>
                    
                    <p class="developer-bio">
                        Anees Abbasi is a skilled Computer Scientist and full-stack developer responsible for the digital transformation of White Palace Events. With expertise in modern web technologies, he has created a seamless online experience for our clients.
                    </p>
                    
                    <div class="developer-skills">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">Bootstrap</span>
                        <span class="skill-tag">HTML/CSS</span>
                        <span class="skill-tag">AJAX</span>
                    </div>
                    
                    <div class="developer-contact">
                        <a href="mailto:anees@whitepalace.com" class="btn btn-outline-primary">
                            <i class="fas fa-envelope"></i> anees@whitepalace.com
                        </a>
                        <a href="tel:+923007654321" class="btn btn-outline-primary">
                            <i class="fas fa-phone"></i> +92 300 7654321
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section section-navy">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label" style="background: rgba(255,255,255,0.1); color: var(--primary-gold);">Why Us</span>
            <h2 class="section-title text-white">Why Choose White Palace?</h2>
            <p class="section-subtitle text-white-50">
                Discover what makes us the preferred choice for events in Karachi.
            </p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="why-us-card">
                    <i class="fas fa-gem"></i>
                    <h4>Premium Facilities</h4>
                    <p>State-of-the-art halls with modern amenities and elegant interiors designed for grand celebrations.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="why-us-card">
                    <i class="fas fa-utensils"></i>
                    <h4>Exquisite Catering</h4>
                    <p>Multi-cuisine menu options with live cooking stations and premium quality ingredients.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="why-us-card">
                    <i class="fas fa-users-cog"></i>
                    <h4>Expert Team</h4>
                    <p>Professional event planners and staff dedicated to making your event flawless.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="why-us-card">
                    <i class="fas fa-parking"></i>
                    <h4>Ample Parking</h4>
                    <p>Spacious parking facilities accommodating up to 200 vehicles with valet service available.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                <div class="why-us-card">
                    <i class="fas fa-paint-brush"></i>
                    <h4>Custom Decor</h4>
                    <p>Personalized decoration services to match your theme and create the perfect ambiance.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                <div class="why-us-card">
                    <i class="fas fa-headset"></i>
                    <h4>24/7 Support</h4>
                    <p>Round-the-clock customer support to assist you at every step of your event planning.</p>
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

.about-images {
    position: relative;
}

.about-main-image img {
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-lg);
}

.about-experience-badge {
    position: absolute;
    bottom: -20px;
    right: -20px;
    background: var(--primary-gold);
    color: var(--navy-blue);
    padding: 25px 35px;
    border-radius: var(--border-radius-lg);
    text-align: center;
    box-shadow: var(--shadow-lg);
}

.exp-number {
    display: block;
    font-size: 3rem;
    font-weight: 700;
    line-height: 1;
}

.exp-text {
    font-size: 0.9rem;
    font-weight: 600;
}

.about-content {
    padding-left: 30px;
}

.about-text {
    color: var(--gray-600);
    line-height: 1.8;
    margin-bottom: 20px;
}

.about-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin: 25px 0;
}

.about-feature {
    display: flex;
    align-items: center;
    gap: 10px;
}

.about-feature i {
    color: var(--primary-gold);
    font-size: 1.2rem;
}

.about-feature span {
    font-weight: 500;
}

.mission-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 40px;
    box-shadow: var(--shadow-md);
    height: 100%;
    text-align: center;
    transition: var(--transition-normal);
}

.mission-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.mission-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 2rem;
    color: var(--white);
}

.mission-icon.vision {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
}

.mission-card h3 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
}

.mission-card p {
    color: var(--gray-600);
    line-height: 1.8;
    margin: 0;
}

.stats-section {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
}

.stat-box {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: var(--border-radius-lg);
    padding: 40px 20px;
    text-align: center;
    color: var(--white);
    transition: var(--transition-normal);
}

.stat-box:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-5px);
}

.stat-box i {
    font-size: 2.5rem;
    color: var(--primary-gold);
    margin-bottom: 15px;
}

.stat-box .stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-box .stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
}

.team-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition-normal);
}

.team-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.team-card.featured {
    border: 2px solid var(--primary-gold);
}

.team-image {
    position: relative;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    transition: var(--transition-slow);
}

.team-card:hover .team-image img {
    transform: scale(1.1);
}

.team-social {
    position: absolute;
    bottom: -50px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 15px;
    background: linear-gradient(to top, rgba(10, 36, 99, 0.9), transparent);
    transition: var(--transition-normal);
}

.team-card:hover .team-social {
    bottom: 0;
}

.team-social a {
    width: 40px;
    height: 40px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy-blue);
    transition: var(--transition-normal);
}

.team-social a:hover {
    background: var(--primary-gold);
    color: var(--navy-blue);
}

.team-info {
    padding: 25px;
    text-align: center;
}

.team-info h4 {
    font-family: var(--font-heading);
    margin-bottom: 5px;
}

.team-designation {
    display: block;
    color: var(--primary-gold);
    font-weight: 500;
    margin-bottom: 10px;
}

.team-bio {
    color: var(--gray-600);
    font-size: 0.9rem;
    margin: 0;
}

.developer-image {
    position: relative;
}

.developer-image img {
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-lg);
}

.developer-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: var(--navy-blue);
    color: var(--white);
    padding: 15px 25px;
    border-radius: var(--border-radius-md);
    display: flex;
    align-items: center;
    gap: 10px;
}

.developer-badge i {
    color: var(--primary-gold);
    font-size: 1.5rem;
}

.developer-content {
    padding-right: 30px;
}

.developer-name {
    font-family: var(--font-heading);
    font-size: 2rem;
    color: var(--navy-blue);
    margin-bottom: 5px;
}

.developer-title {
    display: block;
    color: var(--primary-gold);
    font-weight: 600;
    margin-bottom: 20px;
}

.developer-bio {
    color: var(--gray-600);
    line-height: 1.8;
    margin-bottom: 20px;
}

.developer-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.skill-tag {
    background: var(--cream);
    color: var(--brown);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.developer-contact {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.why-us-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: var(--border-radius-lg);
    padding: 35px 25px;
    text-align: center;
    color: var(--white);
    transition: var(--transition-normal);
    height: 100%;
}

.why-us-card:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-5px);
}

.why-us-card i {
    font-size: 2.5rem;
    color: var(--primary-gold);
    margin-bottom: 20px;
}

.why-us-card h4 {
    font-family: var(--font-heading);
    margin-bottom: 15px;
    color: var(--white);
}

.why-us-card p {
    opacity: 0.9;
    margin: 0;
}

.text-white-50 {
    color: rgba(255,255,255,0.7) !important;
}
</style>

<?php require_once 'includes/footer.php'; ?>
