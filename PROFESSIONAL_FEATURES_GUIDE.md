# 🎓 Student Mentoring System - Professional Features Guide

## 📋 Table of Contents
1. [New Database Tables](#new-database-tables)
2. [Features Overview](#features-overview)
3. [Installation & Setup](#installation--setup)
4. [User Guide](#user-guide)
5. [Admin Features](#admin-features)
6. [API Documentation](#api-documentation)
7. [Troubleshooting](#troubleshooting)

---

## 📊 New Database Tables

The system now includes 14+ new professional tables:

### Security & Authentication
- `otp_verification` - Two-factor authentication OTP records
- `user_settings` - User preferences and security settings

### Communication
- `chat_conversations` - Messaging conversation threads
- `chat_messages` - Individual chat messages

### Knowledge Management
- `resources` - Resource library (PDFs, videos, links, etc.)
- `resource_access_log` - Track resource usage
- `faq` - Frequently asked questions database
- `knowledge_base` - Comprehensive articles and guides

### Support & Tickets
- `support_tickets` - Help desk support tickets
- `ticket_replies` - Support ticket conversation threads

### Analytics & Security
- `audit_logs` - Complete system activity audit trail
- `analytics_logs` - User behavior analytics

### Achievements
- `badges` - Achievement/badge definitions
- `user_badges` - User achievement tracking

### Communications
- `announcements` - Admin-to-user announcements

### Meetings
- `meeting_attendance` - Meeting attendance tracking
- `meeting_recordings` - Meeting recording storage

### Import & Reporting
- `generated_reports` - Stored report generation
- `bulk_imports` - Bulk user import tracking
- `bulk_import_details` - Import details and errors
- `system_settings` - Global system configuration

### Enhanced Features
- Modified `doubts` table with status, priority, categories

---

## 🚀 Features Overview

### 1. **Dashboard Analytics** ⚡
**Location:** `/Admin/dashboard_analytics.php`

**Features:**
- Real-time statistics dashboard
- Student/Mentor/Doubts/Meetings overview
- Mentor performance metrics
- Recent system activities
- Support ticket status
- Export reports (PDF/CSV/Excel)

**Accessible by:** Admin only

---

### 2. **Real-Time Messaging** 💬
**Location:** `/Student/messages.php`, `/Mentor/messages.php`

**Features:**
- One-on-one messaging between students and mentors
- Message read receipts
- Auto-refresh messaging (3-second intervals)
- Conversation history management
- User-friendly chat interface

**APIs:**
- `api/get_messages.php` - Fetch conversation messages
- `api/send_message.php` - Send new message
- `api/mark_messages_read.php` - Mark as read

**Accessible by:** Students, Mentors

---

### 3. **Knowledge Base** 📚
**Location:** `/Student/knowledge_base.php`, `/Student/article.php`

**Features:**
- Browse comprehensive article library
- Search and filter by category
- View featured articles
- Track helpful/not helpful ratings
- View article statistics

**Accessible by:** All users

---

### 4. **FAQ System** ❓
**Location:** `/Student/faq.php`

**Features:**
- Searchable FAQ database
- Category-based organization
- Helpful voting system
- View count tracking
- Accordion-style interface

**Accessible by:** All users

---

### 5. **Support Center** 🆘
**Location:** `/Student/support.php`, `/Student/ticket_details.php`

**Features:**
- Create support tickets
- Track ticket status (open/in-progress/resolved)
- Priority levels (low/medium/high)
- Add replies to tickets
- View complete ticket history

**Ticket Statuses:**
- `open` - New ticket
- `in_progress` - Being handled
- `resolved` - Completed

**Accessible by:** All users

---

### 6. **Resource Library** 📖
**Location:** `/Student/resources.php`

**Features:**
- Access learning materials
- Download resources (PDFs, documents, etc.)
- Filter by type and category
- View resource statistics
- Resource tagging system

**Resource Types:**
- PDF documents
- Videos
- Links
- Code snippets
- General documents

**Accessible by:** All users

---

### 7. **Two-Factor Authentication (2FA)** 🔐
**Location:** `/verify_otp.php`

**Features:**
- OTP-based verification
- Email-based OTP delivery
- 5-minute OTP expiry
- Configurable per user
- Resend OTP functionality

**Activation:**
- Enable in user settings
- Will prompt on login if enabled

**Accessible by:** Admin (configure), All users (use)

---

### 8. **Bulk User Import** 📤
**Location:** `/Admin/bulk_import.php`

**Features:**
- Import students/mentors via CSV
- CSV template generation
- Bulk operation logging
- Error tracking per record
- Success/failure statistics

**CSV Format:**
```
Name, Email, Phone, Gender, Date of Birth, Department
John Doe, john@example.com, 1234567890, Male, 1990-01-01, Computer Science
```

**Features:**
- Automatic password generation
- Default profile photo assignment
- Duplicate email detection
- Comprehensive error reporting

**Accessible by:** Admin only

---

### 9. **Audit Logs** 🔍
**Location:** `/Admin/audit_logs.php`

**Features:**
- Track all system activities
- Filter by action, module, user, date
- IP address logging
- User agent tracking
- Export audit trails (CSV/JSON)

**Tracked Actions:**
- Login success/failure
- User creation/modification
- Badge awards
- Message sending
- Ticket creation
- And more...

**Accessible by:** Admin only

---

### 10. **System Configuration** ⚙️
**Table:** `system_settings`

**Configurable Settings:**
- Organization name and logo
- Brand colors
- File upload size limit
- Session timeout
- 2FA enablement
- Notification preferences
- Meeting limits

---

### 11. **Achievement & Badge System** 🏆
**Location:** User profiles display badges

**Available Badges:**
- First Doubt Posted
- 5 Doubts Resolved
- 5 Meetings Attended
- 10 Students Mentored
- And more custom badges

**Accessible by:** All users (view badges)

---

### 12. **Analytics Logging** 📊
**Table:** `analytics_logs`

**Tracked Events:**
- Page views
- Feature usage
- User actions
- Session duration
- Behavior patterns

**Use Cases:**
- Understand user engagement
- Identify popular features
- Improve UX

---

## 🔧 Installation & Setup

### Step 1: Database Migration
1. Open phpMyAdmin
2. Select `smsdb` database
3. Import `database_migration.sql`:
   - Go to Import tab
   - Select `database_migration.sql`
   - Click Import

### Step 2: Include Helpers
Add to your pages:
```php
require "includes/helpers.php";
```

### Step 3: Configure Email (for OTP)
Update in `includes/helpers.php`:
```php
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
```

### Step 4: Enable 2FA (Optional)
Update system settings:
```php
// In database or via admin panel
UPDATE system_settings SET setting_value = '1' WHERE setting_key = 'enable_2fa';
```

---

## 👥 User Guide

### For Students

#### Access Knowledge Resources
1. Go to Dashboard
2. Click "Knowledge Base" → Browse articles
3. Click "FAQ" → Search answers
4. Click "Resources" → Download materials

#### Create Support Ticket
1. Go to "Support Center"
2. Click "Create Support Ticket"
3. Fill form (Subject, Category, Priority, Description)
4. Submit and track status

#### Send Messages
1. Go to "Messages"
2. Select mentor from conversations
3. Type message and send
4. Messages auto-refresh every 3 seconds

#### Track Achievements
1. View profile
2. See earned badges
3. Check progress towards next badge

---

### For Mentors

All student features plus:

#### Manage Student Questions
- View doubts dashboard
- Filter by status
- Answer student doubts

#### Schedule Meetings
- Create meetings
- Track attendance
- Record meetings (if enabled)

---

### For Admins

#### Dashboard Analytics
1. Go to Dashboard → Analytics
2. View system overview
3. Monitor performance metrics
4. Check open tickets

#### Bulk Import Users
1. Go to Admin → Bulk Import
2. Download CSV template
3. Fill template with user data
4. Upload CSV file
5. Review import results

#### Manage Resources
1. Upload learning materials
2. Organize by category
3. Set access levels (public/private)
4. Track usage statistics

#### View Audit Logs
1. Go to Admin → Audit Logs
2. Filter by action/module/date
3. Export for records
4. Review user activities

#### Create Announcements
1. Go to Admin → Announcements
2. Create new announcement
3. Set target roles
4. Publish to users

---

## 🔌 API Documentation

### Messaging API

#### Get Messages
```
GET /Student/api/get_messages.php?conv_id=1
Response:
{
    "success": true,
    "messages": [...],
    "other_user_name": "John Doe"
}
```

#### Send Message
```
POST /Student/api/send_message.php
Body: {
    "conversation_id": 1,
    "message": "Hello"
}
Response: {"success": true}
```

### Helper Functions

#### Logging
```php
logAuditAction($user_id, $action, $module, $description);
logAnalyticEvent($user_id, $event_type, $event_data);
```

#### Messaging
```php
$conv_id = getOrCreateConversation($user1_id, $user2_id);
sendMessage($sender_id, $conversation_id, $message);
markMessagesAsRead($conversation_id, $user_id);
```

#### Support Tickets
```php
createSupportTicket($user_id, $subject, $description, $category, $priority);
addTicketReply($ticket_id, $user_id, $reply_text);
updateTicketStatus($ticket_id, $status);
```

#### 2FA
```php
$otp = createOTPEntry($user_id);
sendOTPEmail($email, $otp);
verifyOTP($user_id, $otp); // Returns true/false
```

#### Badges
```php
checkAndAwardBadges($user_id, $role);
```

---

## 🔐 Security Features

### Two-Factor Authentication
- OTP sent to registered email
- 5-minute expiry
- Single-use verification
- Resend functionality

### Audit Logging
- All user actions logged
- IP address tracking
- Timestamp recording
- Before/after value storage

### Data Protection
- Input sanitization
- SQL injection prevention (prepared statements)
- XSS protection (htmlspecialchars)
- CSRF tokens (can be added)

---

## ⚙️ Configuration

### Customize Badges
Edit in `includes/helpers.php` `checkAndAwardBadges()` function

### Customize OTP Format
Edit in `includes/helpers.php` `generateOTP()` function

### Change Email Settings
Update in `includes/helpers.php` `sendOTPEmail()` function

### Modify Dashboard Metrics
Edit `/Admin/dashboard_analytics.php` to customize metrics

---

## 🐛 Troubleshooting

### OTP Not Sending
- Check Gmail app password configuration
- Verify "Enable 2FA" setting is true
- Check spam folder
- Ensure SMTP settings correct

### Messages Not Showing
- Clear browser cache
- Check conversation ID in URL
- Verify users have access to conversation
- Check database connection

### Bulk Import Failing
- Verify CSV format matches template
- Check email format validity
- Ensure no duplicate emails
- Check file encoding (UTF-8)

### Missing Tables
- Run database_migration.sql again
- Check for SQL errors in phpMyAdmin
- Ensure all ALTER TABLE statements execute

---

## 📞 Support

For issues or questions:
1. Check FAQ section
2. Search Knowledge Base
3. Submit Support Ticket
4. Review Audit Logs for errors

---

## 🔄 Update Log

### Version 2.0 (Current)
- Added 14+ professional database tables
- Implemented real-time messaging system
- Created Knowledge Base & FAQ
- Added Support Ticket System
- Implemented 2FA authentication
- Added resource library
- Created admin analytics dashboard
- Implemented bulk user import
- Added comprehensive audit logging
- Added badge/achievement system
- Added announcement system
- Added meeting attendance tracking

---

**Last Updated:** May 4, 2026
