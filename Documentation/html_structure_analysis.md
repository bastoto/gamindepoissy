# Le Gamin de Poissy - Technical HTML Structure Analysis

> Detailed technical analysis of the website's HTML implementation, CSS framework, and component architecture

---

## 📊 File Overview

- **File Size:** 546,307 bytes (533 KB)
- **Total Lines:** 12,837 lines
- **Language:** HTML with embedded CSS and JavaScript
- **Platform:** Built on eatbu.com restaurant platform (DISH Digital GmbH)

---

## 🎨 CSS Framework & Styling

### Date/Time Picker Component
The website uses **xdsoft_datetimepicker** for reservation functionality:
- Custom styled date picker with light and dark themes
- Responsive calendar interface
- Time selection with scrollable time boxes
- French localization support

### Core CSS Architecture

#### Base Styles
```css
- Responsive design with mobile-first approach
- Breakpoints: 374px, 767px, 768px, 1024px, 1439px, 1440px
- Smooth scrolling with overflow-y: scroll
- Custom scrollbar styling for webkit browsers
```

#### Button System
- **Primary buttons:** Uppercase text, 8px border-radius, responsive padding
- **Secondary buttons:** Similar styling with different color scheme
- **CTA buttons:** Integrated into navigation with special styling

#### Utility Classes
- `.clearfix` - Float clearing
- `.hidden` - Display none
- `.visible-xs` / `.hidden-xs` - Responsive visibility
- `.divider-mark` - 80px x 4px decorative divider

---

## 🧭 Navigation System

### Mobile Navigation (< 1440px)
- **Slide-in menu** from right side (360px width)
- Fixed positioning with overlay backdrop
- Hamburger menu icon (50px x 50px)
- Smooth transitions (0.3s ease-out)
- Touch-friendly spacing (24px margins)

### Desktop Navigation (≥ 1440px)
- **Horizontal navigation bar** (80px height)
- Flexbox layout with centered alignment
- Auto-width navigation items
- No overlay or slide-in behavior
- Uppercase text transformation

### Navigation Components
1. **Header Logo**
   - Max width: 250px (mobile), flexible (desktop)
   - Height: 48px (mobile), 80px (desktop)
   - Supports both image and text logos
   - Icon size: 40px (mobile), 48px (desktop)

2. **Main Navigation Links**
   - Icon + text format (mobile)
   - Text only (desktop)
   - 24px icon size with 24px right margin
   - Capitalized text (mobile), uppercase (desktop)

3. **Social Links Module**
   - Grid layout: 4 columns (mobile/tablet)
   - Inline layout (desktop)
   - Icon size: 40px (mobile), 32px (desktop)
   - 16px spacing between icons

---

## 🏗️ Website Structure

### Meta Tags & SEO
```html
- Charset: UTF-8
- Viewport: width=device-width, initial-scale=1
- Canonical URL: https://le-gamin-de-poissy.eatbu.com/?lang=fr
- Open Graph tags for social sharing
- Restaurant-specific schema markup
- Geo-location data (latitude/longitude)
- Multi-language support (16 languages via hreflang)
```

### Third-Party Integrations

#### Analytics & Tracking
- **Google Tag Manager** (GTM-PBCVNLR)
- **Facebook Pixel** (ID: 1565392087267488)
- Custom data layer for event tracking

#### External Resources
- **CDN:** cdn.website.dish.co for media assets
- **Fonts:** Custom web fonts (likely Google Fonts)
- **Icons:** Font-based icon system

---

## 📱 Responsive Design Patterns

### Breakpoint Strategy
| Breakpoint | Target | Key Changes |
|------------|--------|-------------|
| < 375px | Small phones | Reduced logo width |
| 375-767px | Phones | Mobile navigation, stacked layout |
| 768-1023px | Tablets | Adjusted spacing, hybrid navigation |
| 1024-1439px | Small desktops | Transition to desktop layout |
| ≥ 1440px | Large desktops | Full horizontal navigation, max spacing |

### Mobile-First Features
- Touch-friendly tap targets (minimum 44px)
- Simplified navigation with icons
- Collapsible menu sections
- Optimized image loading
- Reduced content density

