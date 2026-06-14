# 🦁 Makha Safari - Complete Project Documentation

## 📋 Project Overview

**Makha Safari** is a fully-functional safari tour booking website with:
- ✅ Responsive design
- ✅ WhatsApp integration for bookings
- ✅ Admin dashboard
- ✅ Email notifications
- ✅ Payment processing (Stripe)
- ✅ Security features (CSRF, validation, rate limiting)
- ✅ MySQL database

---

## 🎯 Features Implemented

### **1️⃣ Admin Dashboard** ✅
**Location:** `admin/`

- **login.php** - Admin login page
  - Demo credentials: admin / smartzone123
  - Session-based authentication
  
- **dashboard.php** - Main admin panel
  - View all bookings and contacts
  - Statistics cards
  - Delete bookings/contacts
  - Quick actions
  
- **view_booking.php** - Detailed booking view
- **view_contact.php** - Detailed contact message view
- **logout.php** - Logout handler

**Access:** `http://localhost/makha safari/admin/login.php`

---

### **2️⃣ Email Configuration** ✅
**File:** `email_config.php`

**Features:**
- Multiple email methods (SMTP, SendGrid, Mailgun, PHP mail)
- Gmail SMTP setup (recommended for testing)
- Professional HTML email templates
- Booking confirmation emails
- Contact confirmation emails
- Admin notification emails

**Setup for Gmail:**
1. Enable 2-Factor Authentication on Google account
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Update `email_config.php` with credentials

**Current Configuration:**
```php
define('MAIL_METHOD', 'smtp');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

---

### **3️⃣ Payment Gateway (Stripe)** ✅
**Files:** `payment.html`, `process_payment.php`, `payment_config.php`

**Features:**
- Three pricing tiers (Budget, Standard, Premium)
- Stripe integration ready
- Payment confirmation emails
- Payment records in database
- Admin notifications

**Setup:**
1. Sign up at https://stripe.com
2. Get API keys from dashboard
3. Update `payment_config.php` with keys
4. Install Stripe PHP library: `composer require stripe/stripe-php`

**Access:** `http://localhost/makha safari/payment.html`

**Demo Card (Testing):**
- Card: 4242 4242 4242 4242
- Expiry: Any future date
- CVC: Any 3 digits

---

### **4️⃣ Security Features** ✅
**File:** `security_config.php`

**Implemented:**
- ✅ CSRF Token Protection
- ✅ Input Sanitization
- ✅ Email Validation
- ✅ Phone Validation
- ✅ Date Validation
- ✅ Rate Limiting (20 requests/hour per IP)
- ✅ SQL Injection Detection
- ✅ Security Headers
- ✅ Security Logging

**Secure Forms:**
- `booking_secure.php` - Booking with CSRF
- `contact_secure.php` - Contact with CSRF
- `saving.php` - Updated with validation
- `contact_handler.php` - Updated with validation

---

## 📁 Project Structure

```
makha safari/
├── index.html                    # Homepage
├── booking.html                  # Booking form (original)
├── booking_secure.php            # Booking form (CSRF protected)
├── booking.php                   # Booking processor (updated)
├── saving.php                    # Booking processor (with validation)
├── contact.html                  # Contact form (original)
├── contact_secure.php            # Contact form (CSRF protected)
├── contact_handler.php           # Contact processor (updated)
├── about us.html
├── tanzania.html
├── zanzibar.html
├── payment.html                  # Payment packages page
├── process_payment.php           # Payment form
├── payment_process.php           # Payment processor
│
├── db.php                        # Database connection
├── email_config.php              # Email configuration
├── payment_config.php            # Payment configuration
├── security_config.php           # Security utilities
│
├── admin/                        # Admin Dashboard
│   ├── login.php
│   ├── dashboard.php
│   ├── view_booking.php
│   ├── view_contact.php
│   ├── logout.php
│   └── config.php
│
├── bootstrap/
├── images/
└── logs/                         # Security logs (created automatically)
```

---

## 🗄️ Database Structure

