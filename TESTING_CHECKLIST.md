# Testing Checklist for Student Event Management System

## 🧪 Complete Testing Guide

Use this checklist to verify all features are working correctly.

---

## 📋 Pre-Testing Setup

- [ ] Database imported successfully
- [ ] Database credentials configured correctly
- [ ] Web server running (Apache/PHP built-in server)
- [ ] MySQL service running
- [ ] Browser opened and ready

---

## 🏠 Homepage Testing

**URL:** `http://localhost:8000/index.php`

- [ ] Page loads without errors
- [ ] Statistics display correctly
- [ ] Featured events shown
- [ ] Navigation bar displays
- [ ] Footer displays
- [ ] "Get Started" button visible (if not logged in)
- [ ] Responsive on mobile (resize browser)

---

## 👤 User Registration Testing

**URL:** `http://localhost:8000/auth/register.php`

### Valid Registration
- [ ] Fill all fields correctly
- [ ] Password matches confirmation
- [ ] Email format is valid
- [ ] Submit form
- [ ] Success message displays
- [ ] Redirected to login page

### Validation Testing
- [ ] Submit empty form → Shows errors
- [ ] Invalid email format → Shows error
- [ ] Password < 6 characters → Shows error
- [ ] Passwords don't match → Shows error
- [ ] Duplicate email → Shows error
- [ ] Duplicate student ID → Shows error

**Test Data:**
```
Name: John Student
Email: john@university.edu
Student ID: STU001
Contact: 1234567890
Password: password123
```

---

## 🔐 Login Testing

**URL:** `http://localhost:8000/auth/login.php`

### Admin Login
- [ ] Email: `admin@university.edu`
- [ ] Password: `admin123`
- [ ] Login successful
- [ ] Redirected to admin dashboard
- [ ] Admin menu items visible

### Student Login
- [ ] Use registered student credentials
- [ ] Login successful
- [ ] Redirected to events page
- [ ] Student menu items visible

### Invalid Login
- [ ] Wrong email → Error message
- [ ] Wrong password → Error message
- [ ] Empty fields → Error message

---

## 📅 Event Browsing (Student)

**URL:** `http://localhost:8000/events/index.php`

### Event Listing
- [ ] All events display correctly
- [ ] Event cards show: title, date, time, venue
- [ ] Category badges visible
- [ ] Spots available shown
- [ ] "View Details" buttons work

### Search & Filter
- [ ] Search by keyword works
- [ ] Filter by category works
- [ ] Filter by status works
- [ ] Combined filters work
- [ ] "Clear Filters" resets search

**Test Search Terms:**
- "Workshop"
- "Hackathon"
- "Development"

---

## 🔍 AJAX Search Testing

**URL:** `http://localhost:8000/events/search-ajax.php`

- [ ] Page loads with all events
- [ ] Type in search box → Results update in real-time
- [ ] No page refresh occurs
- [ ] Loading spinner shows briefly
- [ ] Empty search shows all events
- [ ] Category filter updates results
- [ ] Status filter updates results
- [ ] Multiple filters work together

**Test:** Type "Web" slowly and watch results update

---

## 📝 Event Details & Registration

**URL:** Click any event "View Details"

### Event Details Page
- [ ] Full event information displays
- [ ] Date and time formatted correctly
- [ ] Venue shown
- [ ] Description visible
- [ ] Spots available calculated
- [ ] Registration button visible (if logged in)

### Event Registration (Student)
- [ ] Click "Register for Event"
- [ ] Success message displays
- [ ] Button changes to "Registered"
- [ ] Cannot register twice
- [ ] Capacity decreases

### Capacity Testing
- [ ] Register multiple accounts
- [ ] Register for same event
- [ ] Watch capacity decrease
- [ ] When full, shows "Fully Booked"

---

## 👨‍🎓 My Events Page (Student)

**URL:** `http://localhost:8000/events/my-events.php`

- [ ] Only registered events show
- [ ] Upcoming events section displays
- [ ] Past events section displays
- [ ] Statistics cards show correct counts
- [ ] "Cancel Registration" button works
- [ ] Confirmation dialog appears
- [ ] Event removed after cancellation

---

## 👨‍💼 Admin Dashboard Testing

**URL:** `http://localhost:8000/admin/dashboard.php`

### Dashboard Overview
- [ ] Statistics cards display
- [ ] Total events count correct
- [ ] Total users count correct
- [ ] Total registrations correct
- [ ] Recent registrations list shows
- [ ] Popular events list shows
- [ ] Quick action buttons work

---

## ➕ Create Event (Admin)

**URL:** `http://localhost:8000/admin/events/create.php`

### Valid Event Creation
- [ ] Fill all required fields
- [ ] Select category from dropdown
- [ ] Set future date
- [ ] Set time
- [ ] Submit form
- [ ] Success message displays
- [ ] Redirected to manage events
- [ ] New event appears in list

### Validation Testing
- [ ] Empty title → Error
- [ ] Empty description → Error
- [ ] Past date → Error
- [ ] Empty venue → Error

**Test Event Data:**
```
Title: Test Workshop
Description: A test event for validation
Date: [Future date]
Time: 14:00
Venue: Test Lab
Organizer: Test Department
Category: Workshop
Max Participants: 50
```

---

## ✏️ Edit Event (Admin)

**URL:** `http://localhost:8000/admin/events/manage.php` → Click "Edit"

