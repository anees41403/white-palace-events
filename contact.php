<?php
$pageTitle = 'Contact Us - White Palace Events';
require_once 'includes/header.php';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request. Please try again.');
        redirect('contact.php');
    }
    
    // Sanitize inputs
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($name)) $errors[] = 'Please enter your name';
    if (empty($email)) $errors[] = 'Please enter your email';
    if (empty($message)) $errors[] = 'Please enter your message';
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            
            // Send WhatsApp notification to manager
            $whatsappMessage = "New Contact Form Submission!\n\n" .
                "Name: {$name}\n" .
                "Email: {$email}\n" .
                "Phone: {$phone}\n" .
                "Subject: {$subject}\n" .
                "Message: {$message}";
            
            $whatsappLink = generateWhatsAppLink(WHATSAPP_NUMBER, $whatsappMessage);
            
            setFlashMessage('success', 'Thank you for contacting us! We will get back to you soon.');
            
            echo "<script>window.open('{$whatsappLink}', '_blank');</script>";
            
        } catch (PDOException $e) {
            setFlashMessage('error', 'Error sending message. Please try again.');
            error_log("Contact form error: " . $e->getMessage());
        }
    } else {
        setFlashMessage('error', implode('<br>', $errors));
    }
}

$contactPhone = getSetting('contact_phone', WHATSAPP_NUMBER);
$contactEmail = getSetting('contact_email', 'info@whitepalace.com');
$contactAddress = getSetting('contact_address', 'Main Shahrah-e-Faisal, Karachi, Pakistan');
$googleMapsEmbed = getSetting('google_maps_embed', '');
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content" data-aos="fade-up">
            <h1>Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Contact Info Cards -->
            <div class="col-lg-4">
                <div class="contact-info-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Visit Us</h4>
                    <p><?php echo htmlspecialchars($contactAddress); ?></p>
                    <a href="https://maps.google.com/?q=<?php echo urlencode($contactAddress); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-directions"></i> Get Directions
                    </a>
                </div>
                
                <div class="contact-info-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p>
                        <a href="tel:<?php echo $contactPhone; ?>"><?php echo $contactPhone; ?></a><br>
                        <small>Manager: <?php echo WHATSAPP_MANAGER_NAME; ?></small>
                    </p>
                    <a href="tel:<?php echo $contactPhone; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
                
                <div class="contact-info-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Us</h4>
                    <p>
                        <a href="mailto:<?php echo $contactEmail; ?>"><?php echo $contactEmail; ?></a><br>
                        <small>We reply within 24 hours</small>
                    </p>
                    <a href="mailto:<?php echo $contactEmail; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-paper-plane"></i> Send Email
                    </a>
                </div>
                
                <div class="contact-info-card whatsapp-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="contact-icon whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4>WhatsApp</h4>
                    <p>Chat with us directly for quick responses and instant booking inquiries.</p>
                    <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I would like to inquire about White Palace Events.'); ?>" 
                       class="btn btn-sm btn-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i> Chat Now
                    </a>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-card" data-aos="fade-up">
                    <div class="contact-form-header">
                        <h3><i class="fas fa-paper-plane"></i> Send Us a Message</h3>
                        <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                    </div>
                    
                    <form action="contact.php" method="POST" class="contact-form" data-validate>
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       placeholder="Enter your full name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="your@email.com" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="+92 300 1234567">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select" id="subject" name="subject">
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Booking Request">Booking Request</option>
                                    <option value="Package Information">Package Information</option>
                                    <option value="Feedback">Feedback</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5" 
                                      placeholder="Tell us about your event or inquiry..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Location</span>
            <h2 class="section-title">Find Us on Map</h2>
            <p class="section-subtitle">
                Visit our venue to see our facilities in person and discuss your event requirements.
            </p>
        </div>
        
        <div class="map-container" data-aos="fade-up">
            <?php if ($googleMapsEmbed): ?>
            <iframe src="<?php echo $googleMapsEmbed; ?>" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            <?php else: ?>
            <div class="map-placeholder">
                <i class="fas fa-map-marked-alt"></i>
                <p>Google Maps integration available</p>
                <span><?php echo htmlspecialchars($contactAddress); ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Working Hours -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="working-hours-card">
                    <h3><i class="fas fa-clock"></i> Working Hours</h3>
                    <ul class="hours-list">
                        <li>
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 11:00 PM</span>
                        </li>
                        <li>
                            <span>Saturday</span>
                            <span>10:00 AM - 11:00 PM</span>
                        </li>
                        <li>
                            <span>Sunday</span>
                            <span>10:00 AM - 10:00 PM</span>
                        </li>
                    </ul>
                    <div class="hours-note">
                        <i class="fas fa-info-circle"></i>
                        <span>Event hours may vary based on booking. 24/7 support available for emergencies.</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="quick-links-card">
                    <h3><i class="fas fa-link"></i> Quick Links</h3>
                    <div class="quick-links-grid">
                        <a href="halls.php" class="quick-link">
                            <i class="fas fa-building"></i>
                            <span>View Halls</span>
                        </a>
                        <a href="services.php" class="quick-link">
                            <i class="fas fa-utensils"></i>
                            <span>Our Services</span>
                        </a>
                        <a href="booking.php" class="quick-link">
                            <i class="fas fa-calendar-check"></i>
                            <span>Book Now</span>
                        </a>
                        <a href="gallery.php" class="quick-link">
                            <i class="fas fa-images"></i>
                            <span>Gallery</span>
                        </a>
                    </div>
                </div>
            </div>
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
                <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I would like to book an event at White Palace.'); ?>" 
                   class="btn-outline-light" target="_blank">
                    <i class="fab fa-whatsapp"></i> WhatsApp Us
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

