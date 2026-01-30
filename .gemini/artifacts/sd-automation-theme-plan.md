# Kế Hoạch Phát Triển WordPress Classic Theme: SD-Automation

## 📋 Tổng Quan Dự Án

**Tên Theme:** SD-Automation  
**Loại Theme:** WordPress Classic Theme  
**Child Theme:** sd-automation-child  
**Thiết kế tham chiếu:** 8 trang giao diện trong thư mục `giao-dien`

---

## 🎨 Phân Tích Thiết Kế

### Design System
Dựa trên các file HTML thiết kế, theme sử dụng hệ thống thiết kế thống nhất:

#### **Bảng Màu (Color Palette)**
| Tên | Hex Code | CSS Variable | Sử dụng |
|-----|----------|--------------|---------|
| Primary | `#003366` | `--color-primary` | Màu chủ đạo, header, footer, buttons |
| Accent | `#ff6600` | `--color-accent` | Điểm nhấn, CTA buttons, badges |
| Navy Dark | `#0a192f` | `--color-navy-dark` | Footer background |
| Soft Blue | `#f0f7ff` | `--color-soft-blue` | Background nhạt, highlights |
| Soft Grey | `#f8fafc` | `--color-soft-grey` | Section backgrounds |
| Text Primary | `#1e293b` | `--color-text` | Body text |
| Text Secondary | `#64748b` | `--color-text-muted` | Muted text |

#### **Typography**
- **Font Family:** Plus Jakarta Sans (Google Fonts)
- **Weights:** 400, 500, 600, 700, 800

#### **Border Radius**
- Small: `8px`
- Modern: `16px`
- Large: `24px`
- Mega: `32px`
- Full: `9999px`

---

## 📁 Cấu Trúc Thư Mục Theme

