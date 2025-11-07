# Complete Installation & Deployment Guide

## 📦 System Requirements

### Minimum Requirements
- **PHP:** 7.4 or higher
- **MySQL:** 5.7 or higher
- **Web Server:** Apache 2.4+ / Nginx 1.18+ / PHP Built-in
- **RAM:** 512MB minimum
- **Disk Space:** 50MB
- **Browser:** Modern browser (Chrome, Firefox, Edge, Safari)

### Recommended Requirements
- **PHP:** 8.0+
- **MySQL:** 8.0+
- **RAM:** 1GB+
- **SSL Certificate:** For HTTPS

---

## 🔧 Installation Methods

Choose one of the following installation methods:

### Method 1: XAMPP (Recommended for Beginners)

#### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP to `C:\xampp` (Windows) or `/Applications/XAMPP` (Mac)
3. Launch XAMPP Control Panel

#### Step 2: Start Services
1. Click "Start" for **Apache**
2. Click "Start" for **MySQL**
3. Verify green status indicators

#### Step 3: Deploy Application
1. Copy the entire `NDT` folder to:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`

2. Final path should be:
   ```
   C:\xampp\htdocs\NDT\
   ```

#### Step 4: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Database name: `event_management`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"

#### Step 5: Import Schema
1. Click on `event_management` database
2. Click "Import" tab
3. Click "Choose File"
4. Select: `C:\xampp\htdocs\NDT\database\schema.sql`
5. Click "Go" at the bottom
6. Wait for "Import has been successfully finished"

#### Step 6: Configure Database Connection
1. Open: `C:\xampp\htdocs\NDT\config\database.php`
2. Verify settings (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'event_management');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Empty for XAMPP
   ```
3. Save file

#### Step 7: Access Application
1. Open browser
2. Navigate to: `http://localhost/NDT/`
3. You should see the homepage!

---

### Method 2: WAMP Server

#### Installation Steps
1. Download WAMP from http://www.wampserver.com/
2. Install WAMP to `C:\wamp64`
3. Launch WAMP
4. Wait for green icon in system tray

#### Deploy Application
1. Copy `NDT` folder to: `C:\wamp64\www\`
2. Open: `http://localhost/phpmyadmin`
3. Create database: `event_management`
4. Import: `database/schema.sql`
5. Access: `http://localhost/NDT/`

---

### Method 3: PHP Built-in Server (Development)

#### Requirements
- PHP installed and in system PATH
- MySQL service running

#### Steps
1. Open Command Prompt/Terminal
2. Navigate to project directory:
   ```bash
   cd e:\NDT
   ```

3. Start PHP server:
   ```bash
   php -S localhost:8000
   ```

4. Import database (using MySQL command line):
   ```bash
   mysql -u root -p
   CREATE DATABASE event_management;
   USE event_management;
   SOURCE database/schema.sql;
   exit;
   ```

5. Configure `config/database.php` with your MySQL credentials

6. Access: `http://localhost:8000/`

---

### Method 4: Production Server (Linux/cPanel)

#### Step 1: Upload Files
Using FTP/SFTP or cPanel File Manager:
1. Upload all files to `public_html` or `www` directory
2. Maintain folder structure

#### Step 2: Create Database
In cPanel:
1. Go to "MySQL Databases"
2. Create new database: `username_event_management`
3. Create MySQL user with password
4. Grant ALL PRIVILEGES to user

#### Step 3: Import Database
1. Go to phpMyAdmin
2. Select your database
3. Import `database/schema.sql`

#### Step 4: Configure Database
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'username_event_management');
define('DB_USER', 'username_dbuser');
define('DB_PASS', 'your_password');
```

#### Step 5: Set Permissions
```bash
chmod 755 admin/ auth/ events/ api/
chmod 644 config/database.php
chmod 644 *.php
```

#### Step 6: Enable SSL (Recommended)
1. Install SSL certificate (Let's Encrypt free)
2. Force HTTPS in `.htaccess`:
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

---

## 🔐 Post-Installation Security

### Change Default Admin Password

1. Login as admin:
   - Email: admin@university.edu
   - Password: admin12345

2. Go to MySQL or phpMyAdmin

3. Run this query (replace 'NewPassword123'):
   ```sql
   UPDATE users 
   SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
   WHERE email = 'admin@university.edu';
   ```
   
   Or generate new hash in PHP:
   ```php
   echo password_hash('NewPassword123', PASSWORD_DEFAULT);
   ```

### Secure Configuration

1. **Disable Error Display (Production):**
   ```php
   // In config/database.php
   ini_set('display_errors', 0);
   error_reporting(0);
   ```

2. **Protect Config Files:**
   ```apache
   # In .htaccess
   <FilesMatch "^(database|functions)\.php$">
       Order allow,deny
       Deny from all
   </FilesMatch>
   ```

3. **Enable HTTPS Only:**
   ```php
   // In config/functions.php
   if (!isset($_SERVER['HTTPS'])) {
       header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
       exit();
   }
   ```

---

## ✅ Verification Checklist

After installation, verify:

- [ ] Homepage loads without errors
- [ ] Can access phpMyAdmin
- [ ] Database `event_management` exists
- [ ] 3 tables created (users, events, registrations)
- [ ] Sample data imported (5 events, 1 admin user)
- [ ] Can login with admin@university.edu / admin123
- [ ] No PHP errors displayed
- [ ] CSS styles loading correctly
- [ ] JavaScript working (open browser console)
- [ ] Can create new user account
- [ ] Can browse events
- [ ] Can register for event

---

## 🐛 Troubleshooting Common Issues

### Issue 1: "Connection Error" or "Database Error"

**Cause:** Database credentials incorrect

**Solution:**
1. Check MySQL is running
2. Verify `config/database.php` settings
3. Test MySQL connection:
   ```bash
   mysql -u root -p
   ```
4. Ensure database `event_management` exists

---

### Issue 2: "404 Not Found" on all pages

**Cause:** Web server configuration

**XAMPP Solution:**
1. Ensure Apache is running
2. Check path is correct: `htdocs/NDT/`
3. Access: `http://localhost/NDT/` (not `http://localhost/`)

