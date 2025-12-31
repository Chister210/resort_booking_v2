# 📦 How to Transfer Project to Another Device

## Simple 3-Step Process

### Step 1: Export Database (Current Device)

1. **Start XAMPP** - Make sure Apache and MySQL are running
2. **Open your browser** and go to:
   ```
   http://localhost/resort_booking_v2/export_database.php
   ```
3. **Download the backup file** - It will be named something like `database_backup_2025-12-06_14-30-00.sql`
4. The backup file is saved in the project folder

### Step 2: Copy Everything to New Device

Copy the **entire folder** to the new device:

**From:**
```
C:\xampp\htdocs\resort_booking_v2\
```

**To (on new device):**
```
C:\xampp\htdocs\resort_booking_v2\
```

Make sure you copy **everything**, including:
- ✅ All PHP files
- ✅ `images/` folder (with all images)
- ✅ `database_backup_*.sql` file (the backup you just created)

**Ways to transfer:**
- USB drive
- Cloud storage (Google Drive, Dropbox, OneDrive)
- Network share
- Email (if project is small)
- GitHub/Git repository

### Step 3: Import Database (New Device)

On the **new device**:

1. **Install XAMPP** (if not already installed)
2. **Start Apache and MySQL** in XAMPP Control Panel
3. **Open your browser** and go to:
   ```
   http://localhost/resort_booking_v2/import_database.php
   ```
4. **Click the Import button**
5. **Done!** All your rooms and data are now on the new device

---

## Verify Everything Works

After importing, test these pages:

1. **Check Database:**
   ```
   http://localhost/resort_booking_v2/check_db.php
   ```

2. **View Rooms:**
   ```
   http://localhost/resort_booking_v2/rooms.php
   ```

3. **View Home Page:**
   ```
   http://localhost/resort_booking_v2/index.php
   ```

---

## Alternative Method: Using phpMyAdmin

If the automatic export/import doesn't work, you can use phpMyAdmin:

### Export (Current Device):
1. Open http://localhost/phpmyadmin
2. Click on `resort_booking_v2` database
3. Click `Export` tab at the top
4. Leave everything as default
5. Click `Go` button
6. Save the `.sql` file

### Import (New Device):
1. Open http://localhost/phpmyadmin
2. Click `New` to create database named `resort_booking_v2`
3. Click on the database name
4. Click `Import` tab
5. Click `Choose File` and select your `.sql` file
6. Click `Go` button at the bottom

---

## Troubleshooting

### Problem: "No backup files found"
- Make sure you ran `export_database.php` on the old device first
- Make sure you copied the `.sql` file to the new device
- Check that the file is in the `resort_booking_v2` folder

### Problem: "Database connection failed"
- Make sure MySQL is running in XAMPP Control Panel
- Check that database name in `config.php` is `resort_booking_v2`

### Problem: "Images not showing"
- Make sure you copied the entire `images/` folder
- Check that image files exist: `images/standardroom1.jpg`, `images/deluxeroom1.jpg`, etc.

### Problem: "No rooms showing"
- Run `check_db.php` to verify database import
- Try running `import_database.php` again
- As last resort, run `setup.php` then `import_database.php`

---

## Quick Reference

| Task | URL |
|------|-----|
| Export database | http://localhost/resort_booking_v2/export_database.php |
| Import database | http://localhost/resort_booking_v2/import_database.php |
| Check database | http://localhost/resort_booking_v2/check_db.php |
| View rooms | http://localhost/resort_booking_v2/rooms.php |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## What Gets Transferred?

✅ **Included in transfer:**
- All PHP code files
- All room data
- All resort data  
- All user accounts
- All bookings
- All images in `images/` folder
- Database structure and data

❌ **NOT included (by default):**
- XAMPP installation (install separately on new device)
- Apache/MySQL configuration (will use new device's XAMPP settings)

---

## Pro Tip: Use Version Control

For frequent transfers or team collaboration, consider using **Git**:

1. Install Git on both devices
2. Create a repository on GitHub/GitLab
3. Push your project (excluding database backup)
4. Pull on any device
5. Export/import database as needed

This makes it much easier to keep multiple devices in sync!
