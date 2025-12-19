# Le Gamin de Poissy - Restaurant Website

A stunning, modern restaurant website featuring elegant design, smooth animations, and multi-language support.

## 🎨 Features

- **Modern Design**: Dark elegant theme with gold accents
- **Responsive**: Fully responsive design for mobile, tablet, and desktop
- **Animations**: Subtle scroll animations and hover effects
- **Multi-Language**: French and English support with easy language switching
- **Interactive**: Smooth scroll navigation, mobile menu, dynamic opening hours
- **SEO Optimized**: Semantic HTML, meta tags, and proper structure

## 📁 Project Structure

```
GaminDePoissy/
├── index.html              # Main HTML file
├── css/
│   ├── style.css          # Main stylesheet with design system
│   └── animations.css     # Animation styles
├── js/
│   ├── main.js            # Core JavaScript functionality
│   └── i18n.js            # Multi-language support
├── images/
│   ├── images.jpg         # Restaurant logo
│   └── hero-background.png # Hero section background
└── Documentation/
    ├── restaurant_documentation.md
    ├── html_structure_analysis.md
    └── multilingual_strategy.md
```

## 🚀 Getting Started

### Local Development

1. **Using WAMP/XAMPP**:
   - Place the project in your `www` or `htdocs` folder
   - Access via `http://localhost/GaminDePoissy/`

2. **Using VS Code Live Server**:
   - Install the Live Server extension
   - Right-click `index.html` and select "Open with Live Server"

3. **Using Python**:
   ```bash
   cd c:\wamp64\www\GaminDePoissy
   python -m http.server 8000
   ```
   Access via `http://localhost:8000/`

## 🌍 Multi-Language Support

The website supports French (default) and English:

- **Switch Language**: Use the dropdown in the navigation
- **URL Parameter**: Add `?lang=en` for English
- **Persistent**: Language preference saved in localStorage

### Adding More Languages

Edit `js/i18n.js` and add translations:

```javascript
const translations = {
    fr: { /* French translations */ },
    en: { /* English translations */ },
    es: { /* Add Spanish */ }
};
```

## 🎨 Design System

### Colors
- **Primary**: `#1a1a1a` (Dark background)
- **Secondary**: `#2a2a2a` (Card backgrounds)
- **Accent**: `#d4af37` (Gold)
- **Text**: `#ffffff` (White)

### Typography
- **Headings**: Playfair Display (serif)
- **Body**: Inter (sans-serif)
- **Accent**: Cormorant Garamond (serif)

### Spacing Scale
- XS: 0.5rem (8px)
- SM: 1rem (16px)
- MD: 2rem (32px)
- LG: 4rem (64px)
- XL: 6rem (96px)

## 📱 Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1023px
- **Desktop**: ≥ 1024px

## ✨ Features in Detail

### Navigation
- Fixed header with blur effect
- Mobile hamburger menu
- Smooth scroll to sections
- Active link highlighting

### Hero Section
- Full-viewport height
- Parallax background effect
- Animated scroll indicator
- CTA buttons

### Menu Section
- Organized by categories
- Hover effects on items
- Special offers highlighted
- Responsive grid layout

### Opening Hours
- Current day highlighted
- Real-time open/closed status
- Weekly schedule display

### Contact Section
- Clickable phone and email
- Google Maps integration
- Contact form ready

## 🔧 Customization

### Update Menu Items
Edit `index.html` in the menu section:

```html
<div class="menu__item">
    <div class="menu__item-header">
        <h4 class="menu__item-name">Dish Name</h4>
        <span class="menu__item-price">€XX.XX</span>
    </div>
    <p class="menu__item-description">Description</p>
</div>
```

### Update Opening Hours
Edit `js/main.js` in the `initOpeningHours()` function:

```javascript
const schedule = {
    0: { open: 10 * 60, close: 16 * 60 }, // Sunday
    1: null, // Monday: Closed
    // ... etc
};
```

### Change Colors
Edit CSS variables in `css/style.css`:

```css
:root {
    --color-primary: #1a1a1a;
    --color-accent: #d4af37;
    /* ... etc */
}
```

## 🎯 Next Steps (Phase 2)

### Backend Admin System
- User authentication
- Content management interface
- Menu editor
- Opening hours editor
- Image upload
- Multi-language content management

## 📄 License

© 2024 Le Gamin de Poissy. All rights reserved.

## 🤝 Support

For questions or support, contact:
- Email: contactlegamindepoissy@gmail.com
- Phone: +33 1 39 19 59 03

---

**Built with ❤️ using HTML, CSS, and JavaScript**
