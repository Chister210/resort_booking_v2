# MySQL Won't Start - Quick Fix Guide

## The Problem
MySQL in XAMPP is not starting, which prevents database export/import.

## Solution 1: Start MySQL via XAMPP Control Panel

1. **Close any running MySQL processes**
2. **Open XAMPP Control Panel** (as Administrator if needed)
   - Right-click XAMPP Control Panel icon
   - Select "Run as Administrator"
3. **Click "Start" button next to MySQL**
4. **Wait for it to turn green**

## Solution 2: Check if Port 3306 is Blocked

Another program might be using MySQL's port:

```powershell
netstat -ano | findstr :3306
```

If you see output, another program is using port 3306. Common culprits:
- Another MySQL installation
- SQL Server
- Oracle Database

**Fix:** Stop the other program or change MySQL port in `C:\xampp\mysql\bin\my.ini`

## Solution 3: Fix MySQL Data Corruption

If MySQL crashed, the data files might be corrupt:

1. **Backup your data folder:**
   ```
   Copy C:\xampp\mysql\data to C:\xampp\mysql\data_backup
   ```

2. **Delete log files:**
   ```powershell
   Remove-Item C:\xampp\mysql\data\ib_logfile* -Force
   ```

3. **Try starting MySQL again**

## Solution 4: Use phpMyAdmin Alternative

If MySQL won't start at all, try these alternatives:

### Method A: Copy Database Files Directly
Instead of exporting SQL, copy the raw database folder:

**On Current Device:**
```
Copy this folder:
C:\xampp\mysql\data\resort_booking_v2\

To:
C:\xampp\htdocs\resort_booking_v2\database_files\
```

**On New Device:**
```
Stop MySQL first!
Copy from: C:\xampp\htdocs\resort_booking_v2\database_files\
To: C:\xampp\mysql\data\resort_booking_v2\
Start MySQL
```

### Method B: Wait Until MySQL Works
Fix MySQL first, then use export_database.php

## Quick Commands to Try

### Check MySQL Status:
```powershell
netstat -ano | findstr :3306
```

### Start MySQL (from XAMPP folder):
```powershell
cd C:\xampp
.\mysql_start.bat
```

### Check MySQL Error Log:
```powershell
Get-Content C:\xampp\mysql\data\*.err -Tail 50
```

## After MySQL Starts

Once MySQL is running, you can:

1. Visit: http://localhost/resort_booking_v2/export_database.php
2. Export your database
3. Transfer to new device with confidence

## Still Not Working?

Try phpMyAdmin when MySQL is working:
- http://localhost/phpmyadmin
- Manual export from there
