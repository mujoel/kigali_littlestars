# Kigali Little Stars Nursery School System

## 📁 **Project Structure**

```
Owen bright school/
├── 📁 **admin/**                    # Admin portal files
│   ├── admin_dashboard.php          # Main admin dashboard
│   ├── admin_manage_users.php       # User management interface
│   ├── admin_reports.php            # Analytics and reports
│   └── admin_settings.php           # System settings
│
├── 📁 **staff/**                    # Staff/Teacher portal files
│   ├── staff_dashboard.php          # Main staff dashboard
│   ├── staff_messages.php           # Staff messaging system
│   ├── staff_reports.php            # Staff reports and analytics
│   ├── staff_calendar.php           # Staff calendar view
│   ├── staff_profile.php            # Staff profile management
│   ├── manage_students.php          # Student management
│   ├── manage_attendance.php        # Attendance tracking
│   └── manage_lessons.php           # Lesson plan management
│
├── 📁 **parent/**                   # Parent portal files
│   ├── parent_dashboard.php         # Main parent dashboard
│   ├── parent_messages.php          # Parent messaging system
│   ├── parent_documents.php         # Document access
│   ├── parent_calendar.php          # Calendar view for parents
│   ├── parent_profile.php           # Parent profile management
│   └── parent_progress.php          # Student progress tracking
│
├── 📁 **pages/**                    # Public website pages
│   ├── home.html                    # Landing page
│   ├── about.html                   # About us page
│   ├── classes.html                 # Classes information
│   ├── gallery.html                 # Photo gallery
│   ├── contact.html                 # Contact form
│   ├── admission.html               # Admission information
│   └── programs.html                # Programs offered
│
├── 📁 **assets/**                   # Static assets
│   ├── 📁 **css/**                  # Stylesheets
│   │   ├── aboutstyle.css
│   │   ├── admission.css
│   │   ├── classes.css
│   │   ├── contactus.css
│   │   ├── gallery.css
│   │   ├── homestyle.css
│   │   └── programstyle.css
│   ├── 📁 **js/**                   # JavaScript files
│   └── 📁 **images/**               # Images and media files
│       ├── *.jpg files
│       ├── *.png files
│       └── *.webp files
│
├── 📁 **includes/**                 # Shared PHP components
│   ├── db_connection.php            # Database connection
│   ├── header.php                   # Common header
│   ├── footer.php                   # Common footer
│   ├── staff_sidebar.php            # Staff navigation sidebar
│   ├── message_functions.php        # Message handling functions
│   ├── delete_message.php           # Message deletion
│   ├── delete_message_handler.php   # AJAX message deletion
│   ├── delete_parent_message.php    # Parent message deletion
│   ├── delete_staff_message_handler.php # Staff message deletion
│   ├── view_message.php             # Message viewing
│   └── view_parent_message.php      # Parent message viewing
│
├── 📁 **config/**                   # Configuration files
│   ├── db_config.php                # Database configuration
│   └── session_config.php           # Session configuration
│
├── 📁 **database/**                 # Database-related files
│   ├── 📁 **create_*.sql**          # Database schema files
│   ├── add_sample_data.php          # Sample data insertion
│   ├── add_sample_events.php        # Sample events data
│   ├── create_events_table.php      # Events table creation
│   ├── setup_messaging.php          # Messaging system setup
│   ├── check_tables.php             # Database table verification
│   ├── check_users_table.php        # Users table verification
│   ├── test_delete_message.php      # Message deletion testing
│   └── test_session.php             # Session testing
│
├── 📁 **documents/**                # Document files
│   ├── school_handbook_2024.txt
│   ├── academic_calendar_2024_2025.txt
│   ├── parent_teacher_communication.txt
│   ├── fee_structure_2024.txt
│   ├── health_safety_policy.txt
│   └── extracurricular_activities.txt
│
├── 📁 **docs/**                     # Documentation
│
├── 📁 **-p/**                       # Temporary/backup files
│
├── 📁 **.vscode/**                  # VS Code settings
│
├── login.php                        # Main login page
├── register.php                     # User registration
├── logout.php                       # Logout functionality
└── README.md                        # This file
```

## 🚀 **Quick Start Guide**

### **1. Setup Requirements**
- XAMPP (Apache + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### **2. Database Setup**
1. Start XAMPP and ensure Apache and MySQL are running
2. Create database: `nursery_school`
3. Run database setup scripts in order:
   - `database/create_*.sql` files
   - `database/add_sample_data.php`
   - `database/setup_messaging.php`

### **3. Access Points**
- **Public Website**: `http://localhost/Owen%20bright%20school/pages/home.html`
- **Login Page**: `http://localhost/Owen%20bright%20school/login.php`
- **Admin Portal**: Login with `admin@school.com` / `admin123`
- **Staff Portal**: Use staff credentials from sample data
- **Parent Portal**: Use parent credentials from sample data

## 🔐 **Security Features**

### **Role-Based Access Control**
- **Admin**: Full system access, user management, approval system
- **Staff**: Student management, attendance, lessons, messaging
- **Parent**: View children's progress, communicate with staff

### **Staff Approval System**
- New staff registrations require admin approval
- Pending staff cannot access the system until approved
- Admin can approve/reject/suspend staff accounts

## 📧 **Contact Form Implementation**

The contact form on `pages/contact.html` includes:
- ✅ **Form validation** (required fields, email format, message length)
- ✅ **Success/Error modal messages**
- ✅ **User-friendly feedback**
- ✅ **Form reset after successful submission**

## 🎨 **Design System**

### **Color Scheme**
- **Primary**: `#bb64b4` (Purple)
- **Secondary**: `#bd629f` (Darker Purple)
- **Background**: `#fff0f5` (Light Pink)
- **Accent**: `#fffbe0` (Light Yellow)

### **Consistent Styling**
- All pages use the same light pink background (`#fff0f5`)
- Hover effects on interactive elements
- Responsive design for mobile devices

## 🔧 **Maintenance**

### **File Organization Benefits**
- ✅ **Easy navigation** - Related files grouped together
- ✅ **Scalable structure** - Easy to add new features
- ✅ **Clear separation** - Admin, Staff, Parent, Public areas
- ✅ **Asset management** - CSS, JS, Images properly organized
- ✅ **Database scripts** - All in one place for easy setup

### **Adding New Features**
1. **Admin features**: Add to `admin/` folder
2. **Staff features**: Add to `staff/` folder
3. **Parent features**: Add to `parent/` folder
4. **Public pages**: Add to `pages/` folder
5. **Shared functions**: Add to `includes/` folder

## 📝 **Notes**
- All image files moved to `assets/images/`
- All CSS files moved to `assets/css/`
- Database scripts organized in `database/`
- Shared PHP functions in `includes/`
- Clear separation between different user roles

---
**Last Updated**: January 2025
**Version**: 2.0 (Organized Structure) 