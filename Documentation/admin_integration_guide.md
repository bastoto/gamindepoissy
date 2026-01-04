# One-Pager Website + Admin CMS Integration Guide

> **Purpose**: Complete technical reference for AI agents to build one-pager websites that are fully integrated with this admin CMS backend. Follow this guide exactly to ensure compatibility.

---

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                         FRONTEND                                │
│  index.php (One-Pager HTML)                                     │
│       ↓                                                         │
│  js/content-loader.js → fetches → data/content.json             │
│  js/i18n.js → handles UI translations                           │
└─────────────────────────────────────────────────────────────────┘
                              ↑
                    JSON Data Exchange
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                          ADMIN                                  │
│  admin/index.php (Dashboard UI)                                 │
│       ↓                                                         │
│  admin/js/admin.js → calls → admin/api.php                      │
│       ↓                                                         │
│  Reads/Writes → data/content.json                               │
└─────────────────────────────────────────────────────────────────┘
```

---

## File Structure (Required)

```
project-root/
├── index.php                    # Main one-pager HTML
├── data/
│   ├── content.json             # All dynamic content (CRITICAL)
│   └── admin.json               # Admin credentials (auto-generated)
├── js/
│   ├── content-loader.js        # Loads & renders content.json
│   ├── i18n.js                  # Internationalization + getLocalizedContent()
│   └── main.js                  # UI interactions
├── css/
│   └── style.css                # Main styles
├── images/
│   └── menu/                    # Uploaded images directory
├── admin/
│   ├── index.php                # Admin dashboard
│   ├── api.php                  # API endpoints (save, translate, etc.)
│   ├── upload.php               # Image upload handler
│   ├── config.php               # Session & path configuration
│   ├── auth.php                 # Google OAuth authentication
│   ├── oauth-config.php         # OAuth credentials
│   └── js/
│       └── admin.js             # Admin panel JavaScript
└── Documentation/
    └── [docs...]
```

---

## Core Principle: content.json as Single Source of Truth

**ALL dynamic content must be stored in `data/content.json`**. The admin reads and writes this file. The frontend reads it via JavaScript.

### content.json Structure

```json
{
    "settings": {
        "languages": ["fr", "en", "es"]
    },
    "about": {
        "title": "French title",
        "title_en": "English title",
        "title_es": "Spanish title",
        "description": "French description...",
        "description_en": "English description...",
        "description_es": "Spanish description..."
    },
    "menu": [
        {
            "id": "section-unique-id",
            "title": "Category Name (French)",
            "title_en": "Category Name (English)",
            "title_es": "Category Name (Spanish)",
            "items": [
                {
                    "id": "item-unique-id",
                    "name": "Item Name (French)",
                    "name_en": "Item Name (English)",
                    "name_es": "Item Name (Spanish)",
                    "price": "19.50",
                    "description": "Description...",
                    "description_en": "...",
                    "description_es": "...",
                    "imageUrl": "admin/images/productimages/filename.jpg",
                    "note": "Optional note"
                }
            ]
        }
    ],
    "services": {
        "title": "Services Title",
        "title_en": "...",
        "title_es": "...",
        "items": [
            {
                "id": "service-unique-id",
                "name": "Service Name (French)",
                "name_en": "...",
                "name_es": "...",
                "icon": "fa-solid fa-icon-name",
                "active": "1"
            }
        ]
    },
    "hours": {
        "title": "...",
        "monday": { "open": "09:00", "close": "23:00", "closed": false },
        "tuesday": { "open": "09:00", "close": "23:00", "closed": false }
    },
    "contact": {
        "title": "...",
        "phone": "+33 1 23 45 67 89",
        "email": "contact@example.com",
        "address": {
            "street": "...",
            "city": "...",
            "googleMapsUrl": "https://..."
        }
    }
}
```

### Translation Convention

For any translatable field:
- Base field = French (default): `"title": "Titre"`
- English: `"title_en": "Title"`
- Spanish: `"title_es": "Título"`

The `getLocalizedContent()` function handles this automatically.

---

## Frontend Integration Requirements

### 1. Include Required Scripts (in order)

```html
<script src="js/i18n.js?v=<?= time() ?>"></script>
<script src="js/content-loader.js?v=<?= time() ?>"></script>
<script src="js/main.js?v=<?= time() ?>"></script>
```

### 2. The getLocalizedContent() Function (in i18n.js)

```javascript
// MUST be defined in i18n.js
function getLocalizedContent(obj, property) {
    if (!obj) return '';
    
    const lang = window.currentLanguage || 'fr';
    
    // Try language-specific property first (e.g., name_en, title_es)
    const localizedKey = `${property}_${lang}`;
    if (obj[localizedKey] && obj[localizedKey].trim() !== '') {
        return decodeHtmlEntities(obj[localizedKey]);
    }
    
    // Fall back to base property (French)
    if (obj[property]) {
        return decodeHtmlEntities(obj[property]);
    }
    
    return '';
}