**PHP Built-in Server:**
```bash
php -S localhost:8000 -t .
```

---

### Issue 3: CSS/JavaScript not loading

**Cause:** Incorrect base path

**Solution:**
1. Check .htaccess is present
2. Verify file paths in HTML
3. Clear browser cache (Ctrl+Shift+Delete)
4. Check browser console for 404 errors

---

### Issue 4: "Permission Denied" errors

**Linux Solution:**
```bash
sudo chown -R www-data:www-data /var/www/html/NDT
sudo chmod -R 755 /var/www/html/NDT
sudo chmod 644 /var/www/html/NDT/config/*.php
```

---

### Issue 5: Session errors

**Solution:**
1. Check PHP session save path is writable:
   ```php
   echo session_save_path();
   ```
2. Create directory if needed:
   ```bash
   mkdir /tmp/php_sessions
   chmod 777 /tmp/php_sessions
   ```

---

### Issue 6: Import SQL fails

**Solution:**
1. Check file upload limit in phpMyAdmin
2. Import via command line:
   ```bash
   mysql -u root -p event_management < database/schema.sql
   ```
3. Or manually copy-paste SQL queries

---

## 🔄 Database Backup & Restore

### Backup Database
```bash
mysqldump -u root -p event_management > backup_$(date +%Y%m%d).sql
```

### Restore Database
```bash
mysql -u root -p event_management < backup_20251107.sql
```

### Automated Backup (Linux)
Create cron job:
```bash
0 2 * * * mysqldump -u root -pYOURPASS event_management > /backups/event_$(date +\%Y\%m\%d).sql
```

---

## 🚀 Performance Optimization

### Enable PHP OpCache
In `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
```

### Enable MySQL Query Cache
In `my.cnf`:
```ini
query_cache_type=1
query_cache_size=64M
```

### Enable Gzip Compression
In `.htaccess`:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css text/javascript application/javascript
</IfModule>
```

---

## 📊 Monitoring & Logs

### PHP Error Log
Location: `C:\xampp\apache\logs\error.log`

### MySQL Error Log
Location: `C:\xampp\mysql\data\mysql_error.log`

### Apache Access Log
Location: `C:\xampp\apache\logs\access.log`

---

## 🔧 Configuration Options

### Email Configuration (Optional)

For email confirmations, add to `config/functions.php`:

```php
function sendEmail($to, $subject, $message) {
    $headers = "From: noreply@youruniversity.edu\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}
```

### Timezone Configuration

In `config/database.php`:
```php
date_default_timezone_set('Asia/Manila'); // Change to your timezone
```

---

## 📱 Mobile App Integration (Future)

The system provides JSON APIs for mobile app integration:

### Available Endpoints
- `GET /api/search-events.php` - Search events
- `GET /api/event-stats.php?id={id}` - Event statistics
- `POST /api/register-event.php` - Register for event

### Authentication
Use session-based auth or implement JWT tokens

---

## 🎓 Educational Notes

### For Instructors
- Code includes extensive comments
- Follows PHP best practices
- Security features documented
- Can be used as teaching material

### For Students
- Study the code structure
- Understand MVC pattern
- Learn security practices
- Practice debugging

---

## 📞 Support & Maintenance

### Regular Maintenance Tasks
- [ ] Weekly database backup
- [ ] Monthly security updates
- [ ] Review error logs
- [ ] Update PHP/MySQL versions
- [ ] Monitor disk space

### Security Updates
1. Keep PHP updated
2. Keep MySQL updated
3. Review and update dependencies
4. Monitor for vulnerabilities

---

## ✅ Installation Complete!

Your Student Event Management System is now installed and ready to use!

### Next Steps:
1. Login as admin
2. Change default password
3. Create test events
4. Create test user accounts
5. Test all features
6. Customize as needed

### Quick Links:
- **Homepage:** http://localhost/NDT/
- **Admin Login:** http://localhost/NDT/auth/login.php
- **phpMyAdmin:** http://localhost/phpmyadmin
- **Documentation:** README.md

---

**Installation Complete! 🎉**

For questions or issues, refer to the README.md and TROUBLESHOOTING guide.