---

## 🔧 Component Modules

### Module Naming Convention
The website uses a modular CSS architecture with `.mod-` prefix:
- `.mod-website-navigation` - Main navigation component
- `.mod-social-links` - Social media links
- `.mod-static-content` - Content sections
- `.mod-website-map` - Site map/footer

### Navigation Module Features
```css
.mod-website-navigation {
  - Fixed header positioning
  - Z-index layering (overlay: 9, navigation: 10)
  - Responsive flex layout
  - Smooth transitions for mobile menu
  - Multiple display modes (mobile/tablet/desktop)
}
```

### Wrapper System
- **`.wrapper`** - Container for grouped navigation items
  - Mobile: Full width, stacked
  - Desktop: Rounded background (8px radius), min-width 235px
  - Background: #f2f3f5 (light gray)
  - Padding: 6px 13px

---

## 🎯 Key Technical Features

### 1. **Anchor Navigation**
```css
body > section > a.anchor {
  position: absolute;
  top: -46px; /* Offset for fixed header */
}
```

### 2. **Scroll Management**
- Custom scrollbar styling
- Smooth scroll behavior
- Fade effects for content overflow
- Scroll-hidden class for modal states

### 3. **Loading States**
```css
body .loading * {
  cursor: wait !important;
}
```

### 4. **Overlay System**
- Semi-transparent backdrop (opacity: 0.5)
- Pointer events control
- Smooth fade transitions (0.45s)
- Full viewport coverage

---

## 🌐 Multi-Language Support

### Language Switcher
- 16 supported languages
- Dropdown/list format on mobile
- URL parameter: `?lang=fr`
- Hreflang tags for SEO

### Supported Languages
Czech, German, English, Spanish, French, Croatian, Italian, Hungarian, Dutch, Polish, Portuguese, Romanian, Russian, Slovak, Turkish, Ukrainian

---

## 📋 Implementation Recommendations

### For Recreating This Website

#### 1. **HTML Structure**
```html
<!DOCTYPE html>
<html lang="fr">
<head>
  <!-- Meta tags, SEO, Open Graph -->
  <!-- CSS files -->
</head>
<body>
  <!-- Navigation module -->
  <nav class="mod-website-navigation">
    <!-- Logo, menu, social links -->
  </nav>
  
  <!-- Content sections -->
  <section id="home">
    <!-- Hero section -->
  </section>
  
  <section id="about">
    <!-- About content -->
  </section>
  
  <!-- Additional sections -->
  
  <!-- Footer -->
  <footer>
    <!-- Contact, legal, social -->
  </footer>
</body>
</html>
```

#### 2. **CSS Organization**
- **Base styles** - Reset, typography, utilities
- **Layout** - Grid, flexbox, containers
- **Components** - Navigation, buttons, cards
- **Modules** - Reusable UI patterns
- **Responsive** - Media queries, breakpoints
- **Themes** - Color schemes, dark mode

#### 3. **JavaScript Requirements**
- **Navigation toggle** - Mobile menu open/close
- **Smooth scrolling** - Anchor link navigation
- **Date picker** - Reservation system
- **Form validation** - Contact forms
- **Analytics** - Event tracking
- **Language switcher** - Multi-language support

#### 4. **Performance Optimization**
- Minified CSS/JS
- Lazy loading images
- CDN for static assets
- Async script loading
- Critical CSS inline

---

## 🎨 Design System Elements

### Color Palette (from CSS)
- **Primary Background:** #fff (white)
- **Secondary Background:** #f5f5f5 (light gray)
- **Wrapper Background:** #f2f3f5 (light blue-gray)
- **Border Color:** #ddd, #ccc (gray shades)
- **Text Colors:** #333, #666, #999 (dark to light gray)
- **Accent Colors:** #3af (blue), #ff8000 (orange), #c50 (dark orange)
- **Dark Theme:** #000, #0a0a0a, #0e0e0e (black shades)