```
sd-automation/
├── assets/
│   ├── css/
│   │   ├── style.css              # Main compiled styles
│   │   ├── components/
│   │   │   ├── _variables.css     # CSS custom properties
│   │   │   ├── _base.css          # Reset, typography
│   │   │   ├── _buttons.css       # Button styles
│   │   │   ├── _cards.css         # Card components
│   │   │   ├── _forms.css         # Form elements
│   │   │   └── _utilities.css     # Utility classes
│   │   ├── layout/
│   │   │   ├── _header.css        # Header styles
│   │   │   ├── _footer.css        # Footer styles
│   │   │   ├── _sidebar.css       # Sidebar styles
│   │   │   └── _navigation.css    # Nav & mega menu
│   │   ├── sections/
│   │   │   ├── _hero.css          # Hero section
│   │   │   ├── _products.css      # Products grid
│   │   │   ├── _benefits.css      # Benefits section
│   │   │   ├── _reviews.css       # Testimonials
│   │   │   ├── _blog.css          # Blog grid
│   │   │   ├── _cta.css           # CTA sections
│   │   │   └── _about.css         # About page sections
│   │   └── pages/
│   │       ├── _home.css          # Homepage specific
│   │       ├── _single.css        # Single post/product
│   │       ├── _archive.css       # Archive pages
│   │       └── _page.css          # Static pages
│   ├── js/
│   │   ├── navigation.js          # Mega menu, mobile nav
│   │   ├── animations.js          # Scroll animations
│   │   └── main.js                # General scripts
│   ├── images/
│   │   ├── logo.svg               # Site logo
│   │   ├── logo-white.svg         # White logo for footer
│   │   └── icons/                 # Custom SVG icons
│   └── fonts/                     # Local fonts (optional)
│
├── inc/
│   ├── theme-setup.php            # Theme supports, menus
│   ├── enqueue.php                # Enqueue styles & scripts
│   ├── custom-post-types.php      # CPT: Products (if needed)
│   ├── customizer.php             # Theme customizer options
│   ├── template-tags.php          # Custom template tags
│   ├── template-functions.php     # Template helper functions
│   ├── widgets.php                # Custom widgets & sidebars
│   └── walker-nav-menu.php        # Custom nav walker for mega menu
│
├── template-parts/
│   ├── header/
│   │   ├── site-branding.php      # Logo & site title
│   │   ├── navigation.php         # Primary navigation
│   │   └── mega-menu.php          # Mega menu dropdown
│   ├── footer/
│   │   ├── footer-widgets.php     # Footer widget areas
│   │   ├── footer-info.php        # Contact info
│   │   └── footer-bottom.php      # Copyright bar
│   ├── content/
│   │   ├── content.php            # Default post content
│   │   ├── content-single.php     # Single post content
│   │   ├── content-page.php       # Page content
│   │   ├── content-none.php       # No content found
│   │   └── content-search.php     # Search result item
│   ├── cards/
│   │   ├── card-post.php          # Blog post card
│   │   ├── card-product.php       # Product card
│   │   └── card-review.php        # Testimonial card
│   ├── sections/
│   │   ├── hero.php               # Hero section
│   │   ├── products-grid.php      # Featured products
│   │   ├── benefits.php           # Benefits section
│   │   ├── reviews.php            # Testimonials section
│   │   ├── blog-grid.php          # Latest blog posts
│   │   ├── consultation-form.php  # Contact form section
│   │   ├── cta-banner.php         # Call to action
│   │   ├── stats.php              # Statistics counters
│   │   ├── partners.php           # Partner logos
│   │   ├── about-story.php        # About story section
│   │   ├── about-vision.php       # Vision & mission
│   │   ├── about-values.php       # Core values
│   │   └── team.php               # Team members
│   └── sidebar/
│       ├── sidebar-archive.php    # Archive sidebar content
│       ├── sidebar-single.php     # Single post sidebar
│       ├── widget-categories.php  # Categories widget
│       ├── widget-cta.php         # Sidebar CTA box
│       ├── widget-products.php    # Featured products
│       └── widget-search.php      # Search widget
│
├── page-templates/
│   ├── template-home.php          # Homepage template
│   ├── template-about.php         # About page template
│   ├── template-contact.php       # Contact page template
│   └── template-full-width.php    # Full width template
│
├── woocommerce/ (optional - nếu dùng WooCommerce)
│   ├── single-product.php
│   ├── content-single-product.php
│   └── archive-product.php
│
├── header.php                     # Site header
├── footer.php                     # Site footer
├── index.php                      # Main template
├── front-page.php                 # Homepage (alternative)
├── home.php                       # Blog home
├── single.php                     # Single post
├── single-product.php             # Single product (CPT)
├── page.php                       # Default page
├── archive.php                    # Archive/category
├── category.php                   # Category archive
├── search.php                     # Search results
├── 404.php                        # 404 page
├── sidebar.php                    # Default sidebar
├── sidebar-archive.php            # Archive sidebar
├── sidebar-single.php             # Single post sidebar
├── comments.php                   # Comments template
├── functions.php                  # Main functions file
├── style.css                      # Theme header + base styles
├── screenshot.png                 # Theme screenshot (1200x900)
└── README.md                      # Theme documentation

sd-automation-child/
├── assets/
│   └── css/
│       └── custom.css             # Custom child styles
├── functions.php                  # Child theme functions
├── style.css                      # Child theme header
└── screenshot.png                 # Child screenshot
```

---

## 📋 Danh Sách Công Việc Theo Giai Đoạn

### **Giai Đoạn 1: Khởi Tạo Theme Core (1 ngày)**

#### 1.1 File `style.css` (Theme Header)
```css
/*
Theme Name: SD Automation
Theme URI: https://sdautomation.vn
Author: SD Automation Team
Author URI: https://sdautomation.vn
Description: Modern Classic WordPress Theme for SD Automation Marketing Platform. Features a clean, professional design with mega menu, testimonials, product showcases, and blog layouts.
Version: 1.0.0
Requires at least: 5.9
Tested up to: 6.5
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: sd-automation
Tags: custom-menu, featured-images, footer-widgets, full-width-template, custom-logo, blog, one-column, two-columns, right-sidebar
*/
```