### **Bookings Table**
```sql
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    destination VARCHAR(50),
    date DATE,
    people INT,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### **Contacts Table**
```sql
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### **Payments Table**
```sql
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    package VARCHAR(50),
    amount VARCHAR(20),
    status VARCHAR(20) DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🚀 How to Use

### **For Users:**

1. **Browse Website**
   - Home page with carousel
   - Tanzania attractions
   - Zanzibar attractions

2. **Book a Safari** ✅
   - Go to "Booking" page
   - Fill in details
   - Select destination and attractions
   - Confirm and submit
   - Data saved to database
   - Receive confirmation email
   - Get WhatsApp prompt

3. **Contact Support** ✅
   - Go to "Contact" page
   - Send message
   - Data saved to database
   - Receive confirmation email

4. **Pay for Package** ✅
   - Go to "Payment" page
   - Select package (Budget/Standard/Premium)
   - Enter payment details
   - Process payment via Stripe
   - Receive payment confirmation

### **For Admin:**

1. **Access Dashboard**
   - Go to `admin/login.php`
   - Login: admin / smartzone123
   - View all bookings and contacts
   - Manage submissions
   - Export data if needed

2. **Manage Bookings**
   - Click "View" to see details
   - Click "Delete" to remove
   - Send WhatsApp/Email to customers

3. **Manage Contacts**
   - View messages
   - Reply via email
   - Delete if needed

---

## 🔧 Configuration Guide

### **1. Email Setup**
Edit `email_config.php`:
```php
define('MAIL_METHOD', 'smtp');
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-16-char-app-password');
define('ADMIN_EMAIL', 'admin@smartzonetanzania.com');
```

### **2. Payment Setup**
Edit `payment_config.php`:
```php
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_KEY');
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_KEY');
```

### **3. WhatsApp Number**
Update WhatsApp number in:
- `index.html` (line 71)
- `saving.php` (WhatsApp link)
- `admin/view_booking.php` (Admin WhatsApp)

Replace: `255777130529` with your actual WhatsApp Business number

### **4. Admin Credentials**
Update in `admin/config.php`:
```php
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'smartzone123');
```

---

## 🔐 Security Best Practices Implemented

| Feature | Purpose |
|---------|---------|
| CSRF Tokens | Prevent Cross-Site Request Forgery |
| Input Sanitization | Remove dangerous characters |
| Email Validation | Verify valid emails |
| Phone Validation | Verify phone format |
| Rate Limiting | Prevent spam (20 requests/hour) |
| SQL Injection Detection | Detect malicious SQL patterns |
| Security Headers | Prevent XSS, clickjacking |
| Security Logging | Track suspicious activity |
| Prepared Statements | Prevent SQL injection |

---

## 📊 Testing

### **Test Scenarios:**

✅ **Booking:**
- Fill all fields correctly → Success
- Leave required fields empty → Error
- Submit same form twice within 1 min → Rate limit message
- Try SQL injection in name → Blocked

✅ **Contact:**
- Send valid message → Confirmation email sent
- Send short message (< 10 chars) → Error
- Too many submissions → Rate limit

✅ **Payment:**
- Select package → Process payment page
- Enter test card details → Payment confirmation

---

## 📧 Email Templates

All emails are professionally formatted with:
- Company branding
- Booking/payment details
- Contact information
- Clear call-to-action

---

## 🐛 Troubleshooting

### **Email not sending?**
- Check Gmail App Password is correct (16 characters)
- Ensure 2FA is enabled on Gmail account
- Check SMTP port 587 is not blocked

### **Payment not processing?**
- Verify Stripe API keys are correct
- Test with demo card: 4242 4242 4242 4242
- Check HTTPS is used (required by Stripe)

### **Admin login not working?**
- Clear browser cookies/cache
- Verify session is enabled in PHP
- Check database connection

### **Rate limiting issues?**
- Modify `checkRateLimit()` in `security_config.php`
- Default: 20 requests per hour per IP

---

## 🌐 Deployment Checklist

- [ ] Update database credentials
- [ ] Configure email (Gmail/SendGrid)
- [ ] Configure Stripe keys
- [ ] Update WhatsApp business number
- [ ] Change admin password
- [ ] Update company email address
- [ ] Set up SSL certificate (HTTPS)
- [ ] Configure domain name
- [ ] Test all forms
- [ ] Backup database
- [ ] Monitor security logs

---

## 📱 Mobile Responsive

The website is fully responsive on:
- ✅ Desktop (1920x1080)
- ✅ Tablet (768x1024)
- ✅ Mobile (320x568)
- ✅ Bootstrap 5 responsive grid

---

## 🎨 Customization

### **Change Company Name:**
Search & replace in all files:
- "Smartzone Tanzania Safari" → Your name
- "Makha Safari" → Your name

### **Change Colors:**
Update in style blocks:
- Primary: #667eea → Your color
- Secondary: #764ba2 → Your color

### **Update Contact Info:**
- Email: info@smartzonetanzania.com
- Phone: +255 777 130 529
- Address: kwahani majimba mapya, zanzibar

---

## 📞 Support & Maintenance

### **Regular Tasks:**
- Monitor security logs daily
- Backup database weekly
- Update email templates as needed
- Monitor Stripe payments
- Clean up old database records

### **Security Updates:**
- Keep software updated
- Monitor for vulnerabilities
- Update security credentials
- Review access logs

---

## 📝 Version History

- **v1.0** (2026-06-11)
  - Initial launch
  - Admin dashboard
  - Email configuration
  - Stripe integration
  - Security features

---

## 📄 License

This project is private and for internal use only.

---

**Project Completed! 🎉**

All 4 features successfully implemented:
1. ✅ Admin Dashboard with login
2. ✅ Email configuration & notifications
3. ✅ Payment gateway (Stripe)
4. ✅ Security features (CSRF, validation, rate limiting)

