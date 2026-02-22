# Multi-Factor Authentication (MFA) System

A comprehensive web-based Multi-Factor Authentication system built with PHP, Bootstrap, and MariaDB. This system provides secure user authentication with additional security layers including security questions for account verification.

## Features

- **User Registration**: Create new user accounts with secure password hashing
- **User Authentication**: Secure login system with session management
- **Multi-Factor Authentication**: Security question verification for enhanced account protection
- **User Dashboard**: Authenticated user interface for managing account information
- **Responsive Design**: Mobile-friendly UI built with Bootstrap
- **Session Management**: Secure logout functionality
- **Database-Driven**: MariaDB/MySQL backend for data persistence

## Project Structure

```
MFA/
├── index.php              # Landing/home page
├── login.php              # User login page
├── register.php           # User registration page (registerUser.php)
├── dashboard.php          # Authenticated user dashboard
├── logout.php             # Logout functionality
├── process.php            # Backend processing for forms
├── mfa.sql                # Database schema and initial data
├── connect_db/
│   └── dbconnect.php      # Database connection configuration
├── includes/
│   ├── header.php         # Header/navigation template
│   ├── footer.php         # Footer template
│   └── if_login.php       # Login status checker
└── assets/
    ├── css/               # Stylesheets (Bootstrap, animations, custom styles)
    ├── js/                # JavaScript files (jQuery, custom scripts)
    └── vendor/            # Third-party libraries (Bootstrap, FontAwesome, etc.)
```

## Requirements

- **PHP**: 8.0 or higher
- **Web Server**: Apache (via XAMPP) or equivalent
- **Database**: MariaDB 10.4+ or MySQL 5.7+
- **Browser**: Modern web browser with JavaScript enabled

## Installation

### 1. Prerequisites
- XAMPP or similar Apache/PHP/MySQL bundle installed
- Access to phpMyAdmin or equivalent database manager

### 2. Setup Steps

1. **Clone/Copy Project Files**
   ```bash
   # Copy all project files to your web root
   # Default XAMPP location: C:\xampp\htdocs\MFA
   ```

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `mfa`
   - Import the `mfa.sql` file to create tables and initial data

3. **Configure Database Connection**
   - Edit `connect_db/dbconnect.php`
   - Update database credentials if needed:
     ```php
     $host = 'localhost';
     $username = 'root';
     $password = '';
     $database = 'mfa';
     ```

4. **Start Services**
   - Start Apache and MySQL services in XAMPP Control Panel
   - Navigate to `http://localhost/MFA/` in your browser

## Usage

### For New Users
1. Go to the registration page (or click "Register" link)
2. Fill in your registration details
3. Set up security question answers
4. Submit the registration form

### For Existing Users
1. Navigate to the login page
2. Enter your credentials
3. Answer security questions if prompted (MFA verification)
4. Access your dashboard upon successful authentication

### User Logout
- Click the logout button to end your session and clear user data

## Database Schema

### Key Tables

- **users**: Stores user account information
- **sec_answer**: Stores encrypted security question answers for MFA verification

All passwords and security answers are encrypted using bcrypt hashing for security.

## Security Features

- **Password Hashing**: bcrypt algorithm for secure password storage
- **Session Management**: Secure PHP session handling
- **Security Questions**: Additional verification layer for account access
- **Input Validation**: Form validation on backend processing
- **Encrypted Answers**: Security question answers are hashed

## Technologies Used

- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework/UI**: Bootstrap 5
- **Database**: MariaDB
- **Libraries**:
  - jQuery
  - Bootstrap Icons
  - FontAwesome
  - Animate.css
  - SweetAlert
  - GLightbox

## File Descriptions

| File | Purpose |
|------|---------|
| `index.php` | Home page with carousel slider |
| `login.php` | User login interface |
| `registerUser.php` | User registration form |
| `dashboard.php` | Protected user dashboard |
| `logout.php` | Session termination |
| `process.php` | Backend form processing |
| `dbconnect.php` | Database connection handler |
| `header.php` | Navigation and page header |
| `footer.php` | Page footer |
| `if_login.php` | Login status verification |

## Common Issues & Solutions

**Issue**: Database connection error
- **Solution**: Verify database credentials in `dbconnect.php` and ensure MySQL service is running

**Issue**: White blank page
- **Solution**: Check PHP error logs, ensure PHP version is 8.0+

**Issue**: Sessions not persisting
- **Solution**: Verify session configuration in PHP.ini and ensure cookies are enabled

## Future Enhancements

- Two-factor authentication via email/SMS
- Password reset functionality
- Account recovery options
- Email verification during registration
- Admin panel for user management
- Activity logging and monitoring

## License

This project is currently unlicensed. Please add appropriate license information as needed.

## Support & Contact

For issues or questions regarding this MFA system, please review the code comments or contact the development team.

---

**Last Updated**: February 2026  
**PHP Version**: 8.0+  
**Database**: MariaDB 10.4+
