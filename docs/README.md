# Resort Booking System v2

A clean, user-friendly resort booking system built from scratch with PHP and MySQL.

## Features

- **Simple Design**: Clean, intuitive interface that's easy to navigate
- **User Registration**: Create accounts to manage bookings
- **Resort Search**: Browse and filter resorts by dates and guest count
- **Easy Booking**: Streamlined booking process with clear steps
- **Booking Management**: View and manage your reservations
- **Responsive Design**: Works on desktop and mobile devices

## Setup Instructions

1. **Database Setup**:
   - Open `http://localhost/resort_booking_v2/setup.php` in your browser
   - This will create all necessary database tables and sample data

2. **Access the System**:
   - Main site: `http://localhost/resort_booking_v2/`
   - Admin login: email `admin@resort.com`, password `password`

## User Flow

1. **Browse Resorts**: Visit the homepage and search for available resorts
2. **Register/Login**: Create an account or sign in to book resorts
3. **View Details**: Click on resorts to see amenities and book
4. **Make Booking**: Select dates, room type, and complete booking
5. **Manage Bookings**: View your bookings in "My Bookings" section

## File Structure

- `index.php` - Homepage with search
- `resorts.php` - Resort listing and search
- `resort-details.php` - Individual resort information
- `booking.php` - Booking form
- `process-booking.php` - Booking processing
- `booking-confirmation.php` - Booking confirmation
- `login.php` - User login
- `register.php` - User registration
- `my-bookings.php` - User's booking history
- `config.php` - Database configuration
- `header.php` - Site header/navigation
- `footer.php` - Site footer
- `database.sql` - Database schema and sample data

## Sample Data

The system includes:
- 3 sample resorts (Paradise Beach, Mountain View, City Center)
- Multiple room types for each resort
- Admin user for testing

## Security Features

- Password hashing
- SQL injection prevention
- Session management
- Input validation

## Technologies Used

- PHP 7+
- MySQL/MariaDB
- Tailwind CSS
- Font Awesome icons
- Prepared statements for database queries