# Resort Booking System - Role-Based Access

## Overview
The system now has separate login portals for administrators and regular users, with proper role-based access control.

## Database Changes
- Added `role` column to `users` table with values: 'user' or 'admin'
- Updated existing admin user to have `role = 'admin'`
- Updated database.sql to include the role field for new installations

## Login System

### Regular Users
- **Login Page:** `login.php`
- **Credentials:** Any user account with `role = 'user'`
- **Access:** User dashboard, bookings, profile, etc.
- **Redirect:** After login, redirected to dashboard or intended page

### Administrators
- **Login Page:** `admin-login.php`
- **Credentials:** Accounts with `role = 'admin'`
- **Access:** All admin panels (dashboard, guests, reservations, rooms, payments, reports, settings)
- **Redirect:** After login, redirected to admin dashboard

## Key Features

### Role-Based Navigation
- Header shows admin menu only for admin users
- Separate navigation for regular users and admins
- Mobile menu adapts based on user role

### Security Improvements
- Admin login validates `role = 'admin'` in database query
- Regular login prevents admin accounts from logging in through user portal
- All admin pages check `is_admin()` function instead of email checks

### Session Management
- `$_SESSION['user_role']` stores user role
- `is_admin()` function checks if current user is admin
- `get_user_role()` function returns current user's role

## Admin Credentials
- **Email:** `admin@resort.com`
- **Password:** `admin123`
- **Role:** admin

## File Structure
```
admin/
├── admin-dashboard.php     - Admin dashboard with statistics
├── admin-guests.php        - Guest management interface
├── admin-login.php         - Administrator login page
├── admin-payments.php      - Payment management interface
├── admin-reports.php       - Reports and analytics
├── admin-reservations.php  - Reservation management
├── admin-rooms.php         - Room management interface
├── admin-settings.php      - System settings and configuration

user-pages/
├── login.php               - Regular user login
├── dashboard.php           - User dashboard
├── my-bookings.php         - User's booking history
├── payment-history.php     - User's payment records
├── profile.php             - User profile management
├── booking.php             - Booking form
├── process-booking.php     - Booking processing
├── booking-confirmation.php- Booking confirmation
├── resorts.php             - Resort listings
├── resort-details.php      - Individual resort details
├── rooms.php               - Room listings

shared/
├── config.php              - Database and helper functions
├── header.php              - Navigation header
├── footer.php              - Site footer
├── index.php               - Homepage
├── register.php            - User registration
├── logout.php              - Logout functionality
```

## Migration Notes
- Existing admin user automatically assigned `role = 'admin'`
- Regular users have `role = 'user'` by default
- All admin authentication updated from email-based to role-based
- Backward compatible with existing user sessions