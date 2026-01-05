# Health Center Appointment System with PHPMailer

## Overview
This is a comprehensive health center appointment system with email notification functionality. The system allows patients to register and book appointments, and administrators to manage appointments and send email confirmations.

## Features
- User registration and login system
- Appointment scheduling interface
- Admin dashboard for managing appointments
- Email notifications for scheduled appointments using PHPMailer
- In-app messaging system
- Responsive design for all devices

## Prerequisites
- Web server with PHP support (7.0 or higher)
- XAMPP, WAMP, MAMP, or similar local server environment
- Email account (Gmail, Outlook, etc.) for sending notifications

## Installation

### 1. Setting up the Environment
1. Install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL from the XAMPP Control Panel
3. Copy this entire project folder to your `htdocs` directory (usually `C:\xampp\htdocs\`)

### 2. Configure Email Settings
1. Open `config/email_config.php` in a text editor
2. Update the SMTP settings with your email provider's configuration:

For Gmail:
```php
$this->mail->Host       = 'smtp.gmail.com';           // Gmail SMTP server
$this->mail->Username   = 'your_email@gmail.com';     // Your Gmail address
$this->mail->Password   = 'your_app_password';        // Your Gmail app password (not regular password!)
$this->mail->Port       = 587;                        // Gmail SMTP port
```

**Important for Gmail users:** You need to create an "App Password" instead of using your regular password:
1. Enable 2-Factor Authentication on your Google account
2. Go to Google Account settings
3. Navigate to Security > App passwords
4. Generate a new app password for "Mail"
5. Use this app password in the configuration

### 3. Running the Application
1. Start Apache server from XAMPP Control Panel
2. Open your browser and go to `http://localhost/your-folder-name/admin.html` for admin panel
3. Or go to `http://localhost/your-folder-name/register.html` to register as a user
4. Or go to `http://localhost/your-folder-name/Login.html` to login

## Default Login Credentials
- Admin: Username: `admin`, Password: `admin123`

## Using the System

### For Patients:
1. Register with your personal information and email address
2. Login to your account
3. Click "Book Appointment" to fill out the appointment form
4. Your appointment will appear in the admin queue

### For Administrators:
1. Login to the admin panel with admin credentials
2. Review pending appointment requests in the dashboard
3. Click "Set Schedule" to assign a date and time to an appointment
4. Click "Confirm Schedule" to approve the appointment and send an email confirmation
5. The system will send an email to the patient's registered email address

## File Structure
```
project/
├── config/                 # Configuration files
│   └── email_config.php    # Email settings configuration
├── PHPMailer-master/       # PHPMailer library files
├── send_email.php          # Email sending endpoint
├── admin.html              # Admin dashboard
├── register.html           # User registration
├── Login.html              # Login page
├── User.html               # User interface
├── info.html               # Appointment form
└── ...                     # Other files
```

## Troubleshooting

### Common Issues:

1. **"Failed to fetch" error when confirming schedule:**
   - Make sure you're accessing the application through a web server (http://localhost/...) and not directly opening HTML files in the browser
   - Ensure Apache server is running in XAMPP

2. **Email not being sent:**
   - Verify your SMTP settings in `config/email_config.php`
   - Check that you're using an app password for Gmail, not your regular password
   - Ensure your email provider allows SMTP access

3. **"SMTP connect() failed" errors:**
   - Verify SMTP server settings
   - Check firewall settings
   - Ensure correct username/password

### Testing Email Functionality
1. Ensure your web server is running and supports PHP
2. Make sure the `send_email.php` file is accessible via HTTP
3. Test by scheduling an appointment through the admin panel
4. Check browser console for success/error messages
5. Verify that emails are received at the specified addresses

## Security Considerations
- Never commit email credentials to version control
- Use environment variables for sensitive information in production
- Regularly rotate app passwords
- Limit the permissions of the email account used for sending emails

## Support
If you continue to experience issues:
1. Check the PHP error logs
2. Verify that your web server has outbound access to the SMTP server
3. Consult your hosting provider's documentation
4. Ensure you're running the application through a web server, not directly opening HTML files

## Credits
- PHPMailer: https://github.com/PHPMailer/PHPMailer
- Font Awesome: https://fontawesome.com/