# White Palace Events - Complete Website

**Developer:** Anees Abbasi (Computer Scientist)  
**Manager:** Mr. Sarmad Saleem  
**Company:** White Palace Events, Karachi, Pakistan

---

## Overview

A complete, professional website for White Palace Events - an event management company with 15+ years of experience in Karachi, Pakistan. The website includes a booking system, admin panel, WhatsApp integration, and responsive design.

---

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla ES6+), Bootstrap 5
- **Backend:** PHP 8.0+ with MySQL 8.0
- **Database:** MySQL with PDO connections
- **Libraries:** Font Awesome, Lightbox2, AOS Animation

---

## Features

### Public Pages
1. **Home Page** - Hero slider, stats, services preview, packages, gallery, testimonials
2. **Halls Page** - Hall details with capacity, features, amenities, comparison table
3. **Services & Menu** - Service details, menu packages, price calculator
4. **Booking System** - Date picker with AJAX availability check, guest validation
5. **Gallery** - Filterable photo gallery with lightbox viewing
6. **About Us** - Company history, team profiles, developer section
7. **Contact Page** - Contact form, Google Maps, WhatsApp integration

### Admin Panel
- Secure login system
- Dashboard with statistics
- Booking management (View/Approve/Reject)
- Menu management
- Gallery management
- Testimonials management
- Contact messages

### Special Features
- Real-time hall availability check via AJAX
- WhatsApp integration with floating button
- Price calculator for events
- Responsive design (mobile-first)
- SEO optimized
- CSRF protection
- SQL injection protection
- Password hashing (bcrypt)

---

## Installation

### 1. Database Setup

1. Create a MySQL database named `whitepalace`
2. Import the database schema:
   ```bash
   mysql -u root -p whitepalace < database/schema.sql
   ```

### 2. Configuration

1. Update database credentials in `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'whitepalace');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

2. Update site URL:
   ```php
   define('SITE_URL', 'http://yourdomain.com/white-palace-events');
   ```

3. Update WhatsApp number:
   ```php
   define('WHATSAPP_NUMBER', '+923001234567');
   ```

### 3. File Permissions

Ensure the following directories have write permissions:
- `uploads/` (for gallery images)
- `admin/uploads/` (for admin uploads)

### 4. Admin Login

Default admin credentials:
- **Username:** admin
- **Password:** admin123

**Important:** Change the default password after first login!

---

## Directory Structure

```
white-palace-events/
├── admin/                  # Admin panel
│   ├── index.php          # Admin login
│   ├── dashboard.php      # Admin dashboard
│   └── logout.php         # Logout handler
├── api/                   # API endpoints
│   └── check-availability.php  # AJAX availability check
├── css/                   # Stylesheets
│   └── style.css         # Main stylesheet
├── database/              # Database files
│   └── schema.sql        # Database schema
├── images/                # Image assets
├── includes/              # PHP includes
│   ├── config.php        # Configuration
│   ├── header.php        # Header template
│   └── footer.php        # Footer template
├── js/                    # JavaScript files
│   └── main.js           # Main JavaScript
├── index.php             # Home page
├── halls.php             # Halls page
├── services.php          # Services & Menu page
├── booking.php           # Booking page
├── gallery.php           # Gallery page
├── about.php             # About Us page
├── contact.php           # Contact page
└── README.md             # This file
```

---

## Venue Capacities

| Hall | Capacity |
|------|----------|
| Ground Floor Hall | 500 guests |
| First Floor Hall | 600 guests |
| Royal Marquee | 500 guests |
| **Total** | **1,600+ guests** |

---

## Menu Packages

### Wedding Packages
- **Silver:** Rs. 1,200/person
- **Gold:** Rs. 1,800/person (Most Popular)
- **Platinum:** Rs. 2,500/person

### Corporate Packages
- **Corporate Standard:** Rs. 1,500/person
- **Corporate Premium:** Rs. 2,200/person

---

## Security Features

- SQL injection protection using PDO prepared statements
- XSS protection with htmlspecialchars encoding
- CSRF token validation on all forms
- Password hashing using bcrypt
- Input sanitization and validation
- Session security

---

## WhatsApp Integration

The website includes multiple WhatsApp integration points:
- Floating WhatsApp button on all pages
- Pre-filled booking inquiry messages
- Manager notification on new bookings
- Contact form submissions sent via WhatsApp

---

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+
- Opera 67+

---

## Performance

- Optimized images with lazy loading
- Minified CSS and JavaScript
- Efficient database queries with indexes
- Caching-friendly design

---

## Credits

- **Design & Development:** Anees Abbasi (Computer Scientist)
- **Project Manager:** Mr. Sarmad Saleem
- **Company:** White Palace Events, Karachi

---

## License

This project is proprietary software developed exclusively for White Palace Events.

---

## Support

For technical support or inquiries:
- **Email:** anees@whitepalace.com
- **Phone:** +92 300 7654321
- **WhatsApp:** +92 300 1234567

---

## Changelog

### Version 1.0.0 (2024)
- Initial release
- Complete website with all pages
- Admin panel with booking management
- WhatsApp integration
- Responsive design
- Security implementation