- [ ] Event data pre-filled in form
- [ ] Modify title
- [ ] Change date/time
- [ ] Update description
- [ ] Submit form
- [ ] Success message displays
- [ ] Changes reflected in event list
- [ ] Changes visible on event details page

---

## 🗑️ Delete Event (Admin)

**URL:** `http://localhost:8000/admin/events/manage.php` → Click "Delete"

- [ ] Confirmation dialog appears
- [ ] Click "OK" to confirm
- [ ] Success message displays
- [ ] Event removed from list
- [ ] Associated registrations deleted (cascade)

---

## 📊 Analytics Dashboard (Admin)

**URL:** `http://localhost:8000/admin/analytics.php`

### Statistics Display
- [ ] Key metrics cards show
- [ ] Events by status chart displays
- [ ] Events by category chart displays
- [ ] Registration trends graph shows
- [ ] Most popular events table populated
- [ ] Most active users table populated

### Data Accuracy
- [ ] Create new event → Stats update
- [ ] Register for event → Stats update
- [ ] Check registration trends
- [ ] Verify fill rates calculate correctly

---

## 👥 User Management (Admin)

**URL:** `http://localhost:8000/admin/users.php`

- [ ] All users listed in table
- [ ] User details displayed (name, email, student ID)
- [ ] Contact information shown
- [ ] Role badges (Admin/Student) display
- [ ] Registration count shown for each user
- [ ] Join date displayed

---

## 🔒 Security Testing

### Authentication
- [ ] Access admin page without login → Redirected
- [ ] Access admin page as student → Redirected
- [ ] Logout works correctly
- [ ] Session persists across pages
- [ ] Cannot access protected routes

### SQL Injection Testing
- [ ] Try login with: `' OR '1'='1`
- [ ] Try search with SQL commands
- [ ] No SQL errors displayed
- [ ] Prepared statements prevent injection

### XSS Testing
- [ ] Try entering: `<script>alert('XSS')</script>`
- [ ] Script should not execute
- [ ] Output escaped correctly

---

## 📱 Responsive Design Testing

### Desktop (1200px+)
- [ ] 4-column grid for statistics
- [ ] 3-column grid for events
- [ ] Full navigation menu
- [ ] All elements aligned properly

### Tablet (768px - 1199px)
- [ ] 2-column grids
- [ ] Navigation still horizontal
- [ ] Cards stack appropriately

### Mobile (<768px)
- [ ] Single column layout
- [ ] Hamburger menu appears
- [ ] Mobile menu toggles
- [ ] Touch-friendly buttons
- [ ] Tables scroll horizontally
- [ ] Forms full-width

**Test:** Resize browser or use Developer Tools

---

## 🌐 Browser Compatibility

Test in multiple browsers:

### Chrome
- [ ] All features work
- [ ] No console errors
- [ ] Animations smooth

### Firefox
- [ ] All features work
- [ ] No console errors
- [ ] Layout correct

### Edge
- [ ] All features work
- [ ] No console errors

### Safari (if available)
- [ ] All features work

---

## ⚡ Performance Testing

- [ ] Page loads < 3 seconds
- [ ] AJAX requests fast
- [ ] No lag when typing in search
- [ ] Images load properly
- [ ] No JavaScript errors in console
- [ ] CSS styles applied correctly

---

## 🔄 User Flow Testing

### Complete Student Journey
1. [ ] Visit homepage
2. [ ] Click "Register"
3. [ ] Create account
4. [ ] Login
5. [ ] Browse events
6. [ ] Search for event
7. [ ] View event details
8. [ ] Register for event
9. [ ] Check "My Events"
10. [ ] View profile
11. [ ] Logout

### Complete Admin Journey
1. [ ] Login as admin
2. [ ] View dashboard
3. [ ] Create new event
4. [ ] View analytics
5. [ ] Check user list
6. [ ] Manage events
7. [ ] Edit an event
8. [ ] View event participants
9. [ ] Delete a test event
10. [ ] Logout

---

## 📋 Final Checks

### Code Quality
- [ ] No PHP errors/warnings
- [ ] No JavaScript console errors
- [ ] All links work
- [ ] No broken images
- [ ] Forms submit correctly

### Data Integrity
- [ ] Registrations saved correctly
- [ ] User data secure
- [ ] Event data accurate
- [ ] Relationships maintained

### Documentation
- [ ] README.md readable
- [ ] QUICKSTART.md clear
- [ ] Code comments present
- [ ] Database schema documented

---

## ✅ Testing Summary

**Total Tests:** 150+

**Categories:**
- [ ] Frontend (30 tests)
- [ ] Backend (40 tests)
- [ ] Security (20 tests)
- [ ] Database (15 tests)
- [ ] User Experience (25 tests)
- [ ] Admin Features (20 tests)

---

## 🎯 Pass Criteria

**System passes if:**
- ✅ All critical features work
- ✅ No security vulnerabilities
- ✅ Responsive on all devices
- ✅ No data loss
- ✅ User flows complete successfully

---

## 📝 Bug Reporting Template

If you find issues:

```
**Bug Title:** [Brief description]
**Page:** [URL where bug occurs]
**Steps to Reproduce:**
1. Step 1
2. Step 2
3. Step 3

**Expected:** [What should happen]
**Actual:** [What actually happens]
**Severity:** [Critical/High/Medium/Low]
```

---

## 🎉 Testing Complete!

Once all items are checked:
- ✅ System is ready for demonstration
- ✅ All requirements fulfilled
- ✅ Security verified
- ✅ Ready for submission

**Happy Testing! 🚀**
