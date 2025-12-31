# 📦 STEP-BY-STEP: Transfer to Another Device

## COMPLETE GUIDE - Keep Same Rooms & Images

---

## 📋 PART 1: PREPARE ON CURRENT DEVICE (Device A)

### Step 1: Start MySQL in XAMPP

1. Open **XAMPP Control Panel** (right-click → Run as Administrator)
2. Find **MySQL** in the list
3. Click **Start** button
4. Wait until the background turns GREEN
5. Keep XAMPP Control Panel open

### Step 2: Export Your Database

**Option A: Use the Export Script (Easiest)**

1. Open browser and go to:
   ```
   http://localhost/resort_booking_v2/export_database.php
   ```
2. Click the **Download Backup File** button
3. A file named `database_backup_2025-12-06_XX-XX-XX.sql` will be created
4. Keep this file - you'll need it!

**Option B: Use phpMyAdmin (If script doesn't work)**

1. Open browser and go to:
   ```
   http://localhost/phpmyadmin
   ```
2. Click on **resort_booking_v2** database (left sidebar)
3. Click **Export** tab at the top
4. Leave everything as default (Quick export, SQL format)
5. Click **Go** button
6. Save the `resort_booking_v2.sql` file

**Option C: Copy Database Folder (Backup method)**

1. In XAMPP Control Panel, click **Stop** next to MySQL
2. Open File Explorer and go to:
   ```
   C:\xampp\mysql\data\
   ```
3. Copy the entire **resort_booking_v2** folder
4. Paste it somewhere safe (Desktop, USB, etc.)

### Step 3: Prepare Files for Transfer

1. Open File Explorer
2. Go to: `C:\xampp\htdocs\resort_booking_v2\`
3. Make sure these files/folders exist:
   - ✅ All `.php` files
   - ✅ `images/` folder (with all room images inside)
   - ✅ `database_backup_*.sql` file (from Step 2)
   - ✅ `import_database.php` file
   - ✅ `config.php` file

### Step 4: Copy Everything

**Choose your transfer method:**

**Method 1: USB Drive**
1. Insert USB drive
2. Copy the entire `resort_booking_v2` folder to USB
3. Safely eject USB drive

**Method 2: Cloud Storage (Google Drive, Dropbox, OneDrive)**
1. Upload the entire `resort_booking_v2` folder
2. Share/sync with yourself
3. Download on the new device

**Method 3: Network Share**
1. Right-click the folder → Properties → Sharing
2. Share it on the network
3. Access from new device using `\\ComputerName\resort_booking_v2`

**Method 4: Compressed File**
1. Right-click `resort_booking_v2` folder
2. Send to → Compressed (zipped) folder
3. Transfer the .zip file
4. Extract on new device

---

## 💻 PART 2: SETUP ON NEW DEVICE (Device B)

### Step 5: Install XAMPP (If Not Already Installed)

1. Download XAMPP from: https://www.apachefriends.org/
2. Run the installer
3. Install to: `C:\xampp\`
4. Keep all default settings
5. Finish installation

### Step 6: Copy Project Files

1. Open File Explorer on the new device
2. Navigate to: `C:\xampp\htdocs\`
3. **Paste** the `resort_booking_v2` folder here
4. Final location should be: `C:\xampp\htdocs\resort_booking_v2\`

### Step 7: Start XAMPP Services

1. Open **XAMPP Control Panel** (Run as Administrator)
2. Click **Start** next to **Apache** - wait for GREEN
3. Click **Start** next to **MySQL** - wait for GREEN
4. Both should now be running

**If MySQL won't start:**
- Another program might be using port 3306
- Try restarting your computer
- Check MYSQL_FIX_GUIDE.md for solutions

### Step 8: Import the Database

**Option A: Use Import Script (Easiest)**

1. Open browser on new device
2. Go to:
   ```
   http://localhost/resort_booking_v2/import_database.php
   ```
3. You should see your backup file listed
4. Click **Import Database Now** button
5. Wait for success message
6. Done!

**Option B: Use phpMyAdmin**

1. Open browser and go to:
   ```
   http://localhost/phpmyadmin
   ```
2. Click **New** on left sidebar
3. Create database named: `resort_booking_v2`
4. Click on the database name
5. Click **Import** tab
6. Click **Choose File**
7. Select your `database_backup_*.sql` file
8. Scroll down and click **Go**
9. Wait for "Import has been successfully finished"

**Option C: Copy Database Folder (If you used Option C in Step 2)**

1. In XAMPP Control Panel, click **Stop** next to MySQL
2. Open File Explorer and go to: `C:\xampp\mysql\data\`
3. Paste the `resort_booking_v2` folder here
4. Go back to XAMPP Control Panel
5. Click **Start** next to MySQL

---

## ✅ PART 3: VERIFY EVERYTHING WORKS

### Step 9: Test the Website

Open these pages in your browser to confirm everything works:

**1. Check Database:**
```
http://localhost/resort_booking_v2/check_db.php
```
Should show:
- ✅ Database connection successful
- ✅ All tables exist
- ✅ Shows number of rooms

**2. View Rooms Page:**
```
http://localhost/resort_booking_v2/rooms.php
```
Should show:
- ✅ Same rooms as Device A
- ✅ Room images display correctly
- ✅ All details match

**3. View Home Page:**
```
http://localhost/resort_booking_v2/index.php
```
Should show:
- ✅ Website loads
- ✅ Resort images visible

**4. Test Login (if you had an account):**
```
http://localhost/resort_booking_v2/login.php
```
Try logging in with your previous credentials

### Step 10: Final Checks

Compare Device A and Device B:

| What to Check | Device A | Device B | Status |
|---------------|----------|----------|--------|
| Number of rooms | Count them | Should match | ✅ |
| Room images | Check images folder | Should be same | ✅ |
| Room prices | Note prices | Should match | ✅ |
| User accounts | Count users | Should match | ✅ |
| Bookings | Check bookings | Should match | ✅ |

---

## 🎉 SUCCESS!

If all steps worked, you now have:
- ✅ Exact same rooms on both devices
- ✅ Same images displaying
- ✅ Same database content
- ✅ Working website

---

## ⚠️ TROUBLESHOOTING

### Problem: "No rooms showing on Device B"

**Solution:**
1. Go to: `http://localhost/resort_booking_v2/check_db.php`
2. Check how many rooms exist
3. If 0 rooms, re-import database using Step 8

### Problem: "Images not showing"

**Solution:**
1. Check if `images/` folder exists at: `C:\xampp\htdocs\resort_booking_v2\images\`
2. Check if image files are inside (standardroom1.jpg, etc.)
3. If missing, copy images folder again from Device A

### Problem: "Database connection error"

**Solution:**
1. Check if MySQL is running in XAMPP Control Panel
2. Make sure database is named exactly: `resort_booking_v2`
3. Try importing database again

### Problem: "Page not found / 404 error"

**Solution:**
1. Check Apache is running (GREEN in XAMPP)
2. Verify folder location: `C:\xampp\htdocs\resort_booking_v2\`
3. Try: `http://localhost/resort_booking_v2/index.php`

### Problem: "Different number of rooms on Device B"

**Solution:**
1. You imported the database before adding more rooms
2. On Device A, export database again (Step 2)
3. On Device B, import the NEW backup file
4. This will update Device B with latest data

---

## 📝 QUICK REFERENCE

### Important URLs:
- Export Database: `http://localhost/resort_booking_v2/export_database.php`
- Import Database: `http://localhost/resort_booking_v2/import_database.php`
- Check Database: `http://localhost/resort_booking_v2/check_db.php`
- View Rooms: `http://localhost/resort_booking_v2/rooms.php`
- phpMyAdmin: `http://localhost/phpmyadmin`

### Important Folders:
- Project folder: `C:\xampp\htdocs\resort_booking_v2\`
- Images folder: `C:\xampp\htdocs\resort_booking_v2\images\`
- Database folder: `C:\xampp\mysql\data\resort_booking_v2\`

### Files to Transfer:
- ✅ All PHP files
- ✅ images/ folder
- ✅ database_backup_*.sql file
- ✅ config.php

---

## 💡 PRO TIPS

### Tip 1: Keep Backups
Export database regularly:
- Before making major changes
- Before transferring to new device
- Weekly backups of important data

### Tip 2: Sync Multiple Devices
To keep 3+ devices in sync:
- Export from Device A
- Import to Device B, C, D
- Repeat when Device A has updates

### Tip 3: Version Control
For developers:
- Use Git to track code changes
- Keep database backups separate
- Use .gitignore for database files

### Tip 4: Cloud Database
For permanent solution:
- Host database on cloud server
- All devices connect to same database
- No more export/import needed

---

## 🆘 STILL NEED HELP?

1. Check `MYSQL_FIX_GUIDE.md` for MySQL issues
2. Check `TRANSFER_GUIDE.md` for detailed explanations
3. Run `check_db.php` to diagnose database issues
4. Make sure XAMPP ports (80, 443, 3306) are not blocked

---

**That's it! Your resort booking system should now work identically on both devices!** 🎊
