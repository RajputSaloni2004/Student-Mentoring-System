# 🎓 Student Mentoring System - Complete Setup Guide

## 📋 Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser
- Gmail account (for email functionality)

## 🚀 Quick Start

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

### Step 2: Complete Setup
1. Open browser and go to:
   ```
   http://localhost/Student%20Mentoring%20System_Coding/Student%20Mentoring%20System/final_setup.php
   ```
2. The setup will automatically:
   - ✅ Create database and tables
   - ✅ Set up admin account
   - ✅ Configure email system

### Step 3: Login as Admin
- **URL:** `http://localhost/Student%20Mentoring%20System_Coding/Student%20Mentoring%20System/`
- **Email:** `admin@mail.com`
- **Password:** `admin123`

## 📧 Email Configuration (Important!)

To send login credentials automatically to students/mentors:

### Quick Setup (Recommended)
1. Go to: `http://localhost/Student%20Mentoring%20System_Coding/Student%20Mentoring%20System/update_email.php`
2. Enter your Gmail address and app password
3. Click "Update Email Configuration"
4. Test by adding a student

### Manual Setup
**Get Gmail App Password:**
1. Visit: https://myaccount.google.com/apppasswords
2. Enable 2-Step Verification (if not already)
3. Generate password for "Mail" → "Windows Computer"
4. Copy 16-character password

**Update Files:**
- `Admin/api/api_student.php` (lines 97-98)
- `Admin/api/api_mentor.php` (lines 73-74)

### Alternative Email Services
- **Outlook:** smtp-mail.outlook.com:587
- **Yahoo:** smtp.mail.yahoo.com:587
- **Zoho:** smtp.zoho.com:587 (Free)

### Testing
- Use `email_config.php` to test configuration
- Add a student/mentor to verify email sending

## 🎯 Features

### Admin Panel
- ✅ Add/Edit/Delete Students
- ✅ Add/Edit/Delete Mentors
- ✅ View Notifications
- ✅ Manage Meetings
- ✅ Send Notifications

### Student Panel
- ✅ View Profile
- ✅ Ask Doubts
- ✅ View Meetings
- ✅ Receive Notifications
- ✅ Parent Reports

### Mentor Panel
- ✅ View Profile
- ✅ Answer Student Doubts
- ✅ Schedule Meetings
- ✅ Send Notifications

## 🔧 Troubleshooting

### "Database not found" Error
- Run `final_setup.php` again
- Check if MySQL is running in XAMPP

### "Invalid Credentials" Error
- Email: `admin@mail.com`
- Password: `admin123`
- Run `reset_password.php` if needed

### Email Not Sending
- Check Gmail credentials in code
- Verify app password is correct
- Check spam folder

## 🧹 Cleanup
After successful setup, delete these files for security:
- `setup.php`
- `reset_password.php`
- `check_db.php`
- `final_setup.php`

## 📞 Support
If you encounter issues:
1. Check XAMPP services are running
2. Verify file paths are correct
3. Ensure PHP version is 7.4+ and MySQL 5.7+

---
**Setup Date:** Generated on setup
**Version:** Student Mentoring System v1.0</content>
<parameter name="filePath">c:\xampp\htdocs\Student Mentoring System_Coding\Student Mentoring System\README.md