#### 1.2 File `functions.php`
- [ ] Require các file trong thư mục `inc/`
- [ ] Define theme constants

#### 1.3 File `inc/theme-setup.php`
- [ ] `after_setup_theme` hook
- [ ] Add theme supports:
  - `title-tag`
  - `post-thumbnails`
  - `custom-logo`
  - `html5`
  - `customize-selective-refresh-widgets`
  - `wp-block-styles`
  - `responsive-embeds`
- [ ] Register navigation menus:
  - `primary` - Main Navigation
  - `footer` - Footer Navigation
  - `mobile` - Mobile Navigation
- [ ] Set content width
- [ ] Register custom image sizes

#### 1.4 File `inc/enqueue.php`
- [ ] Enqueue Google Fonts (Plus Jakarta Sans)
- [ ] Enqueue Material Symbols Icons
- [ ] Enqueue main stylesheet
- [ ] Enqueue component stylesheets
- [ ] Enqueue JavaScript files
- [ ] Conditional enqueue cho specific pages

#### 1.5 File `inc/widgets.php`
- [ ] Register widget areas:
  - `sidebar-main` - Main Sidebar
  - `sidebar-archive` - Archive Sidebar
  - `sidebar-single` - Single Post Sidebar
  - `footer-1` đến `footer-4` - Footer columns

#### 1.6 CSS Base Setup
- [ ] `assets/css/components/_variables.css` - CSS variables
- [ ] `assets/css/components/_base.css` - Reset, typography
- [ ] `assets/css/components/_utilities.css` - Utility classes

---

### **Giai Đoạn 2: Header & Navigation (1-2 ngày)**

#### 2.1 File `header.php`
- [ ] DOCTYPE, html, head
- [ ] `wp_head()` hook
- [ ] Body classes
- [ ] Site header structure:
  ```php
  <header class="site-header">
      <div class="content-container">
          <!-- Logo -->
          <!-- Navigation -->
          <!-- CTA Button -->
      </div>
  </header>
  ```

#### 2.2 File `template-parts/header/site-branding.php`
- [ ] Custom logo với fallback
- [ ] Site title "SD Automation"
- [ ] Icon + text layout

#### 2.3 File `template-parts/header/navigation.php`
- [ ] `wp_nav_menu()` với custom walker
- [ ] Mobile toggle button
- [ ] Responsive behavior

#### 2.4 File `inc/walker-nav-menu.php`
- [ ] Custom Walker class cho mega menu
- [ ] Support dropdown submenus
- [ ] Add icons to menu items
- [ ] Mega menu panel cho "Sản phẩm"

#### 2.5 CSS Header
- [ ] `assets/css/layout/_header.css`
- [ ] `assets/css/layout/_navigation.css`
- [ ] Sticky header
- [ ] Backdrop blur effect
- [ ] Mega menu dropdown styles
- [ ] Mobile menu styles

#### 2.6 JavaScript Navigation
- [ ] `assets/js/navigation.js`
- [ ] Mobile menu toggle
- [ ] Mega menu hover/click handling
- [ ] Scroll-based header changes
- [ ] Keyboard accessibility

---

### **Giai Đoạn 3: Footer (0.5 ngày)**

#### 3.1 File `footer.php`
- [ ] 4-column footer grid
- [ ] Widget areas
- [ ] Copyright bar
- [ ] `wp_footer()` hook

#### 3.2 Template Parts Footer
- [ ] `template-parts/footer/footer-widgets.php`
- [ ] `template-parts/footer/footer-info.php` - Logo, description, social
- [ ] `template-parts/footer/footer-bottom.php` - Copyright, badges

#### 3.3 CSS Footer
- [ ] `assets/css/layout/_footer.css`
- [ ] Dark background styling
- [ ] Grid layout
- [ ] Link hover effects
- [ ] Social icons

