# Cafe Business Website

## Overview
A complete cafe website built with HTML, CSS, and PHP featuring an easy-to-use admin panel that allows non-technical users to manage content without coding.

## Purpose
This website helps cafe owners showcase their business with sections for location/contact information, ambience gallery, and a vegetarian menu. The admin panel enables simple content updates through web forms.

## Technology Stack
- **Frontend**: HTML5, CSS3 (responsive design)
- **Backend**: PHP 8.2
- **Data Storage**: JSON files (no database required)
- **Server**: PHP built-in development server

## Project Structure
```
/
├── index.php              # Public-facing website
├── css/
│   └── style.css         # Main website styles
├── admin/
│   ├── login.php         # Admin login page
│   ├── auth-check.php    # Authentication guard for admin pages
│   ├── logout.php        # Logout handler
│   ├── index.php         # Admin panel interface (protected)
│   ├── style.css         # Admin panel styles
│   ├── update-info.php   # Handler for cafe info updates (protected)
│   ├── update-menu.php   # Handler for menu updates (protected)
│   ├── upload-image.php  # Secure image upload handler (protected)
│   ├── delete-image.php  # Handler for image deletion (protected)
│   └── delete-menu.php   # Handler for menu item deletion (protected)
├── data/
│   ├── cafe-info.json    # Cafe information and hours
│   ├── menu-items.json   # Vegetarian menu items
│   └── ambience-images.json # Gallery images metadata
└── uploads/              # Directory for uploaded images (execution disabled)
    ├── .htaccess         # Prevents PHP execution
    └── index.php         # Blocks directory listing
```

## Features

### Public Website (index.php)
1. **About Section**: Displays cafe description and mission
2. **Location & Hours**: Shows address, contact info, and operating hours
3. **Ambience Gallery**: Photo gallery of cafe interior and atmosphere
4. **Vegetarian Menu**: Categorized menu with items, descriptions, and prices

### Admin Panel (admin/index.php)
**Security**: Password-protected with session-based authentication

1. **Cafe Information Management**
   - Update cafe name, description, and about text
   - Edit address, city, phone, and email
   - Modify operating hours for each day

2. **Ambience Gallery Management**
   - Secure image upload with file type validation
   - View all current gallery images
   - Delete unwanted images
   - Supports: JPEG, PNG, GIF, WebP (max 5MB)

3. **Menu Management**
   - Add new vegetarian menu items
   - Edit existing menu items
   - Delete menu items
   - Organize by categories (Appetizers, Salads, Main Dishes, Desserts, Beverages)

## How to Use

### Accessing the Website
- Public website: Visit the main URL
- Admin panel: Click "Admin" in the navigation or visit `/admin/`

### Admin Login
- **Default Username**: admin
- **Default Password**: admin123
- **Important**: Change the default credentials in `admin/login.php` for security

### Updating Content (No Coding Required)

#### To Update Cafe Information:
1. Go to Admin Panel
2. Scroll to "Cafe Information" section
3. Edit any fields (name, description, address, hours, etc.)
4. Click "Update Cafe Information"

#### To Add Photos:
1. Go to Admin Panel
2. Scroll to "Ambience Gallery" section
3. Click "Choose File" and select an image
4. Enter a caption describing the image
5. Click "Upload Image"

#### To Manage Menu:
1. Go to Admin Panel
2. Scroll to "Vegetarian Menu" section
3. To add: Fill in item name, description, price, and category, then click "Save Menu Item"
4. To edit: Click "Edit" on any item, update fields, then click "Save Menu Item"
5. To delete: Click "Delete" on any item

## Data Storage
All content is stored in JSON files in the `/data/` directory:
- `cafe-info.json`: Cafe details and operating hours
- `menu-items.json`: All menu items with pricing
- `ambience-images.json`: Image metadata and captions

Images are stored in the `/uploads/` directory.

## Design Features
- **Modern Hero Section**: Large typography with Playfair Display serif font and compelling messaging
- **Contemporary UI**: Inspired by professional cafe sites like BigCup.in with modern aesthetics
- **Premium Typography**: Uses Google Fonts (Playfair Display for headings, Inter for body text)
- **Card-Based Layouts**: Menu items and gallery displayed in modern, hoverable cards
- **Smooth Animations**: Hover effects, smooth scrolling, and fade-in animations for engagement
- **Fixed Navigation**: Sticky navbar with scroll effects and mobile-responsive hamburger menu
- **Professional Spacing**: Generous whitespace and modern shadows for depth
- **Responsive Design**: Fully optimized for desktop, tablet, and mobile devices
- **Interactive Elements**: Smooth page navigation, hover states, and dynamic effects
- **Color Palette**: Sophisticated green scheme with earth tones reflecting organic nature

## Security Features
- **Session-Based Authentication**: All admin pages require login
- **Secure File Upload**: 
  - File type validation using PHP `finfo` (prevents spoofed MIME types)
  - Extension whitelist (only JPEG, PNG, GIF, WebP allowed)
  - File size limit (5MB maximum)
  - Safe filename generation (prevents path traversal)
  - PHP execution disabled in uploads directory via `.htaccess`
- **Protected Admin Routes**: Authentication guard on all admin endpoints
- **Password Hashing**: Uses PHP `password_hash()` for secure credential storage
- **XSS Prevention**: HTML escaping on all user-supplied content

## Recent Changes
- Initial setup with complete cafe website and admin panel (November 18, 2025)
- Implemented file-based JSON storage for easy content management
- Built full CRUD functionality for menu and gallery management
- Added session-based authentication for admin panel security
- Implemented secure file upload with validation and execution prevention
- **Major Design Overhaul**: Modernized website inspired by BigCup.in (November 18, 2025)
  - Created stunning hero section with large typography and gradient backgrounds
  - Redesigned menu as modern product cards with hover effects
  - Enhanced gallery with contemporary grid layout and overlay effects
  - Added dedicated "Our Story" section with engaging narrative
  - Implemented premium Google Fonts (Playfair Display + Inter)
  - Added smooth scrolling, animations, and interactive elements
  - Created fixed navigation bar with scroll effects
  - Modernized all sections with professional spacing and shadows

## Next Phase Ideas
- Implement database (MySQL/PostgreSQL) for better data management
- Add customer contact/reservation form with email notifications
- Create multiple gallery categories (interior, outdoor, food)
- Add SEO optimization and meta tags
- Implement social media integration
- Add session regeneration on login for enhanced security
- Externalize admin credentials to environment variables