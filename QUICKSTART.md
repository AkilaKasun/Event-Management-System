# Student Event Management System - Quick Start Guide

## 🚀 Getting Started in 5 Minutes

### Step 1: Setup Database (2 minutes)

1. Open **phpMyAdmin** or **MySQL Workbench**
2. Create a new database named `event_management`
3. Import the schema:
   - Click on the database
   - Go to "Import" tab
   - Select `database/schema.sql`
   - Click "Go"

**OR** using command line:
```bash
mysql -u root -p
CREATE DATABASE event_management;
USE event_management;
SOURCE database/schema.sql;
```

### Step 2: Configure Database Connection (30 seconds)

Edit `config/database.php`:
```php
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', '');          // Your MySQL password (if any)
```

### Step 3: Start the Application (1 minute)

**Option A - XAMPP/WAMP:**
1. Copy project to `htdocs` or `www` folder
2. Start Apache and MySQL
3. Visit: `http://localhost/NDT/`

**Option B - PHP Built-in Server:**
```bash
cd e:\NDT
php -S localhost:8000
```
Visit: `http://localhost:8000/`

### Step 4: Login and Explore (1 minute)

**Admin Access:**
- URL: `http://localhost:8000/auth/login.php`
- Email: `admin@university.edu`
- Password: `admin123`

**Student Access:**
- Click "Register" and create a new account

## ✅ What to Test

### As Student User:
1. ✅ Register a new account
2. ✅ Login with your credentials
3. ✅ Browse events on the Events page
4. ✅ View event details
5. ✅ Register for an event
6. ✅ Check "My Events" page
7. ✅ Try the AJAX search at `/events/search-ajax.php`

### As Admin User:
1. ✅ Login with admin credentials
2. ✅ View Admin Dashboard
3. ✅ Create a new event
4. ✅ Edit an existing event
5. ✅ View Analytics Dashboard
6. ✅ Check participant lists
7. ✅ Manage users

## 🎯 Key Features to Demonstrate

### Front-End (HTML/CSS/JavaScript)
- **Responsive Design:** Resize browser to see mobile layout
- **Form Validation:** Try submitting empty forms
- **AJAX Search:** Type in search box for real-time results
- **Interactive UI:** Hover effects, animations, modals

### Back-End (PHP/MySQL)
- **Authentication:** Secure login/logout
- **CRUD Operations:** Create, edit, delete events
- **Database Queries:** All data from MySQL
- **Session Management:** User state maintained

### Security Features
- **Password Hashing:** Passwords stored securely
- **SQL Injection Protection:** Prepared statements
- **Input Sanitization:** All inputs cleaned
- **Access Control:** Admin-only pages protected

## 📊 Sample Data Included

The database schema includes:
- 1 Admin user
- 5 Sample events
- Various categories (Workshop, Hackathon, Seminar, etc.)

## 🐛 Common Issues & Solutions

### "Connection Error"
**Problem:** Database not connecting  
**Solution:** Check MySQL is running and credentials in `config/database.php`

### "404 Not Found"
**Problem:** Page not loading  
**Solution:** Ensure you're in the correct directory and server is running

### "Session Error"
**Problem:** Login not working  
**Solution:** Clear browser cookies and try again

### "Permission Denied"
**Problem:** Cannot write files  
**Solution:** Check folder permissions (755 for folders, 644 for files)

## 📁 Important Files Reference

| File | Purpose |
|------|---------|
| `index.php` | Homepage |
| `auth/login.php` | Login page |
| `auth/register.php` | Registration |
| `events/index.php` | Event listing |
| `events/details.php` | Event details |
| `admin/dashboard.php` | Admin panel |
| `admin/analytics.php` | Statistics |
| `database/schema.sql` | Database structure |

## 🎨 Customization

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #2563eb;  /* Change this */
    --secondary-color: #10b981; /* And this */
}
```

### Add More Events
Login as admin → Events → Create New Event

### Modify Database
Edit `database/schema.sql` and re-import

## 📞 Quick Help

- **Forgot admin password?** Re-import `database/schema.sql`
- **Need to reset?** Drop database and re-import schema
- **Want more users?** Use registration page
- **Need sample data?** Schema includes 5 events

## 🎓 Assignment Checklist

- ✅ HTML5 structure
- ✅ CSS3 responsive design
- ✅ JavaScript validation
- ✅ PHP backend
- ✅ MySQL database (3 tables)
- ✅ CRUD operations
- ✅ User authentication
- ✅ Prepared statements
- ✅ AJAX functionality
- ✅ Analytics dashboard

## 🎉 You're Ready!

Everything is set up and ready to demonstrate. Explore the application and test all features!

**Happy Coding! 🚀**