---

### **Giai Đoạn 4: Homepage Sections (2-3 ngày)**

Dựa trên `Homepage/code.html`:

#### 4.1 Homepage Template
- [ ] `page-templates/template-home.php` hoặc `front-page.php`
- [ ] Include các section template parts

#### 4.2 Hero Section
- [ ] `template-parts/sections/hero.php`
- [ ] Badge với pulse animation
- [ ] Large heading với highlight
- [ ] Subheading
- [ ] Dual CTA buttons
- [ ] Hero image với decoration
- [ ] Floating stats card
- [ ] Background gradient blobs
- [ ] `assets/css/sections/_hero.css`

#### 4.3 Products Section
- [ ] `template-parts/sections/products-grid.php`
- [ ] Section header
- [ ] 4-column grid
- [ ] `template-parts/cards/card-product.php`:
  - Product image với hover zoom
  - Badge (Bán chạy, etc.)
  - Title + Price
  - Action buttons
- [ ] `assets/css/sections/_products.css`

#### 4.4 Benefits Section
- [ ] `template-parts/sections/benefits.php`
- [ ] 2-column layout
- [ ] Benefit items với icons
- [ ] Stats grid cards
- [ ] `assets/css/sections/_benefits.css`

#### 4.5 Reviews/Testimonials Section
- [ ] `template-parts/sections/reviews.php`
- [ ] `template-parts/cards/card-review.php`
- [ ] Featured large testimonial
- [ ] Smaller review cards
- [ ] Star ratings
- [ ] User avatars
- [ ] Trust badges
- [ ] `assets/css/sections/_reviews.css`

#### 4.6 Blog Section
- [ ] `template-parts/sections/blog-grid.php`
- [ ] Section header với "Xem tất cả" link
- [ ] 4-column post grid
- [ ] `template-parts/cards/card-post.php`
- [ ] `WP_Query` để lấy latest posts
- [ ] `assets/css/sections/_blog.css`

#### 4.7 Consultation Form Section
- [ ] `template-parts/sections/consultation-form.php`
- [ ] 2-column layout
- [ ] Feature checklist
- [ ] Contact form (shortcode support)
- [ ] `assets/css/sections/_cta.css`

#### 4.8 CTA Banner Section
- [ ] `template-parts/sections/cta-banner.php`
- [ ] Gradient background
- [ ] Large heading
- [ ] CTA button
- [ ] Blur decoration effects

#### 4.9 Partners Section
- [ ] `template-parts/sections/partners.php`
- [ ] Logo row với grayscale effect

---

### **Giai Đoạn 5: Archive/Category Template (1-2 ngày)**

Dựa trên `Category/code.html`:

#### 5.1 Archive Template
- [ ] `archive.php` và `category.php`
- [ ] Page header với breadcrumb
- [ ] Title + description
- [ ] Search box
- [ ] 12-column grid (3 sidebar + 9 content)

#### 5.2 Sidebar Archive
- [ ] `sidebar-archive.php`
- [ ] `template-parts/sidebar/sidebar-archive.php`
- [ ] Categories list với active state
- [ ] Post counts
- [ ] CTA box

#### 5.3 Archive Loop
- [ ] 3-column post grid
- [ ] Card post template
- [ ] Pagination / Load more

#### 5.4 CSS Archive
- [ ] `assets/css/pages/_archive.css`
- [ ] `assets/css/layout/_sidebar.css`

---

### **Giai Đoạn 6: Single Post Template (1-2 ngày)**

Dựa trên `Single-post-detail/code.html`:

#### 6.1 Single Template
- [ ] `single.php`
- [ ] Full-width header section (gradient)
- [ ] Breadcrumb
- [ ] Post meta (date, author, views)
- [ ] 12-column grid (8 content + 4 sidebar)

#### 6.2 Single Content
- [ ] `template-parts/content/content-single.php`
- [ ] Featured image
- [ ] Content với proper typography
- [ ] Block quote styling
- [ ] Expert tip box
- [ ] Share buttons
- [ ] Tags