.contact-info-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-md);
    text-align: center;
    transition: var(--transition-normal);
}

.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.contact-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 1.8rem;
    color: var(--white);
}

.contact-icon.whatsapp {
    background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
}

.contact-info-card h4 {
    font-family: var(--font-heading);
    margin-bottom: 10px;
}

.contact-info-card p {
    color: var(--gray-600);
    margin-bottom: 15px;
}

.contact-info-card p a {
    color: var(--navy-blue);
    font-weight: 500;
}

.contact-info-card p a:hover {
    color: var(--primary-gold);
}

.whatsapp-card {
    border: 2px solid #25d366;
}

.btn-whatsapp {
    background: #25d366;
    color: var(--white);
    border: none;
}

.btn-whatsapp:hover {
    background: #128c7e;
    color: var(--white);
}

.contact-form-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    height: 100%;
}

.contact-form-header {
    background: linear-gradient(135deg, var(--navy-blue) 0%, var(--navy-blue-light) 100%);
    color: var(--white);
    padding: 30px;
}

.contact-form-header h3 {
    font-family: var(--font-heading);
    color: var(--white);
    margin-bottom: 10px;
}

.contact-form-header h3 i {
    color: var(--primary-gold);
}

.contact-form {
    padding: 40px;
}

.form-label {
    font-weight: 500;
    color: var(--gray-700);
}

.form-control,
.form-select {
    padding: 12px 15px;
    border: 2px solid var(--gray-200);
    border-radius: var(--border-radius-md);
    transition: var(--transition-normal);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-gold);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
}

.btn-submit {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-dark) 100%);
    color: var(--white);
    padding: 15px 40px;
    border-radius: var(--border-radius-md);
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
    transition: var(--transition-normal);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-gold);
}

.map-container {
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.map-container iframe {
    display: block;
}

.map-placeholder {
    aspect-ratio: 16/9;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--navy-blue);
    color: var(--white);
    text-align: center;
    padding: 40px;
}

.map-placeholder i {
    font-size: 4rem;
    color: var(--primary-gold);
    margin-bottom: 15px;
}

.working-hours-card,
.quick-links-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    padding: 35px;
    box-shadow: var(--shadow-md);
    height: 100%;
}

.working-hours-card h3,
.quick-links-card h3 {
    font-family: var(--font-heading);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.working-hours-card h3 i,
.quick-links-card h3 i {
    color: var(--primary-gold);
}

.hours-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.hours-list li {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid var(--gray-200);
}

.hours-list li:last-child {
    border-bottom: none;
}

.hours-list span:first-child {
    font-weight: 500;
    color: var(--navy-blue);
}

.hours-list span:last-child {
    color: var(--gray-600);
}

.hours-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
    padding: 15px;
    background: var(--cream);
    border-radius: var(--border-radius-md);
    font-size: 0.9rem;
    color: var(--gray-600);
}

.hours-note i {
    color: var(--primary-gold);
    margin-top: 2px;
}

.quick-links-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 25px;
    background: var(--cream);
    border-radius: var(--border-radius-md);
    transition: var(--transition-normal);
}

.quick-link:hover {
    background: var(--primary-gold);
    color: var(--navy-blue);
    transform: translateY(-3px);
}

.quick-link i {
    font-size: 1.5rem;
}

.quick-link span {
    font-weight: 500;
}
</style>

<?php require_once 'includes/footer.php'; ?>
