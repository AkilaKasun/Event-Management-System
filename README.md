# Student Event Management System

A comprehensive web application for managing student events at universities. Built with HTML5, CSS3, JavaScript, PHP, and MySQL.

## 📋 Features

### Front-End Features
- ✅ Responsive design with CSS3 media queries
- ✅ Client-side form validation using JavaScript
- ✅ Interactive DOM manipulation
- ✅ AJAX-powered search and filtering
- ✅ Real-time event updates
- ✅ Mobile-friendly navigation

### Back-End Features
- ✅ Secure user authentication with password hashing
- ✅ Session management
- ✅ Event CRUD operations (Create, Read, Update, Delete)
- ✅ Role-based access control (Admin/Student)
- ✅ PDO prepared statements for SQL injection prevention
- ✅ CSRF protection
- ✅ Input sanitization

### Database Features
- ✅ Three relational tables (users, events, registrations)
- ✅ Foreign key relationships
- ✅ Cascading deletes
- ✅ Indexed columns for performance
- ✅ Transaction support

### Additional Features
- ✅ Real-time AJAX search and filtering
- ✅ Analytics dashboard with statistics
- ✅ Event capacity management
- ✅ Registration tracking
- ✅ User profile management
- ✅ Flash messaging system

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or XAMPP/WAMP
- Web browser

### Step 1: Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   Or copy the contents of `database/schema.sql` and execute in phpMyAdmin

3. The default admin credentials will be created:
   - **Email:** admin@university.edu
   - **Password:** admin123

### Step 2: Configuration

1. Edit `config/database.php` and update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'event_management');
   define('DB_USER', 'root');        // Your MySQL username
   define('DB_PASS', '');            // Your MySQL password
   ```

### Step 3: Web Server Setup

#### Option A: Using XAMPP/WAMP
1. Copy the project folder to `htdocs` (XAMPP) or `www` (WAMP)
2. Start Apache and MySQL services
3. Access the application at: `http://localhost/NDT/`

#### Option B: Using PHP Built-in Server
1. Open terminal/command prompt in the project directory
2. Run: `php -S localhost:8000`
3. Access the application at: `http://localhost:8000/`

#### Option C: Production Server
1. Upload files to your web server
2. Ensure the web root points to the project directory
3. Configure .htaccess if using Apache

## 📁 Project Structure

```
NDT/
├── admin/                      # Admin panel files
│   ├── dashboard.php          # Admin dashboard
│   ├── analytics.php          # Analytics and statistics
│   ├── users.php              # User management
│   └── events/                # Event management
│       ├── create.php         # Create event
│       ├── edit.php           # Edit event
│       ├── delete.php         # Delete event
│       └── manage.php         # Manage all events
├── api/                       # AJAX API endpoints
│   ├── search-events.php      # Event search API
│   ├── event-stats.php        # Event statistics API
│   └── register-event.php     # Event registration API
├── assets/                    # Static assets
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   └── js/
│       ├── app.js             # Main JavaScript
│       └── ajax.js            # AJAX functionality
├── auth/                      # Authentication
│   ├── login.php              # Login page
│   ├── register.php           # Registration page
│   ├── logout.php             # Logout handler
│   └── profile.php            # User profile
├── config/                    # Configuration files
│   ├── database.php           # Database connection
│   └── functions.php          # Helper functions
├── database/                  # Database files
│   └── schema.sql             # Database schema
├── events/                    # Event pages
│   ├── index.php              # Event listing
│   ├── details.php            # Event details
│   ├── my-events.php          # User's events
│   ├── search-ajax.php        # AJAX search demo
│   └── cancel-registration.php
├── includes/                  # Reusable components
│   ├── navbar.php             # Navigation bar
│   └── footer.php             # Footer
├── index.php                  # Home page
└── README.md                  # This file
```

## 👤 Default User Accounts

### Admin Account
- **Email:** admin@university.edu
- **Password:** admin123
- **Access:** Full system access, event management, analytics

### Test Student Account
You can create student accounts through the registration page.

## 🎯 Key Functionalities

### For Students
1. **User Registration:** Create account with student ID
2. **Browse Events:** View all upcoming and past events
3. **Search & Filter:** Find events by keyword, category, or status
4. **Event Registration:** Register for events with capacity management
5. **My Events:** Track registered events and participation history
6. **Profile Management:** View and manage personal information

### For Administrators
1. **Dashboard:** Overview of system statistics
2. **Event Management:** Create, edit, update, and delete events
3. **User Management:** View all registered users
4. **Analytics:** Detailed statistics and trends
5. **Participant Lists:** View registered participants for each event

## 🔒 Security Features

- **Password Hashing:** Using PHP password_hash() with bcrypt
- **Prepared Statements:** PDO with parameterized queries
- **Input Sanitization:** All user inputs are sanitized
- **Session Management:** Secure session handling
- **CSRF Protection:** Token-based protection for forms
- **SQL Injection Prevention:** Prepared statements throughout
- **XSS Prevention:** Output escaping with htmlspecialchars()

## 📊 Technologies Used

### Front-End
- HTML5
- CSS3 (Custom responsive framework)
- JavaScript (ES6+)
- AJAX (XMLHttpRequest & Fetch API)

### Back-End
- PHP 7.4+
- MySQL 5.7+
- PDO (PHP Data Objects)

### Design Patterns
- MVC-inspired structure
- Repository pattern for database
- Helper functions for reusability
- Responsive design patterns

## 🧪 Testing the Application

### Test Scenarios

1. **User Registration**
   - Go to Register page
   - Fill in all required fields
   - Submit and verify account creation

2. **Event Browsing**
   - Browse events on the listing page
   - Use search and filters
   - View event details

3. **Event Registration**
   - Login as student
   - Browse events
   - Register for an event
   - Check "My Events" page

4. **Admin Functions**
   - Login as admin
   - Create a new event
   - Edit existing event
   - View analytics dashboard
   - Check participant lists

5. **AJAX Features**
   - Visit `/events/search-ajax.php`
   - Type in search box (real-time results)
   - Change filters (instant updates)

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL service is running
- Check database credentials in `config/database.php`
- Ensure database exists and schema is imported

### 404 Errors
- Check web server configuration
- Verify file paths are correct
- Ensure mod_rewrite is enabled (if using .htaccess)

### Session Issues
- Check PHP session configuration
- Ensure cookies are enabled in browser
- Verify session save path is writable

## 📄 Assignment Requirements Met

✅ **ILO 1:** Responsive web pages with HTML5 and CSS3  
✅ **ILO 2:** Client-side validation and DOM manipulation  
✅ **ILO 3:** Server-side processing with PHP and sessions  
✅ **ILO 4:** Relational database design with MySQL  
✅ **ILO 5:** Full-stack integration  
✅ **ILO 6:** Code modularity and security  

### Optional Features Implemented
✅ Search and filter events  
✅ Dynamic content with AJAX  
✅ Analytics dashboard  
✅ Email-ready structure (confirmation framework in place)  

## 📞 Support

For issues or questions about the implementation, please refer to the inline code comments throughout the application.

## 📝 License

This project is created for educational purposes as part of a university assignment.

---

**Developed by:** Student Event Management Team  
**Date:** November 2025  
**Version:** 1.0.0
