# AI Tools Directory Theme

A stunning, modern WordPress theme designed specifically for showcasing an AI tools directory. Features beautiful gradients, smooth animations, and a fully responsive design.

## Features

- 🎨 **Modern Design**: Beautiful gradient backgrounds, smooth animations, and clean UI
- 🔍 **Live Search**: Real-time search functionality to filter tools instantly
- 📱 **Fully Responsive**: Looks great on all devices (desktop, tablet, mobile)
- ⚡ **Fast & Optimized**: Lightweight code with efficient animations
- 🎯 **Category Filtering**: Easy browsing by tool categories
- 📊 **Stats Counter**: Animated statistics display
- 🎭 **Smooth Animations**: Fade-in effects and hover interactions

## Installation

1. **Copy the theme to WordPress:**
   ```bash
   # If using Docker (from project root)
   docker cp themes/ai-tools-directory wordpress_app:/var/www/html/wp-content/themes/
   
   # Or manually copy the entire 'ai-tools-directory' folder to:
   # wp-content/themes/ai-tools-directory/
   ```

2. **Ensure JSON file is accessible:**
   - The theme looks for `ai-tools.json` in multiple locations:
     - Project root directory
     - Theme directory
     - WordPress root directory
   - You can copy `ai-tools.json` to the theme directory if needed:
     ```bash
     cp ai-tools.json themes/ai-tools-directory/
     ```

3. **Activate the theme:**
   - Go to WordPress Admin → Appearance → Themes
   - Find "AI Tools Directory" and click "Activate"

## Theme Structure

```
ai-tools-directory/
├── style.css              # Theme header (required by WordPress)
├── functions.php          # Theme functions and setup
├── header.php            # Header template
├── footer.php            # Footer template
├── front-page.php        # Homepage template
├── index.php             # Fallback template
├── assets/
│   ├── css/
│   │   └── main.css      # Main stylesheet
│   └── js/
│       └── main.js       # JavaScript functionality
└── README.md             # This file
```

## Customization

### Colors
Edit CSS variables in `assets/css/main.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #8b5cf6;
    --accent-color: #ec4899;
    /* ... more variables */
}
```

### Fonts
The theme uses Google Fonts (Inter & Pooppins). To change fonts, edit `functions.php`:
```php
wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=YourFont:wght@300;400;500;600;700;800;900&display=swap',
    array(),
    null
);
```

## Features Explained

### Hero Section
- Full-width gradient background with animated effects
- Prominent search bar for tool discovery
- Call-to-action buttons

### Categories Section
- Grid layout of all available categories
- Click to filter tools by category
- Icon-based visual representation

### Featured Tools Section
- Card-based layout showcasing tools
- Hover effects and animations
- Direct links to tool websites
- Pricing information display

### Stats Section
- Animated counters
- Key metrics about the directory
- Gradient background

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Modern browser with JavaScript enabled

## Support

For issues or questions, please check:
- WordPress theme documentation
- Browser console for JavaScript errors
- PHP error logs for server-side issues

## License

GPL v2 or later
