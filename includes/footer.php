<?php
// Get site settings for footer
$contactPhone = getSetting('contact_phone', WHATSAPP_NUMBER);
$contactEmail = getSetting('contact_email', 'info@whitepalace.com');
$contactAddress = getSetting('contact_address', 'Main Shahrah-e-Faisal, Karachi, Pakistan');
?>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <!-- About Column -->
                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                        <div class="footer-about">
                            <div class="footer-logo">
                                <i class="fas fa-crown"></i>
                                <span>White Palace</span>
                            </div>
                            <p class="footer-desc">
                                Karachi's premier event venue with 15+ years of excellence. We create unforgettable moments for weddings, corporate events, and celebrations with world-class facilities and exceptional service.
                            </p>
                            <div class="footer-social">
                                <a href="<?php echo getSetting('facebook_url', '#'); ?>" target="_blank" class="social-btn facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="<?php echo getSetting('instagram_url', '#'); ?>" target="_blank" class="social-btn instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank" class="social-btn youtube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER); ?>" target="_blank" class="social-btn whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                        <div class="footer-links">
                            <h4>Quick Links</h4>
                            <ul>
                                <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                                <li><a href="halls.php"><i class="fas fa-chevron-right"></i> Our Halls</a></li>
                                <li><a href="services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
                                <li><a href="gallery.php"><i class="fas fa-chevron-right"></i> Gallery</a></li>
                                <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                                <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Services -->
                    <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                        <div class="footer-links">
                            <h4>Our Services</h4>
                            <ul>
                                <li><a href="services.php#wedding"><i class="fas fa-chevron-right"></i> Weddings</a></li>
                                <li><a href="services.php#corporate"><i class="fas fa-chevron-right"></i> Corporate</a></li>
                                <li><a href="services.php#birthday"><i class="fas fa-chevron-right"></i> Birthdays</a></li>
                                <li><a href="services.php#mehndi"><i class="fas fa-chevron-right"></i> Mehndi</a></li>
                                <li><a href="services.php#menu"><i class="fas fa-chevron-right"></i> Catering</a></li>
                                <li><a href="booking.php"><i class="fas fa-chevron-right"></i> Book Now</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-contact">
                            <h4>Contact Us</h4>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <span>Address</span>
                                    <p><?php echo htmlspecialchars($contactAddress); ?></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone-alt"></i>
                                <div>
                                    <span>Phone</span>
                                    <p><a href="tel:<?php echo $contactPhone; ?>"><?php echo $contactPhone; ?></a></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <span>Email</span>
                                    <p><a href="mailto:<?php echo $contactEmail; ?>"><?php echo $contactEmail; ?></a></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <span>Working Hours</span>
                                    <p>Mon - Sun: 9:00 AM - 11:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="copyright">
                            &copy; <?php echo date('Y'); ?> White Palace Events. All Rights Reserved.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="developer">
                            Developed with <i class="fas fa-heart"></i> by 
                            <a href="about.php#developer" title="Anees Abbasi - Computer Scientist">Anees Abbasi</a>
                            | Managed by <a href="about.php#team">Mr. Sarmad Saleem</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <div class="floating-whatsapp">
        <a href="<?php echo generateWhatsAppLink(WHATSAPP_NUMBER, 'Hi, I am interested in booking White Palace for an event. Can you provide more information?'); ?>" 
           target="_blank" 
           class="whatsapp-btn"
           title="Chat with <?php echo WHATSAPP_MANAGER_NAME; ?>">
            <i class="fab fa-whatsapp"></i>
            <span class="whatsapp-tooltip">Chat with us on WhatsApp</span>
        </a>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" title="Back to Top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>
    
    <?php if (isset($extraJS)): ?>
    <?php echo $extraJS; ?>
    <?php endif; ?>
    
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
        
        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('fade-out');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        });
    </script>
</body>
</html>
