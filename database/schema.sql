-- White Palace Events - Database Schema
-- Created by Anees Abbasi (Computer Scientist)
-- For: White Palace Events - Mr. Sarmad Saleem

CREATE DATABASE IF NOT EXISTS whitepalace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE whitepalace;

-- ============================================
-- TABLE: users (Admin and staff accounts)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'staff') DEFAULT 'staff',
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: halls (Venue halls information)
-- ============================================
CREATE TABLE IF NOT EXISTS halls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    capacity INT NOT NULL,
    description TEXT,
    features JSON,
    amenities JSON,
    price_per_day DECIMAL(10,2),
    images JSON,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: event_types (Types of events)
-- ============================================
CREATE TABLE IF NOT EXISTS event_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: bookings (Main booking records)
-- ============================================
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(20) NOT NULL UNIQUE,
    hall_id INT NOT NULL,
    event_type_id INT,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100),
    customer_phone VARCHAR(20) NOT NULL,
    customer_cnic VARCHAR(20),
    event_date DATE NOT NULL,
    end_date DATE,
    guest_count INT NOT NULL,
    package_type ENUM('silver', 'gold', 'platinum', 'custom') DEFAULT 'silver',
    menu_package_id INT,
    total_amount DECIMAL(12,2),
    advance_amount DECIMAL(12,2) DEFAULT 0,
    payment_status ENUM('pending', 'partial', 'paid') DEFAULT 'pending',
    booking_status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    special_requests TEXT,
    whatsapp_sent BOOLEAN DEFAULT FALSE,
    email_sent BOOLEAN DEFAULT FALSE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hall_id) REFERENCES halls(id),
    FOREIGN KEY (event_type_id) REFERENCES event_types(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: menu_categories (Food menu categories)
-- ============================================
CREATE TABLE IF NOT EXISTS menu_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- ============================================
-- TABLE: menu_items (Individual menu items)
-- ============================================
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    type ENUM('veg', 'non-veg') DEFAULT 'veg',
    price_per_person DECIMAL(8,2),
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (category_id) REFERENCES menu_categories(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: menu_packages (Wedding/Event packages)
-- ============================================
CREATE TABLE IF NOT EXISTS menu_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    package_type ENUM('silver', 'gold', 'platinum', 'corporate', 'social') NOT NULL,
    description TEXT,
    price_per_person DECIMAL(8,2) NOT NULL,
    min_guests INT DEFAULT 50,
    items JSON,
    includes TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: gallery (Photo gallery)
-- ============================================
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    category ENUM('wedding', 'corporate', 'birthday', 'mehndi', 'valima', 'engagement', 'other') DEFAULT 'other',
    event_date DATE,
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: testimonials (Client reviews)
-- ============================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_photo VARCHAR(255),
    event_type VARCHAR(50),
    event_date DATE,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    review TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: team (Staff and team members)
-- ============================================
CREATE TABLE IF NOT EXISTS team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    bio TEXT,
    photo VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(100),
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: contact_messages (Contact form submissions)
-- ============================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: settings (Website settings)
-- ============================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_group VARCHAR(50) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- INSERT SAMPLE DATA
-- ============================================

-- Admin user (password: admin123 - change in production!)
-- Password hash is for 'admin123' using bcrypt
INSERT INTO users (username, email, password_hash, full_name, role, phone) VALUES
('admin', 'admin@whitepalace.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', '+92 300 1234567'),
('sarmad', 'sarmad@whitepalace.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mr. Sarmad Saleem', 'manager', '+92 300 1234567');

-- Halls data
INSERT INTO halls (name, slug, capacity, description, features, amenities, price_per_day) VALUES
('Ground Floor Hall', 'ground-hall', 500, 
 'Our elegant ground floor hall features a grand entrance, perfect for weddings and large celebrations. With state-of-the-art lighting and sound systems, it creates the perfect ambiance for your special day.',
 '["Grand Entrance", "Stage Area", "Dance Floor", "Bridal Room", "VIP Lounge"]',
 '["Central Air Conditioning", "Backup Generator", "Parking (200 cars)", "Wheelchair Accessible", "Kitchen Facility", "Decor Services"]',
 75000.00),

('First Floor Hall', 'first-floor-hall', 600,
 'The first floor hall offers a panoramic view of the city with floor-to-ceiling windows. Ideal for corporate events, conferences, and grand weddings with its modern design and spacious layout.',
 '["City View", "Conference Setup", "Projector & Screen", "Podium", "Networking Area"]',
 '["Central Air Conditioning", "High-Speed WiFi", "AV Equipment", "Parking (200 cars)", "Elevator Access", "Catering Services"]',
 95000.00),

('Royal Marquee', 'royal-marquee', 500,
 'Our outdoor Royal Marquee brings the beauty of nature to your event. With climate control and elegant draping, it offers a unique outdoor-indoor experience for weddings and social gatherings.',
 '["Garden View", "Open Sky Option", "Climate Controlled", "Customizable Layout", "Photo Booth Area"]',
 '["Heating & Cooling", "Weather Proof", "Backup Power", "Ample Parking", "Landscaped Gardens", "Outdoor Lighting"]',
 65000.00);

-- Event types
INSERT INTO event_types (name, description, icon) VALUES
('Wedding', 'Complete wedding packages including barat, walima, and mehndi ceremonies', 'fa-rings'),
('Corporate Event', 'Conferences, seminars, product launches, and corporate dinners', 'fa-briefcase'),
('Birthday Party', 'Birthday celebrations for all ages with custom themes', 'fa-birthday-cake'),
('Mehndi Ceremony', 'Traditional mehndi events with vibrant decor and entertainment', 'fa-paint-brush'),
('Engagement', 'Engagement ceremonies and ring exchange events', 'fa-heart'),
('Conference', 'Business conferences and seminar setups', 'fa-users'),
('Social Gathering', 'Family gatherings, reunions, and social events', 'fa-glass-cheers');

-- Menu categories
INSERT INTO menu_categories (name, description, sort_order) VALUES
('Starters', 'Appetizers and welcome drinks', 1),
('Main Course', 'Primary dishes and curries', 2),
('Rice & Biryani', 'Rice specialties', 3),
('Bread & Naan', 'Freshly baked breads', 4),
('Desserts', 'Sweet dishes and desserts', 5),
('Beverages', 'Drinks and refreshments', 6);

-- Menu packages
INSERT INTO menu_packages (name, package_type, description, price_per_person, min_guests, items, includes) VALUES
('Silver Wedding Package', 'silver', 'Essential wedding menu with classic dishes', 1200.00, 100,
 '["2 Starters", "3 Main Courses", "2 Rice Dishes", "Assorted Naan", "2 Desserts", "Soft Drinks"]',
 'Basic Decor, Standard Service, Disposable Plates'),

('Gold Wedding Package', 'gold', 'Premium wedding menu with variety and elegance', 1800.00, 150,
 '["4 Starters", "5 Main Courses", "3 Rice Dishes", "Assorted Naan & Roti", "3 Desserts", "Welcome Drink", "Soft Drinks"]',
 'Premium Decor, Professional Service, Crockery & Cutlery, Basic Lighting'),

('Platinum Wedding Package', 'platinum', 'Luxury wedding menu with gourmet selections', 2500.00, 200,
 '["6 Starters (Live Stations)", "7 Main Courses", "4 Rice Dishes", "Assorted Breads", "4 Desserts (Live Station)", "Premium Welcome Drink", "Unlimited Beverages"]',
 'Luxury Decor, VIP Service, Fine Dining Setup, Advanced Lighting & Sound, Red Carpet, Valet Parking'),

('Corporate Standard', 'corporate', 'Professional menu for business events', 1500.00, 50,
 '["3 Starters", "4 Main Courses", "2 Rice Dishes", "Assorted Naan", "2 Desserts", "Tea & Coffee"]',
 'Basic Setup, Professional Service, Crockery, Projector Facility'),

('Corporate Premium', 'corporate', 'Executive menu for high-profile corporate events', 2200.00, 100,
 '["4 Starters", "5 Main Courses", "3 Rice Dishes", "Assorted Breads", "3 Desserts", "Premium Beverages", "Tea & Coffee Bar"]',
 'Executive Setup, Premium Service, Fine Crockery, AV Equipment, WiFi');

-- Team members
INSERT INTO team (name, designation, bio, phone, email, is_featured, sort_order) VALUES
('Mr. Sarmad Saleem', 'General Manager & Event Director', 
 'With over 15 years of experience in event management, Mr. Sarmad Saleem has transformed White Palace into Karachi\'s premier event venue. His attention to detail and commitment to excellence ensures every event is memorable.',
 '+92 300 1234567', 'sarmad@whitepalace.com', 1, 1),

('Anees Abbasi', 'Lead Developer & IT Consultant',
 'Computer Scientist and full-stack developer responsible for White Palace\'s digital transformation. Anees brings technical excellence and innovative solutions to enhance customer experience.',
 '+92 300 7654321', 'anees@whitepalace.com', 1, 2),

('Ahmed Hassan', 'Head of Operations',
 'Ahmed oversees all operational aspects of White Palace events, ensuring seamless execution from setup to completion. His expertise in logistics guarantees flawless events.',
 '+92 300 9876543', 'ahmed@whitepalace.com', 1, 3),

('Fatima Khan', 'Creative Director',
 'Fatima brings creativity and artistic vision to every event. Her innovative decor concepts and design expertise create stunning visual experiences for guests.',
 '+92 300 4567890', 'fatima@whitepalace.com', 1, 4);

-- Gallery images (sample)
INSERT INTO gallery (title, description, image_path, category, is_featured, sort_order) VALUES
('Elegant Wedding Setup', 'Beautiful wedding decoration in Ground Hall', 'images/gallery/wedding-1.jpg', 'wedding', 1, 1),
('Corporate Conference', 'Annual business conference in First Floor Hall', 'images/gallery/corporate-1.jpg', 'corporate', 1, 2),
('Birthday Celebration', 'Colorful birthday party setup', 'images/gallery/birthday-1.jpg', 'birthday', 1, 3),
('Mehndi Night', 'Vibrant mehndi ceremony decoration', 'images/gallery/mehndi-1.jpg', 'mehndi', 1, 4);

-- Testimonials
INSERT INTO testimonials (client_name, event_type, event_date, rating, review, is_approved, is_featured) VALUES
('Ahmed & Sara', 'Wedding', '2024-01-15', 5, 
 'White Palace made our wedding day absolutely perfect! The staff was incredibly professional and the venue was stunning. Highly recommend!', 1, 1),

('Tech Solutions Pakistan', 'Corporate Event', '2024-02-20', 5,
 'Excellent facilities for our annual conference. The AV equipment was top-notch and the service was impeccable.', 1, 1),

('Fatima Family', 'Birthday Party', '2024-01-28', 5,
 'Celebrated my father\'s 60th birthday here. The team went above and beyond to make it special. Thank you White Palace!', 1, 1);

-- Website settings
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_title', 'White Palace Events', 'general'),
('site_description', 'Premier Event Venue in Karachi - 15+ Years of Excellence', 'general'),
('contact_phone', '+92 300 1234567', 'contact'),
('contact_email', 'info@whitepalace.com', 'contact'),
('contact_address', 'Main Shahrah-e-Faisal, Karachi, Pakistan', 'contact'),
('whatsapp_number', '+923001234567', 'contact'),
('facebook_url', 'https://facebook.com/whitepalace', 'social'),
('instagram_url', 'https://instagram.com/whitepalace', 'social'),
('youtube_url', 'https://youtube.com/whitepalace', 'social'),
('google_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.1234567890123!2d67.07812345678901!3d24.865432109876543!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDUxJzU1LjYiTiA2N8KwMDQnNDEuMiJF!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s', 'contact'),
('booking_advance_percentage', '30', 'booking'),
('currency', 'PKR', 'general'),
('currency_symbol', 'Rs.', 'general');

-- ============================================
-- CREATE INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX idx_bookings_date ON bookings(event_date);
CREATE INDEX idx_bookings_status ON bookings(booking_status);
CREATE INDEX idx_bookings_hall ON bookings(hall_id);
CREATE INDEX idx_gallery_category ON gallery(category);
CREATE INDEX idx_gallery_featured ON gallery(is_featured);
CREATE INDEX idx_testimonials_featured ON testimonials(is_featured);
