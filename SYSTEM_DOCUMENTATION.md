# COSCA SKYLAB BISTRO - RESTAURANT RESERVATION AND BILLING SYSTEM

## Table of Contents
- [System Overview](#system-overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Installation & Setup](#installation--setup)
- [Database Configuration](#database-configuration)
- [User Roles & Access](#user-roles--access)
- [Core Modules](#core-modules)
- [API Endpoints](#api-endpoints)
- [File Structure](#file-structure)
- [Configuration Files](#configuration-files)
- [Dependencies](#dependencies)
- [Usage Guide](#usage-guide)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

## System Overview

COSCA SKYLAB BISTRO - RESTAURANT RESERVATION AND BILLING SYSTEM is a comprehensive web-based solution designed to streamline operations for small to medium-sized hotels and restaurants. The system provides real-time reservation management, automated billing, customer management, and comprehensive analytics for business owners and administrators.

### Key Benefits
- **Real-time Operations**: Instant table reservations and order management
- **Automated Processes**: Streamlined billing and customer service
- **Data Analytics**: Comprehensive insights into business performance
- **Multi-platform Access**: Responsive design for all devices
- **User-friendly Interface**: Intuitive navigation and modern UI/UX

## Features

### Restaurant Management
- **Menu Management**: Add, edit, and categorize menu items
- **Table Reservations**: Real-time booking system with availability tracking
- **Order Processing**: Complete order lifecycle management
- **Inventory Tracking**: Monitor stock levels and popular items

### Hotel Services
- **Room Management**: Track room availability and bookings
- **Customer Profiles**: Comprehensive guest information management
- **Service Requests**: Handle special requests and amenities

### User Management
- **Customer Portal**: Self-service reservations and order history
- **Admin Dashboard**: Comprehensive business analytics and management
- **Staff Management**: Role-based access control and permissions
- **Profile Management**: User account customization and preferences

### Analytics & Reporting
- **Revenue Analytics**: Track daily, weekly, and monthly earnings
- **Order Analytics**: Monitor popular items and customer preferences
- **Customer Insights**: Analyze customer behavior and satisfaction
- **Performance Metrics**: Real-time business performance indicators

## Technology Stack

### Frontend
- **HTML5**: Semantic markup and structure
- **CSS3**: Modern styling with custom design system
- **JavaScript**: Interactive functionality and user experience
- **Tailwind CSS**: Utility-first CSS framework
- **Ionicons**: Modern icon library

### Backend
- **PHP**: Server-side scripting and logic
- **MySQL**: Relational database management
- **PDO**: Secure database connections and queries
- **Composer**: Dependency management

### Additional Libraries
- **PHPMailer**: Email functionality for notifications
- **Custom CSS Framework**: Brand-specific design system

## System Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│   (HTML/CSS/JS) │◄──►│   (PHP)         │◄──►│   (MySQL)       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │              ┌─────────────────┐              │
         └──────────────►│   Admin Panel   │◄─────────────┘
                        └─────────────────┘
```

### Architecture Components
- **Presentation Layer**: HTML templates and CSS styling
- **Business Logic Layer**: PHP classes and functions
- **Data Access Layer**: Database connectors and queries
- **Authentication Layer**: User verification and session management

## Installation & Setup

### Prerequisites
- **Web Server**: Apache/Nginx with PHP support
- **PHP Version**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Composer**: For dependency management

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone [repository-url]
   cd mini_hotel
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Database Setup**
   - Import `assets/mini_hotel.sql` to your MySQL database
   - Configure database connection in `config/databaseConnector.php`

4. **Web Server Configuration**
   - Point your web server to the project directory
   - Ensure PHP has write permissions for uploads and logs

5. **Environment Configuration**
   - Update database credentials in `config/databaseConnector.php`
   - Configure email settings if using PHPMailer

## Database Configuration

### Database Schema
The system uses a MySQL database with the following main tables:

- **Users**: Customer and staff account information
- **Menu_Items**: Restaurant menu and pricing
- **Orders**: Customer orders and status tracking
- **Reservations**: Table and room booking information
- **Customers**: Customer profile and contact details
- **Analytics**: Business performance metrics

### Connection Configuration
```php
// config/databaseConnector.php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'mini_hotel';
```

## User Roles & Access

### 1. **Customers (Public Users)**
- **Access**: Public website sections
- **Features**: 
  - Browse menu items
  - Make table reservations
  - Place food orders
  - View order history
  - Manage profile information

### 2. **Registered Users**
- **Access**: User dashboard (`user_section/`)
- **Features**:
  - All customer features
  - Personalized dashboard
  - Order tracking
  - Reservation management
  - Profile customization

### 3. **Staff Members**
- **Access**: Staff dashboard (`staff_section/`)
- **Features**:
  - Dashboard overview with statistics
  - Reservation management (approve/reject)
  - Customer information and history
  - Order processing and tracking
  - Table status monitoring
  - Service scheduling
  - Daily reports and analytics
  - Quick actions for common tasks

### 4. **Administrators**
- **Access**: Admin panel (`admin_section/`)
- **Features**:
  - Complete system management
  - Analytics and reporting
  - User management
  - Menu and inventory control
  - Order processing
  - System settings

## Core Modules

### 1. **Home Section** (`sections/home.php`)
- Landing page with system overview
- Feature highlights and call-to-action
- Navigation to main functionalities

### 2. **Reservations** (`sections/reservations.php`)
- Table booking system
- Date and time selection
- Guest information collection
- Confirmation and notifications

### 3. **Products/Menu** (`sections/products.php`)
- Menu item display
- Category filtering
- Pricing information
- Order placement

### 4. **Orders** (`sections/orders.php`)
- Order processing workflow
- Status tracking
- Payment integration
- Order history

### 5. **User Dashboard** (`user_section/`)
- Personal dashboard
- Order management
- Reservation history
- Profile settings

### 6. **Staff Dashboard** (`staff_section/`)
- **Overview Dashboard**: Real-time statistics and key metrics
- **Reservations Management**: Approve, reject, and manage bookings
- **Customer Management**: View customer profiles and history
- **Order Processing**: Handle food orders and track status
- **Table Management**: Monitor table availability and status
- **Service Scheduling**: Manage service appointments and schedules
- **Reporting**: Generate daily reports and analytics
- **Quick Actions**: Fast access to common tasks

### 7. **Admin Dashboard** (`admin_section/`)
- Business analytics
- System management
- User administration
- Performance monitoring

## API Endpoints

### Public APIs
- **Products API**: `sections/products_api.php`
  - GET: Retrieve menu items
  - POST: Place orders
  - PUT: Update order status

### Authentication APIs
- **Login**: `view/loginpage.php`
- **Registration**: `view/signuppage.php`
- **Logout**: `view/logout.php`

## File Structure

```
mini_hotel/
├──  HTML Pages
│   ├── index.html          # Main landing page
│   ├── about.html          # About information
│   ├── contacts.html       # Contact details
│   └── products.html       # Menu display
│
├──  Assets
│   ├── css/                # Stylesheets
│   │   ├── global.css      # Global styles
│   │   ├── staff_dashboard.css  # Staff dashboard styling
│   │   ├── user_dashboard.css   # User dashboard styling
│   │   ├── admin_dashboard.css  # Admin dashboard styling
│   │   └── logout_modal.css     # Reusable logout modal styling
│   ├── js/                 # JavaScript files
│   │   ├── staff-dashboard.js   # Staff dashboard functionality
│   │   ├── user-dashboard.js    # User dashboard functionality
│   │   └── shared-components.js # Common components
│   ├── images/             # System images
│   └── logo.webp           # Brand logo
│
├──  Configuration
│   ├── databaseConnector.php    # Database connection
│   └── authentication.php       # Auth configuration
│
├──  Core Sections
│   ├── home.php            # Home functionality
│   ├── reservations.php    # Booking system
│   ├── orders.php          # Order processing
│   └── products_api.php    # Menu API
│
├──  User Management
│   ├── user_section/       # User dashboard
│   └── view/               # User views
│
├──  Staff Management
│   ├── staff_section/      # Staff dashboard and functionality
│   │   ├── staff_dashboard.php      # Main staff interface
│   │   ├── StaffManager.php         # Staff data management
│   │   ├── ReservationManager.php   # Reservation handling
│   │   ├── CustomerManager.php      # Customer management
│   │   └── ServiceManager.php       # Service operations
│   └── view/               # Staff views
│
├──  Admin Panel
│   ├── admin_section/      # Admin functionality
│   └── view/               # Admin views
│
├──  Reusable Components
│   ├── view/
│   │   ├── logout_modal.php        # Reusable logout modal component
│   │   └── README_logout_modal.md  # Component documentation
│   └── assets/css/logout_modal.css # Modal styling
│
└── Database
    └── assets/*.sql        # Database schemas
```

## Configuration Files

### 1. **Database Configuration**
- **File**: `config/databaseConnector.php`
- **Purpose**: Database connection settings
- **Security**: Error logging and exception handling

### 2. **Composer Configuration**
- **File**: `composer.json`
- **Dependencies**: PHPMailer for email functionality
- **Management**: Automated dependency installation

### 3. **CSS Framework**
- **File**: `assets/css/global.css`
- **Features**: Brand colors, typography, and common styles
- **Responsiveness**: Mobile-first design approach

## Dependencies

### PHP Dependencies
```json
{
    "require": {
        "phpmailer/phpmailer": "^6.10"
    }
}
```

### Frontend Dependencies
- **Tailwind CSS**: Utility-first CSS framework
- **Ionicons**: Modern icon library
- **Custom CSS**: Brand-specific styling system

## Usage Guide

### For Customers
1. **Browse the Website**: Visit the main page to explore services
2. **Make Reservations**: Use the booking system for table reservations
3. **Order Food**: Browse menu and place orders
4. **Track Orders**: Monitor order status and history

### For Staff Members
1. **Access Staff Dashboard**: Login with staff credentials
2. **Monitor Dashboard**: View daily statistics and pending tasks
3. **Manage Reservations**: Approve or reject booking requests
4. **Handle Orders**: Process food orders and update status
5. **Customer Service**: Access customer information and history
6. **Table Management**: Monitor table availability and status
7. **Generate Reports**: Create daily activity reports
8. **Quick Actions**: Use shortcut buttons for common tasks

### For Administrators
1. **Access Admin Panel**: Login with admin credentials
2. **Monitor Dashboard**: View business analytics and metrics
3. **Manage Users**: Handle customer accounts and staff
4. **Control Inventory**: Update menu items and pricing
5. **Process Orders**: Handle order fulfillment and status updates

### For Developers
1. **Code Structure**: Follow the established file organization
2. **Database**: Use PDO for all database operations
3. **Security**: Implement proper authentication and validation
4. **Styling**: Follow the established CSS architecture

## Recent Updates & Improvements

### Staff Dashboard Enhancements (Latest Update)
- **Enhanced Sidebar Navigation**: Added functional navigation with active state management
- **Dynamic Content Loading**: Implemented section-based content loading system
- **Consistent Logout Modal**: Updated to match user/admin dashboard styling
- **Removed Quick Reservation Modal**: Cleaned up interface by removing unnecessary popup
- **Improved Mobile Experience**: Enhanced responsive design and mobile navigation
- **Quick Actions Integration**: Connected action buttons to appropriate sections
- **Professional Styling**: Consistent design language across all dashboard elements

### Technical Improvements
- **JavaScript Optimization**: Cleaned up unused functions and improved code organization
- **CSS Enhancement**: Added missing mobile styles and consistent button styling
- **Event Handling**: Improved sidebar navigation and modal interactions
- **Responsive Design**: Better mobile sidebar behavior and touch-friendly navigation

### Reusable Components (Latest Update)
- **Logout Modal Component**: Created reusable logout modal for consistent sizing across all dashboards
- **Code Reusability**: Eliminated duplicate code and improved maintainability
- **Standardized Styling**: Consistent modal dimensions and appearance across user, staff, and admin dashboards
- **Responsive Design**: Mobile-optimized modal with proper breakpoints
- **Accessibility Features**: Keyboard navigation and screen reader support
- **Modular Architecture**: Easy to implement and customize for different use cases

## Troubleshooting

### Common Issues

#### 1. **Database Connection Errors**
- Verify database credentials in `config/databaseConnector.php`
- Ensure MySQL service is running
- Check database name and user permissions

#### 2. **File Upload Issues**
- Verify write permissions for `uploads/` directory
- Check PHP upload limits in `php.ini`
- Ensure proper file type validation

#### 3. **Email Functionality**
- Configure SMTP settings for PHPMailer
- Verify email credentials and permissions
- Check server email restrictions

#### 4. **Performance Issues**
- Optimize database queries
- Implement caching where appropriate
- Monitor server resources

#### 5. **Staff Dashboard Issues**
- Check JavaScript console for errors
- Verify all required CSS and JS files are loaded
- Ensure proper session management for staff users

### Error Logging
- Database errors are logged to `config/error_log.txt`
- PHP errors are logged to server error logs
- Custom error handling in database connector

## Contributing

### Development Guidelines
1. **Code Style**: Follow PSR-12 coding standards
2. **Documentation**: Update documentation for new features
3. **Testing**: Test changes across different browsers and devices
4. **Security**: Implement proper input validation and sanitization

### Pull Request Process
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request with detailed description

## License

This project is proprietary software developed for internal use. All rights reserved.

---

## 📞 Support & Contact

For technical support or questions about the system:
- **Email**: [skylabbistro@25gmail.com]
- **Documentation**: [documentation-url]
- **Issue Tracker**: [repository-issues-url]

---

**Last Updated**: August 14, 2025
**Version**: 1.1.0
**System**: COSCA SKYLAB BISTRO - RESTAURANT RESERVATION AND BILLING SYSTEM