function decodeHtmlEntities(str) {
    if (!str || typeof str !== 'string') return str;
    const txt = document.createElement('textarea');
    txt.innerHTML = str;
    return txt.value;
}
```

### 3. Content Loader Pattern (content-loader.js)

```javascript
// Cache content globally
window.menuContent = null;

document.addEventListener('DOMContentLoaded', async () => {
    await loadDynamicContent();

    // Re-render on language change
    window.addEventListener('languageChanged', (e) => {
        if (window.menuContent) {
            renderAllCategories(window.menuContent);
            renderServices(window.menuContent.services.items);
            // ... re-render other dynamic sections
        }
    });
});

async function loadDynamicContent() {
    const response = await fetch('data/content.json?v=' + Date.now());
    const content = await response.json();
    window.menuContent = content;
    
    // Render each section
    renderAbout(content.about);
    renderServices(content.services.items);
    renderAllCategories(content); // Menu
    // ... etc
}
```

### 4. HTML Structure for Dynamic Sections

Each section that receives dynamic content needs:
1. An ID or selector for JavaScript to find it
2. Minimal static HTML (just the container)

```html
<!-- Menu Section -->
<section class="py-24 bg-zinc-900" id="menu">
    <div class="max-w-7xl mx-auto px-8">
        <h2 data-i18n="menu.title">Notre Menu</h2>
        <!-- Content loaded dynamically by content-loader.js -->
    </div>
</section>

<!-- Services/Features Grid -->
<div id="features-grid">
    <!-- Populated by renderServices() -->
</div>
```

### 5. Static Text Translation (data-i18n)

For static UI text that doesn't come from content.json:

```html
<h2 data-i18n="about.title">À propos de nous</h2>
<button data-i18n="contact.call">Appeler maintenant</button>
```

These are translated by i18n.js using the hardcoded `translations` object within that file.

---

## Admin Panel Integration

### 1. API Endpoints (admin/api.php)

The admin's `api.php` must handle these actions:

| Action | Method | Description |
|--------|--------|-------------|
| `getContent` | GET | Returns content.json |
| `saveContent` | POST | Saves updated content.json |
| `translate` | POST | Translates text using Google Translate API |
| `uploadImage` | POST | Handled by upload.php separately |

### 2. Admin JavaScript Pattern (admin/js/admin.js)

```javascript
// Global content cache
let contentData = null;

// Load content on page load
async function loadContent() {
    const response = await fetch('api.php?action=getContent');
    contentData = await response.json();
    populateForm(contentData);
}

// Save changes
async function saveContent() {
    const response = await fetch('api.php?action=saveContent', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(contentData)
    });
    // Handle response
}

// Update contentData directly when user edits
function updateProperty(path, value) {
    // Update the in-memory contentData object
    // Then call saveContent() or auto-save
}
```

### 3. Dynamic Menu Editor Pattern

For array-based sections like menu:

```javascript
// Render all menu sections
function renderMenuSections() {
    const container = document.getElementById('menu-editor-container');
    container.innerHTML = '';
    
    contentData.menu.forEach((section, sectionIndex) => {
        const sectionEl = renderMenuSection(section, sectionIndex);
        container.appendChild(sectionEl);
    });
}