#### 6.3 Sidebar Single
- [ ] `sidebar-single.php`
- [ ] Search widget
- [ ] Top products widget
- [ ] Compact contact form
- [ ] Categories cloud

#### 6.4 Related Posts / CTA
- [ ] Related posts hoặc CTA banner sau content

#### 6.5 CSS Single
- [ ] `assets/css/pages/_single.css`
- [ ] Typography cho blog content

---

### **Giai Đoạn 7: Single Product Template (1-2 ngày)**

Dựa trên `Single-product-detail/code.html`:

> **Lưu ý:** Có thể dùng Custom Post Type "Product" hoặc WooCommerce

#### 7.1 Product Template
- [ ] `single-product.php`
- [ ] Breadcrumb
- [ ] 2-column layout (gallery + info)

#### 7.2 Product Gallery
- [ ] Main image
- [ ] Thumbnail gallery

#### 7.3 Product Info
- [ ] Title + Price + Rating
- [ ] Description
- [ ] Feature checklist
- [ ] CTA buttons
- [ ] Trust badges

#### 7.4 Product Features Tabs
- [ ] Tab navigation
- [ ] Features grid
- [ ] FAQ accordion

#### 7.5 Product Reviews Section
- [ ] Reuse testimonials section
- [ ] Partner logos

#### 7.6 CSS Product
- [ ] `assets/css/pages/_single.css` (product specific)

---

### **Giai Đoạn 8: About Page Template (1 ngày)**

Dựa trên `About-us-page/code.html`:

#### 8.1 About Template
- [ ] `page-templates/template-about.php`
- [ ] Hero với wave divider

#### 8.2 About Sections
- [ ] `template-parts/sections/about-story.php`
- [ ] `template-parts/sections/about-vision.php`
- [ ] `template-parts/sections/about-values.php`
- [ ] `template-parts/sections/team.php`

#### 8.3 CSS About
- [ ] `assets/css/sections/_about.css`

---

### **Giai Đoạn 9: Supporting Pages (0.5 ngày)**

#### 9.1 404 Page
- [ ] `404.php`
- [ ] Custom 404 design

#### 9.2 Search Results
- [ ] `search.php`
- [ ] Search results layout

#### 9.3 Default Page
- [ ] `page.php`
- [ ] `template-parts/content/content-page.php`

---

### **Giai Đoạn 10: Interactive Features (1 ngày)**

#### 10.1 JavaScript
- [ ] `assets/js/navigation.js` - Menu functionality
- [ ] `assets/js/animations.js` - Scroll animations
- [ ] `assets/js/main.js` - General utilities

#### 10.2 Animations
- [ ] Fade in on scroll
- [ ] Counter animation for stats
- [ ] Hover lift effects
- [ ] Image zoom on hover
- [ ] Button active scale

---

### **Giai Đoạn 11: Child Theme Setup (0.5 ngày)**

#### 11.1 Child Theme `style.css`
```css
/*
Theme Name: SD Automation Child
Theme URI: https://sdautomation.vn
Description: Child theme for SD Automation
Author: SD Automation Team
Template: sd-automation
Version: 1.0.0
License: GNU General Public License v2 or later
Text Domain: sd-automation-child
*/
```

#### 11.2 Child Theme `functions.php`
```php
<?php
/**
 * SD Automation Child Theme Functions
 */

// Enqueue parent and child styles
function sd_automation_child_enqueue_styles() {
    wp_enqueue_style(
        'sd-automation-parent-style',
        get_template_directory_uri() . '/style.css'
    );
    wp_enqueue_style(
        'sd-automation-child-style',
        get_stylesheet_uri(),
        array('sd-automation-parent-style')
    );
}
add_action('wp_enqueue_scripts', 'sd_automation_child_enqueue_styles');
```

---

### **Giai Đoạn 12: Testing & Optimization (1 ngày)**

