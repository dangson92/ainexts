# SD Automation WordPress Theme

A premium Classic WordPress Theme for Marketing Automation businesses, built with modern design principles and best practices.

## Features

- 🎨 **Modern Design System** - CSS Custom Properties for colors, typography, spacing
- 📱 **Fully Responsive** - Mobile-first approach
- 🚀 **Performance Optimized** - Conditional CSS/JS loading, lazy loading
- ♿ **Accessible** - ARIA labels, keyboard navigation, screen reader support
- 🔧 **Customizable** - WordPress Customizer integration
- 📝 **Custom Post Types** - Products and Testimonials
- 🧩 **Modular** - Template parts for easy customization

## Requirements

- WordPress 5.9+
- PHP 7.4+

## Installation

1. Download or clone this repository
2. Upload the `sd-automation` folder to `/wp-content/themes/`
3. Upload the `sd-automation-child` folder to `/wp-content/themes/` (optional, for customizations)
4. Activate the child theme (recommended) or parent theme in WordPress Admin

## Theme Structure

```
sd-automation/
├── assets/
│   ├── css/
│   │   ├── components/     # Button, card, form styles
│   │   ├── layout/         # Header, footer, navigation
│   │   └── pages/          # Page-specific styles
│   ├── js/
│   │   ├── main.js
│   │   ├── navigation.js
│   │   └── customizer.js
│   └── images/
├── inc/
│   ├── theme-setup.php     # Theme supports, menus, image sizes
│   ├── enqueue.php         # Scripts and styles
│   ├── widgets.php         # Sidebar widget areas
│   ├── template-tags.php   # Custom template functions
│   ├── template-functions.php
│   ├── walker-nav-menu.php # Mega menu walker
│   ├── customizer.php      # Customizer settings
│   └── custom-post-types.php
├── page-templates/
│   ├── template-home.php
│   ├── template-about.php
│   ├── template-contact.php
│   ├── template-products.php
│   └── template-full-width.php
├── template-parts/
│   ├── cards/              # Post, product, review cards
│   ├── content/            # Content templates
│   └── sections/           # Homepage sections
├── Core Templates
│   ├── header.php
│   ├── footer.php
│   ├── index.php
│   ├── front-page.php
│   ├── single.php
│   ├── page.php
│   ├── archive.php
│   ├── search.php
│   ├── 404.php
│   └── comments.php
├── style.css
└── functions.php
```

## Configuration

### Setting Up Homepage

1. Create a new Page titled "Home"
2. Select "Homepage" template
3. Go to Settings > Reading
4. Set "Your homepage displays" to "A static page"
5. Select "Home" as the Homepage

### Navigation Menus

Register menus in Appearance > Menus:

- **Primary Navigation** - Main header menu with mega menu support
- **Footer Navigation** - Footer links
- **Mobile Navigation** - Mobile menu

### Widget Areas

- Main Sidebar
- Archive Sidebar
- Single Post Sidebar
- Footer Columns 1-4

### Customizer Options

Access via Appearance > Customize > SD Automation Options:

- **Contact Information** - Phone, email, address
- **Social Links** - Facebook, YouTube, Zalo, Telegram
- **Header Options** - CTA button text and URL
- **Footer Options** - Description, copyright text

## Design System

### Colors

| Variable | Value | Usage |
|----------|-------|-------|
| `--color-primary` | #003366 | Primary brand color |
| `--color-accent` | #ff6600 | Accent/CTA color |
| `--color-navy-dark` | #0a192f | Dark backgrounds |
| `--color-soft-blue` | #f0f7ff | Light backgrounds |
| `--color-success` | #16a34a | Success states |

### Typography

- **Font Family**: Plus Jakarta Sans
- **Weights**: 400, 500, 600, 700, 800
- **Icons**: Material Symbols Outlined

### Spacing

Based on 4px base unit (--spacing-1 = 4px)

### Border Radius

- Modern: 16px
- Mega: 32px
- Full: 9999px

## Custom Post Types

### Products

- Archive: `/products/`
- Single: `/product/{slug}/`
- Taxonomies: Product Category, Product Tag

### Testimonials

- Used for reviews/testimonials section
- Not publicly queryable

## Child Theme

The `sd-automation-child` theme is included for safe customizations:

```php
// In child theme functions.php
function my_custom_function() {
    // Your custom code
}
add_action('init', 'my_custom_function');
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Credits

- Font: [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)
- Icons: [Material Symbols](https://fonts.google.com/icons)

## License

GNU General Public License v2 or later

## Support

For support, please contact: support@sdautomation.vn

---

Built with ❤️ by SD Automation Team