// Add new section
function addMenuSection() {
    contentData.menu.push({
        id: 'section-' + Date.now(),
        title: 'Nouvelle catégorie',
        items: []
    });
    renderMenuSections();
}

// Add item to section
function addMenuItemToSection(sectionIndex) {
    contentData.menu[sectionIndex].items.push({
        id: 'item-' + Date.now(),
        name: 'Nouveau plat',
        price: '0.00',
        description: '',
        imageUrl: '',
        note: ''
    });
    renderMenuSections();
}
```

### 4. Image Upload Pattern

```javascript
async function handleImageUpload(input, sectionIndex, itemIndex) {
    const file = input.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('image', file);

    const response = await fetch('upload.php', {
        method: 'POST',
        body: formData
    });

    const result = await response.json();
    
    if (result.success) {
        // Update contentData with the new image path
        contentData.menu[sectionIndex].items[itemIndex].imageUrl = result.imageUrl;
        // Update preview
    }
}
```

### 5. Session Requirements (admin/config.php)

```php
<?php
// Session configuration - MUST match across all admin files
session_name('RESTAURANT_ADMIN');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Any file that needs auth must include config.php FIRST
require_once 'config.php';
```

---

## Translation System

### Automatic Translation Flow

1. User edits French text in admin
2. Clicks "Translate" button
3. Admin calls `api.php?action=translate`
4. API uses Google Translate to generate `_en`, `_es` versions
5. Saves all versions to content.json

### Translatable Fields Registry (in api.php)

```php
$translatableFields = [
    'title', 'description', 'description2', 'name', 'note', 'section_name'
];

function translateContent($content, $sourceLang, $targetLangs) {
    // Recursively find and translate all translatable fields
    // Add _en, _es suffixes for each target language
}
```

---

## CSS Requirements for Menu Items

The dynamic menu uses this card structure:

```css
.menu__item {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;        /* CRITICAL for image cards */
    border-radius: 0.5rem;
    background: #27272a;
    padding: 0;
    display: block;
}

.menu__item img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
```

---

## Checklist for New One-Pager Integration

1. [ ] Create `data/content.json` with proper structure
2. [ ] Ensure `js/i18n.js` has `getLocalizedContent()` function
3. [ ] Create `js/content-loader.js` that:
   - Fetches content.json
   - Renders each section
   - Listens for `languageChanged` event
4. [ ] HTML sections have IDs/containers for dynamic content
5. [ ] Static text uses `data-i18n` attributes
6. [ ] Admin panel has matching editors for each content section
7. [ ] `admin/upload.php` includes `config.php` for session
8. [ ] All admin files include `config.php` for consistent session handling
9. [ ] Image paths in content.json are relative: `admin/images/productimages/filename.jpg`
10. [ ] Frontend prepends path if needed: `../admin/images/productimages/` for admin preview

---

## Common Pitfalls to Avoid

1. **Missing getLocalizedContent()**: Causes "function not defined" error
2. **Static HTML not cleared**: Old hardcoded content appears after dynamic content
3. **Session mismatch**: Different session names between admin files causes 401 errors
4. **No aspect-ratio on cards**: Image cards collapse with absolute-positioned children
5. **CSS conflicts**: Old `.menu__item` styles with `padding` and `flex` break new layout
6. **Double HTML encoding**: `&amp;amp;` instead of `&` - use `JSON_UNESCAPED_UNICODE`
7. **Missing language change handler**: Content doesn't update when user switches language

---

## Summary

The key principle is **content.json as the single source of truth**:
- Frontend reads it via JavaScript
- Admin modifies it via API
- Translations are stored as `field_en`, `field_es` suffixes
- `getLocalizedContent()` retrieves the right translation at runtime

Follow this pattern exactly and any one-pager website will integrate seamlessly with the admin CMS.