- [ ] Cross-browser testing (Chrome, Firefox, Safari, Edge)
- [ ] Mobile responsiveness (375px, 768px, 1024px, 1280px)
- [ ] Accessibility audit (keyboard nav, ARIA labels)
- [ ] Performance optimization
- [ ] SEO meta tags verification
- [ ] WordPress Coding Standards check
- [ ] Theme Unit Test

---

## 📊 Ước Tính Thời Gian

| Giai đoạn | Công việc | Thời gian |
|-----------|-----------|-----------|
| 1 | Theme Core Setup | 1 ngày |
| 2 | Header & Navigation | 1-2 ngày |
| 3 | Footer | 0.5 ngày |
| 4 | Homepage Sections | 2-3 ngày |
| 5 | Archive/Category | 1-2 ngày |
| 6 | Single Post | 1-2 ngày |
| 7 | Single Product | 1-2 ngày |
| 8 | About Page | 1 ngày |
| 9 | Supporting Pages | 0.5 ngày |
| 10 | Interactive Features | 1 ngày |
| 11 | Child Theme | 0.5 ngày |
| 12 | Testing & Optimization | 1 ngày |
| **Tổng** | | **12-17 ngày** |

---

## 🛠️ Công Nghệ & Dependencies

### WordPress
- WordPress 5.9+
- PHP 7.4+

### Fonts & Icons
- Google Fonts: Plus Jakarta Sans
- Google Material Symbols (Outlined)

### CSS
- Vanilla CSS với CSS Custom Properties
- Flexbox & CSS Grid
- No preprocessor (plain CSS)
- Mobile-first responsive design

### JavaScript
- Vanilla JS (ES6+)
- No jQuery dependency
- Intersection Observer for animations

### Optional Plugins
- Contact Form 7 hoặc WPForms (for forms)
- WooCommerce (nếu cần eCommerce)
- Yoast SEO (for SEO)

---

## 📝 Template Hierarchy Reference

```
Homepage:        front-page.php → page-templates/template-home.php → index.php
Single Post:     single.php → singular.php → index.php
Single Product:  single-product.php → single.php → singular.php → index.php
Category:        category.php → archive.php → index.php
Archive:         archive.php → index.php
Page:            page-{slug}.php → page.php → singular.php → index.php
Search:          search.php → index.php
404:             404.php → index.php
```

---

## ✅ File Creation Checklist

### Core Files
- [ ] `style.css`
- [ ] `functions.php`
- [ ] `inc/theme-setup.php`
- [ ] `inc/enqueue.php`
- [ ] `inc/widgets.php`
- [ ] `inc/template-tags.php`
- [ ] `inc/template-functions.php`
- [ ] `inc/walker-nav-menu.php`

### Templates
- [ ] `header.php`
- [ ] `footer.php`
- [ ] `index.php`
- [ ] `front-page.php`
- [ ] `single.php`
- [ ] `single-product.php`
- [ ] `page.php`
- [ ] `archive.php`
- [ ] `category.php`
- [ ] `search.php`
- [ ] `404.php`
- [ ] `sidebar.php`
- [ ] `sidebar-archive.php`
- [ ] `sidebar-single.php`

### Page Templates
- [ ] `page-templates/template-home.php`
- [ ] `page-templates/template-about.php`
- [ ] `page-templates/template-full-width.php`

### Template Parts (35 files)
- [ ] Header parts (3)
- [ ] Footer parts (3)
- [ ] Content parts (5)
- [ ] Cards (3)
- [ ] Sections (13)
- [ ] Sidebar (6)

### CSS Files (20+ files)
- [ ] Components (6)
- [ ] Layout (4)
- [ ] Sections (7)
- [ ] Pages (4)

### JS Files
- [ ] `navigation.js`
- [ ] `animations.js`
- [ ] `main.js`

---

*Kế hoạch được tạo: 30/01/2026*  
*Cập nhật: Classic Theme Structure*
