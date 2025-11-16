# ShippingNet Installation System

A beautiful, user-friendly installation wizard for the ShippingNet shipping and logistics management system.

## Features

- 🎨 Modern, responsive UI with gradient design
- 📋 5-step installation process
- ✅ System requirements validation
- 🗄️ Automatic database setup
- 🔒 Security-focused configuration
- 🌐 Thai language interface

## Installation Steps

### 1. Prerequisites

Before starting the installation, ensure your server meets these requirements:

- PHP 7.4 or higher
- MySQL 5.7 or MariaDB 10.2+
- Apache/Nginx Web Server
- Write permissions in installation directory
- PHP Extensions: PDO, mysqli, mbstring, json, curl, gd

### 2. Installation Process

1. Upload all files to your web server
2. Navigate to `http://yoursite.com/installer/` in your web browser
3. Follow the 5-step installation wizard:
   - **Step 1**: File Check - Checks for main.inc configuration file
   - **Step 2**: System Requirements - Validates PHP version, extensions, and permissions
   - **Step 3**: Database Configuration - Sets up database connection
   - **Step 4**: Create Configuration - Generates config file and database tables
   - **Step 5**: Complete - Shows installation success and admin credentials

### 3. Default Admin Credentials

After installation, you can log in with:

- **Username**: `admin`
- **Password**: `admin123`

**⚠️ IMPORTANT**: Change the admin password immediately after first login!

### 4. Post-Installation

1. Delete or rename the `installer` directory for security
2. Change the default admin password
3. Configure your site settings
4. Start using the system

## File Structure

```
/
├── installer/              # Installation wizard
│   ├── index.php          # Welcome page
│   ├── step1.php          # File check step
│   ├── step2.php          # System requirements check
│   ├── step3.php          # Database configuration
│   ├── step4.php          # Create configuration
│   └── step5.php          # Installation complete
├── main.inc               # Main configuration file (created by installer)
└── README.md              # This file
```

## Security Considerations

1. **Change Default Credentials**: Always change the default admin password
2. **Remove Installer**: Delete or rename the installer directory after installation
3. **File Permissions**: Ensure proper file permissions are set
4. **HTTPS**: Use HTTPS in production environments
5. **Database Security**: Use strong database passwords

## Troubleshooting

### Cannot create main.inc file

- Check write permissions on the root directory
- Ensure PHP has permission to create files

### Database connection failed

- Verify database credentials
- Ensure MySQL/MariaDB is running
- Check if the database user has proper privileges

### Missing PHP extensions

- Install required PHP extensions via your package manager
- Restart web server after installing extensions

## Database Tables

The installer creates the following tables:

- `users` - User accounts and authentication
- `shipments` - Shipping and tracking information
- `settings` - System configuration settings

## Support

For issues and questions:

- GitHub Issues: https://github.com/shippingnet/claude-system-setup/issues
- Documentation: https://github.com/shippingnet/docs

## License

This project is licensed under the MIT License.

## Credits

Developed with ❤️ for the ShippingNet project.
