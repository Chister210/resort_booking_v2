# Resort Booking System v2 - Folder Structure

```
resort_booking_v2/
│
├── admin/                          # Admin panel files
│   ├── admin-config.php
│   ├── admin-dashboard.php
│   ├── admin-guests.php
│   ├── admin-header.php
│   ├── admin-login.php
│   ├── admin-logout.php
│   ├── admin-notifications.php
│   ├── admin-payments.php
│   ├── admin-profile.php
│   ├── admin-reports.php
│   ├── admin-reservations.php
│   ├── admin-rooms.php
│   └── admin-settings.php
│
├── assets/                         # Static assets
│   ├── css/                       # Custom CSS files
│   ├── js/                        # Custom JavaScript files
│   └── images/                    # UI/Design images (not room images)
│
├── backups/                        # Database backups and SQL scripts
│   ├── database_backup_*.sql
│   ├── create_admin_account.sql
│   ├── add_room_images_column.sql
│   └── update_db.sql
│
├── docs/                           # Documentation
│   ├── IMAGES_README.md
│   ├── MULTI_DEVICE_GUIDE.md
│   ├── MYSQL_FIX_GUIDE.md
│   ├── ROLE_SYSTEM_README.md
│   ├── SETUP_GUIDE.txt
│   ├── STEP_BY_STEP_TRANSFER.md
│   └── TRANSFER_GUIDE.md
│
├── images/                         # Room and resort images
│   ├── 1.jpg
│   ├── standardroom1.jpg
│   ├── deluxeroom1.jpg
│   ├── familysuite1.jpg
│   └── ...
│
├── includes/                       # Reusable PHP includes
│   ├── header.php
│   ├── footer.php
│   ├── notification_functions.php
│   └── notification_dropdown.php
│
├── logs/                           # Application logs (future use)
│
├── utils/                          # Utility and development tools
│   ├── check_db.php
│   ├── export_database.php
│   ├── import_database.php
│   ├── fix_rooms_images.php
│   ├── test_*.php
│   └── debug_*.php
│
├── config.php                      # Database configuration
├── database.sql                    # Database schema
│
├── index.php                       # Home page
├── about.php
├── contact.php
├── faq.php
├── help.php
├── privacy-policy.php
├── sitemap.php
├── support.php
├── terms-conditions.php
│
├── login.php                       # User authentication
├── register.php
├── logout.php
│
├── resorts.php                     # Resort listings
├── resort-details.php
├── rooms.php                       # Room listings
│
├── booking.php                     # Booking system
├── booking-confirmation.php
├── process-booking.php
│
├── dashboard.php                   # User dashboard
├── my-bookings.php
├── profile.php
│
├── make-payment.php                # Payment system
├── payment-details.php
├── payment-history.php
├── download-schedule.php
│
├── notifications.php               # Notifications
├── get_notifications.php
├── mark_notifications_read.php
│
├── process-contact.php
├── create_admin_account.php        # Admin account creation
├── setup.php                       # Database setup script
│
└── README.md                       # Project overview

```

## Folder Descriptions

### `/admin/`
All admin panel related files. Accessible only to users with admin role.

### `/assets/`
Static assets like CSS, JavaScript, and UI images (not content images).

### `/backups/`
Database backups and SQL migration scripts. Created automatically by export_database.php.

### `/docs/`
All documentation and guides for setup, transfer, and troubleshooting.

### `/images/`
Content images - room photos, resort images, payment logos, etc.

### `/includes/`
Reusable PHP files like header, footer, and common functions.

### `/logs/`
Reserved for application logs (error logs, access logs, etc.).

### `/utils/`
Development and utility tools - database management, testing, debugging.

## Key Files

- **config.php** - Database connection and global configuration
- **database.sql** - Complete database schema with sample data
- **setup.php** - Automated database setup script
- **create_admin_account.php** - Create admin users

## File Naming Convention

- **Page files**: `page-name.php` (e.g., resort-details.php)
- **Process files**: `process-*.php` (e.g., process-booking.php)
- **Admin files**: `admin-*.php` (e.g., admin-dashboard.php)
- **Test files**: `test_*.php` (in utils folder)
- **Debug files**: `debug_*.php` (in utils folder)