### Typography
- **Font Family:** "Helvetica Neue", Helvetica, Arial, sans-serif
- **Font Sizes:** 10px - 48px (responsive scaling)
- **Text Transform:** Uppercase for navigation, capitalize for mobile
- **Line Heights:** Optimized for readability (1.0 - 1.5)

### Spacing System
- **Small:** 5px, 8px, 10px
- **Medium:** 16px, 24px, 30px
- **Large:** 40px, 48px, 80px
- **Margins:** Consistent 24px for navigation items
- **Padding:** 9px (mobile), 14px 40px (desktop) for buttons

### Border Radius
- **Buttons:** 8px
- **Inputs:** 3px
- **Wrappers:** 8px
- **Scrollbars:** 3px, 10px, 16px

---

## 🔍 Notable Implementation Details

### 1. **Fixed Header with Offset Anchors**
The website uses negative top positioning on anchor tags to account for the fixed header height, ensuring smooth scroll-to-section functionality.

### 2. **Responsive Navigation Transformation**
The navigation completely transforms between mobile and desktop:
- Mobile: Vertical slide-in menu
- Desktop: Horizontal inline menu
- Smooth transition at 1440px breakpoint

### 3. **Social Links Dual Display**
Social links appear in two locations:
- Mobile/Tablet: Inside navigation menu
- Desktop: Separate module in header
- Controlled via display properties at breakpoints

### 4. **Modular CSS Architecture**
Each major component is encapsulated in a `.mod-*` class, making it easy to:
- Maintain and update components independently
- Reuse components across pages
- Override styles without conflicts

---

## 📦 Assets & Resources

### Images
- **Logo:** `https://cdn.website.dish.co/media/68/32/7087761/Le-Gamin-de-Poissy-logo-png.jpg`
- **OG Images:** Multiple images for social sharing
- **Background Images:** Embedded as base64 data URIs

### External Dependencies
- **eatbu.com Platform:** Restaurant booking system
- **DISH Digital GmbH:** Website builder platform
- **Google Tag Manager:** Analytics
- **Facebook Pixel:** Social tracking

---

## ✅ Checklist for Recreation

### Phase 1: Structure
- [ ] Create HTML semantic structure
- [ ] Set up meta tags and SEO
- [ ] Implement multi-language support
- [ ] Add Open Graph tags

### Phase 2: Styling
- [ ] Build CSS framework (base, layout, components)
- [ ] Implement responsive breakpoints
- [ ] Create navigation system (mobile + desktop)
- [ ] Style buttons and forms
- [ ] Add date picker component

### Phase 3: Functionality
- [ ] Mobile menu toggle
- [ ] Smooth scroll navigation
- [ ] Language switcher
- [ ] Contact form
- [ ] Reservation system integration
- [ ] Analytics tracking

### Phase 4: Content
- [ ] Add restaurant information
- [ ] Populate menu items
- [ ] Add images and media
- [ ] Create about section
- [ ] Add opening hours
- [ ] Include contact details

### Phase 5: Optimization
- [ ] Minify CSS/JS
- [ ] Optimize images
- [ ] Test responsive design
- [ ] Validate HTML/CSS
- [ ] Test cross-browser compatibility
- [ ] Performance audit

---

## 🎓 Key Takeaways

1. **Platform-Based:** Built on eatbu.com restaurant platform, not custom coded
2. **Modular Design:** Uses component-based CSS architecture
3. **Mobile-First:** Responsive design with mobile as priority
4. **Performance:** Optimized with CDN, async loading, minification
5. **Accessibility:** Semantic HTML, proper ARIA labels, keyboard navigation
6. **SEO-Optimized:** Comprehensive meta tags, schema markup, multi-language
7. **Third-Party Integration:** Google Analytics, Facebook Pixel, booking system

---

## 🔗 Related Documentation

- [Restaurant Content Documentation](file:///C:/Users/basti/.gemini/antigravity/brain/7c055076-8bdc-4706-a000-14a8a7044288/restaurant_documentation.md) - Complete menu and business information
- [HTML Reference File](file:///c:/wamp64/www/GaminDePoissy/Documentation/websitehtmlreference.html) - Full HTML source code
