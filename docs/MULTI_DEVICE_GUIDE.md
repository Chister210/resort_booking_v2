# IMPORTANT: Multi-Device Setup Guide

## Problem Explanation

When you run this application on different devices, you're experiencing two main issues:

### 1. **Different Rooms on Each Device**
- Each device runs its own **local XAMPP server** with its own **local MySQL database**
- Device A's database is completely separate from Device B's database
- If you add rooms on Device A, they **will NOT appear** on Device B automatically
- Each device needs to run the setup independently

### 2. **No Images Showing**
- The `rooms` table was missing an `image` column
- Room images are now fixed (see solution below)
- Image files must exist in the `images/` folder on each device

---

## Solutions

### ✅ OPTION 1: Fix Current Device (Quick Fix)

Run this on the device you're currently using:

1. **Make sure XAMPP Apache and MySQL are running**

2. **Open your browser and go to:**
   ```
   http://localhost/resort_booking_v2/fix_rooms_images.php
   ```

3. This will:
   - Add the missing `image` column to the rooms table
   - Assign default images to existing rooms
   - Show you all current rooms with their images

4. **Test it:**
   ```
   http://localhost/resort_booking_v2/rooms.php
   ```

### ✅ OPTION 2: Fresh Setup on New Device

If you're setting up on a **different device**, follow these steps:

1. **Install XAMPP** (if not already installed)

2. **Copy the entire project folder** to:
   ```
   C:\xampp\htdocs\resort_booking_v2\
   ```

3. **Start Apache and MySQL** in XAMPP Control Panel

4. **Run the database setup:**
   - Open browser: `http://localhost/resort_booking_v2/setup.php`
   - This will create all tables with the updated schema (including image column)

5. **Verify the setup:**
   - Open: `http://localhost/resort_booking_v2/check_db.php`
   - Check that all tables exist

6. **View rooms:**
   - Open: `http://localhost/resort_booking_v2/rooms.php`

---

## Why This Happens

### Local Development Environment
- **XAMPP** = Local web server (Apache) + Local database (MySQL)
- Each device has its **OWN separate** MySQL database
- Databases **do NOT sync** between devices automatically

### Visual Explanation:

```
Device A (Your Laptop)               Device B (Friend's Computer)
├── XAMPP                            ├── XAMPP
│   ├── Apache (Web Server)         │   ├── Apache (Web Server)
│   └── MySQL (Database A)          │   └── MySQL (Database B)
│       └── resort_booking_v2       │       └── resort_booking_v2
│           └── rooms table         │           └── rooms table
│               └── 4 rooms         │               └── 0 rooms (empty!)
└── Images folder                    └── Images folder
    └── standardroom1.jpg                └── standardroom1.jpg
```

---

## Long-Term Solutions

### Option A: Shared Database (Recommended for Teams)

1. **Set up one computer as a server** or use a hosting service
2. **Change `config.php`** on all devices to point to the same database:
   ```php
   define('DB_HOST', '192.168.1.100'); // IP of the server computer
   define('DB_USER', 'root');
   define('DB_PASS', 'password');
   define('DB_NAME', 'resort_booking_v2');
   ```
3. Configure MySQL to allow remote connections

### Option B: Cloud Hosting

Deploy the application to a web hosting service:
- **Heroku** (free tier available)
- **DigitalOcean**
- **AWS**
- **Google Cloud**

This way, everyone accesses the **same website** with the **same database**.

### Option C: Database Export/Import

Manually sync databases between devices:

1. **Export from Device A:**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Select `resort_booking_v2` database
   - Click "Export" → Download SQL file

2. **Import to Device B:**
   - Open phpMyAdmin on Device B
   - Select `resort_booking_v2` database
   - Click "Import" → Choose the SQL file
   - Execute

---

## Files Changed

To fix the image issue, these files were updated:

1. ✅ **database.sql** - Added `image` column to rooms table schema
2. ✅ **fix_rooms_images.php** - Created script to add column to existing databases
3. ✅ **add_room_images_column.sql** - SQL script for manual fixes

---

## Quick Troubleshooting

### No rooms showing?
- Run: `http://localhost/resort_booking_v2/check_db.php`
- Check if rooms table has data
- If empty, run `setup.php` again

### Images not showing?
1. Check if images exist in `images/` folder
2. Run `fix_rooms_images.php`
3. Clear browser cache (Ctrl + F5)

### Different data on different devices?
- This is **normal** for local XAMPP setups
- Each device needs its own database setup
- Consider using a shared database (see Option A above)

---

## Need Help?

1. Check database status: `http://localhost/resort_booking_v2/check_db.php`
2. View all rooms: `http://localhost/resort_booking_v2/rooms.php`
3. Fix images: `http://localhost/resort_booking_v2/fix_rooms_images.php`
