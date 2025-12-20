# Admin CMS Architecture Documentation

> **Purpose**: This document explains the architecture, stack, and implementation approach for a lightweight, file-based admin CMS system. Use this as a blueprint to create similar admin systems for any static or semi-static website.

---

## 📋 System Overview

This is a **lightweight, file-based Content Management System (CMS)** that allows non-technical users to edit website content through a modern admin interface without requiring a database.

### Core Concept

1. **Website content** is stored in a JSON file (`data/content.json`)
2. **Admin credentials** are stored in a separate JSON file (`data/admin.json`)
3. A **PHP-based admin panel** provides authentication and content editing
4. **JavaScript** dynamically loads content on the public website
5. Changes are saved back to JSON files via PHP API

---

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+** - Server-side logic, authentication, file operations
- **JSON** - Data storage (no database required)
- **Apache/.htaccess** - URL routing and security (optional)

### Frontend (Admin Panel)
- **Tailwind CSS (CDN)** - Modern utility-first CSS framework
- **Vanilla JavaScript** - No frameworks, pure ES6+
- **Heroicons** - Professional SVG icons (embedded inline)
- **Google Fonts (Inter)** - Modern typography

### Frontend (Public Website)
- **Vanilla JavaScript** - Dynamic content loading
- **Fetch API** - Asynchronous data retrieval
- **CSS** - Custom styling for public site

### Design Philosophy
- **Dark theme** - Professional, modern aesthetic
- **Monochrome icons** - Clean, consistent visual language
- **Tailwind utility classes** - Rapid development, maintainable code
- **No build process** - Direct CDN usage, no compilation needed

---

## 📁 File Structure

```
project-root/
├── admin/                      # Admin panel (protected)
│   ├── index.php              # Main admin interface
│   ├── auth.php               # Authentication logic
│   ├── api.php                # API endpoints for CRUD operations
│   ├── css/
│   │   └── admin.css          # Minimal custom CSS (mostly Tailwind)
│   └── js/
│       └── admin.js           # Admin panel logic
├── data/                       # Data storage
│   ├── content.json           # Website content (public)
│   ├── admin.json             # Admin credentials (protected)
│   └── .htaccess              # Optional: Protect admin.json
├── js/
│   └── content-loader.js      # Dynamic content loader for public site
├── css/
│   └── style.css              # Public website styles
└── index.php                  # Public website (converted from HTML)
```

---

## 🔐 Authentication System

### Setup Flow
1. First visit: No `admin.json` exists → Show setup screen
2. User creates password → Hash with `password_hash()` → Save to `admin.json`
3. Session created with `$_SESSION['admin_logged_in'] = true`

### Login Flow
1. User enters password
2. PHP verifies with `password_verify()` against stored hash
3. Session created on success

### Security Features
- **Password hashing** using PHP's `password_hash()` (bcrypt)
- **Session-based authentication** (`$_SESSION`)
- **CSRF protection** (can be added)
- **File permissions** - Protect `data/admin.json` from direct access

### Key Files
- [`admin/auth.php`](file:///c:/wamp64/www/GaminDePoissy/admin/auth.php) - Authentication logic
- [`admin/api.php`](file:///c:/wamp64/www/GaminDePoissy/admin/api.php) - API endpoints

---

## 📊 Data Structure

### content.json Structure
```json
{
  "about": {
    "title": "About Us",
    "description": "...",
    "description2": "..."
  },
  "menu": {
    "specials": [
      {
        "id": "item-123",
        "name": "Dish Name",
        "price": "19.50",
        "imageUrl": "https://...",
        "description": "Optional description",
        "note": "Optional note"
      }
    ],
    "starters": [...],
    "mains": {
      "viandes": [...],
      "burgers": [...],
      "vegetarien": [...]
    },
    "salads": [...],
    "tartares": [...],
    "fish": [...],
    "desserts": [...]
  },
  "hours": {
    "monday": { "open": true, "hours": "09:00 - 23:30" },
    "tuesday": { "open": true, "hours": "09:00 - 23:30" },
    ...
  },
  "contact": {
    "address": {
      "street": "...",
      "additional": "...",
      "city": "...",
      "country": "..."
    },
    "phone": {
      "main": "...",
      "mobile": "..."
    },
    "email": "..."
  }
}
```

### admin.json Structure
```json
{
  "password": "$2y$10$hashedPasswordHere..."
}
```

---

## 🎨 Admin UI Design System

### Color Palette (Dark Theme)
```css
--bg-primary: #0a0a0a (zinc-950)
--bg-secondary: #111111 (zinc-900)
--bg-tertiary: #1a1a1a (zinc-800)
--border: #27272a (zinc-800)
--text-primary: #ffffff (white)
--text-secondary: #a3a3a3 (zinc-400)
--accent: #6366f1 (primary-500)
```

### Component Structure
1. **Sidebar Navigation** - Fixed left sidebar with section links
2. **Header** - Sticky top bar with save button
3. **Content Sections** - Scrollable main area with forms
4. **Modal Dialogs** - Custom modals for confirmations/alerts
5. **Toast Notifications** - Success messages (top-right)

### Key UI Features
- **Smooth scroll** navigation between sections
- **Live image preview** for menu items
- **Labeled inputs** with clear field descriptions
- **Professional SVG icons** (Heroicons style)
- **Custom modals** instead of browser alerts
- **Loading overlay** during save operations

---

## 🔄 Data Flow

### Public Website → Content Loading
```
1. User visits index.php
2. JavaScript (content-loader.js) executes on DOMContentLoaded
3. Fetch request to data/content.json?v=timestamp (cache busting)
4. Parse JSON response
5. Dynamically render content into DOM
6. Apply CSS animations (fade-in)
```

### Admin Panel → Content Editing
```
1. User logs in → Session created
2. Admin panel loads current content from content.json
3. User edits content in forms
4. User clicks "Save All Changes"
5. JavaScript collects all form data
6. POST request to api.php?action=saveContent
7. PHP validates session
8. PHP writes to content.json with file_put_contents()
9. Success response → Show toast notification
```

### API Endpoints (api.php)
- `?action=saveContent` - Save all content (POST)
- `?action=setup` - Initial password setup (POST)
- `?action=login` - Authenticate user (POST)
- `?action=logout` - Destroy session (POST)

---

## 🚀 Implementation Guide

### Step 1: Analyze Existing Website

**Identify editable sections:**
1. Review the static HTML website
2. Identify content that should be editable:
   - Text blocks (about, descriptions)
   - Lists (menu items, services, features)
   - Contact information
   - Opening hours
   - Images/media URLs
3. Map each section to a JSON structure

**Example Analysis:**
```html
<!-- Static HTML -->
<section class="about">
  <h2>About Us</h2>
  <p>We are a family restaurant...</p>
</section>

<!-- Maps to JSON -->
{
  "about": {
    "title": "About Us",
    "description": "We are a family restaurant..."
  }
}
```

### Step 2: Create Data Structure

**Design content.json:**
1. Create hierarchical structure matching website sections
2. Use arrays for repeating items (menu items, team members, etc.)
3. Use objects for single items (about, contact, etc.)
4. Include all necessary fields (text, URLs, booleans, etc.)

**Best Practices:**
- Use descriptive keys (`description` not `desc`)
- Include optional fields with empty strings
- Use consistent naming conventions
- Add unique IDs for list items

### Step 3: Build Admin Backend

**Create PHP files:**

1. **auth.php** - Authentication logic
   ```php
   session_start();
   
   function isLoggedIn() {
       return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
   }
   
   function requireAuth() {
       if (!isLoggedIn()) {
           http_response_code(401);
           exit(json_encode(['success' => false, 'message' => 'Unauthorized']));
       }
   }
   ```

2. **api.php** - CRUD operations
   ```php
   require_once 'auth.php';
   
   $action = $_GET['action'] ?? '';
   
   switch ($action) {
       case 'saveContent':
           requireAuth();
           $data = json_decode(file_get_contents('php://input'), true);
           file_put_contents('../data/content.json', json_encode($data, JSON_PRETTY_PRINT));
           echo json_encode(['success' => true]);
           break;
       // ... other actions
   }
   ```

3. **index.php** - Admin interface (see UI section)

### Step 4: Build Admin Frontend

**HTML Structure (Tailwind CSS):**
```html
<html class="dark scroll-smooth">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { primary: {...} } } }
        }
    </script>
</head>
<body class="bg-zinc-950 text-white">
    <!-- Sidebar -->
    <aside class="w-60 bg-zinc-900 fixed left-0 top-0 bottom-0">
        <nav>
            <a href="#section1" class="sidebar-nav-item">Section 1</a>
            <a href="#section2" class="sidebar-nav-item">Section 2</a>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <div class="ml-60">
        <header class="sticky top-0 bg-zinc-900">
            <button id="save-btn">Save Changes</button>
        </header>
        
        <main>
            <section id="section1" class="scroll-mt-20">
                <!-- Form inputs -->
            </section>
        </main>
    </div>
</body>
</html>
```

**JavaScript Logic:**
```javascript
// Load content
async function loadContent() {
    const response = await fetch('../data/content.json');
    const data = await response.json();
    populateForm(data);
}

// Save content
async function saveContent() {
    const data = collectFormData();
    const response = await fetch('api.php?action=saveContent', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    const result = await response.json();
    if (result.success) showToast('Saved successfully!');
}
```

### Step 5: Make Website Dynamic

**Convert static HTML to PHP:**
1. Rename `index.html` to `index.php`
2. Keep HTML structure intact
3. Add JavaScript content loader

**Create content-loader.js:**
```javascript
document.addEventListener('DOMContentLoaded', async () => {
    const response = await fetch('data/content.json?v=' + Date.now());
    const content = await response.json();
    
    // Render about section
    document.querySelector('.about h2').textContent = content.about.title;
    document.querySelector('.about p').textContent = content.about.description;
    
    // Render menu items
    const menuContainer = document.querySelector('.menu-items');
    content.menu.starters.forEach(item => {
        const div = document.createElement('div');
        div.innerHTML = `
            <h3>${item.name}</h3>
            <p>${item.price}€</p>
            ${item.imageUrl ? `<img src="${item.imageUrl}">` : ''}
        `;
        menuContainer.appendChild(div);
    });
});
```

**Link in index.php:**
```html
<script src="js/content-loader.js"></script>
```

### Step 6: Add Security

**Protect admin.json:**
```apache
# data/.htaccess
<Files "admin.json">
    Order allow,deny
    Deny from all
</Files>
```

**Or use PHP check:**
```php
// At top of api.php
if (strpos($_SERVER['REQUEST_URI'], 'admin.json') !== false) {
    http_response_code(403);
    exit('Forbidden');
}
```

---

## 🎯 Key Implementation Patterns

### Pattern 1: Data-Field Attributes
Use `data-field` attributes to map inputs to JSON structure:
```html
<input type="text" data-field="name" value="${item.name}">
<input type="text" data-field="price" value="${item.price}">
```

Collect data:
```javascript
const item = {
    name: element.querySelector('[data-field="name"]').value,
    price: element.querySelector('[data-field="price"]').value
};
```

### Pattern 2: Dynamic Element Creation
Generate form elements dynamically:
```javascript
function createMenuItem(item, index) {
    const div = document.createElement('div');
    div.className = 'bg-zinc-800 p-4 rounded-lg';
    div.innerHTML = `
        <input data-field="name" value="${item.name}">
        <input data-field="price" value="${item.price}">
        <button onclick="removeItem(${index})">Remove</button>
    `;
    return div;
}
```

### Pattern 3: Custom Modals
Replace browser alerts with custom modals:
```javascript
function customConfirm(title, message) {
    return new Promise((resolve) => {
        showModal(title, message, 'warning', [
            { text: 'Cancel', onClick: () => resolve(false) },
            { text: 'Confirm', onClick: () => resolve(true) }
        ]);
    });
}

// Usage
if (await customConfirm('Delete Item', 'Are you sure?')) {
    deleteItem();
}
```

### Pattern 4: Smooth Navigation
Implement smooth scroll to sections:
```javascript
document.querySelectorAll('.sidebar-nav-item').forEach(item => {
    item.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = item.getAttribute('href').substring(1);
        document.getElementById(targetId).scrollIntoView({ 
            behavior: 'smooth', 
            block: 'start' 
        });
    });
});
```

### Pattern 5: Live Image Preview
Show image preview as user types URL:
```javascript
imageInput.addEventListener('input', (e) => {
    const url = e.target.value.trim();
    if (url) {
        preview.innerHTML = `<img src="${url}" onerror="this.parentElement.innerHTML='Invalid URL'">`;
    } else {
        preview.innerHTML = '<span>No image</span>';
    }
});
```

---

## ✅ Checklist for Implementation

### Phase 1: Analysis
- [ ] Identify all editable content sections on website
- [ ] Map content to JSON structure
- [ ] Define data types for each field
- [ ] Plan admin UI sections

### Phase 2: Backend Setup
- [ ] Create `data/` directory
- [ ] Create `content.json` with initial structure
- [ ] Create `admin.json` placeholder
- [ ] Build `auth.php` with session management
- [ ] Build `api.php` with CRUD endpoints
- [ ] Test API endpoints with Postman/curl

### Phase 3: Admin UI
- [ ] Create `admin/index.php` with Tailwind CDN
- [ ] Build login/setup screens
- [ ] Create sidebar navigation
- [ ] Build form sections for each content type
- [ ] Add save functionality
- [ ] Implement custom modals
- [ ] Add loading states and error handling

### Phase 4: Public Site Integration
- [ ] Convert `index.html` to `index.php`
- [ ] Create `content-loader.js`
- [ ] Implement dynamic content rendering
- [ ] Add cache busting
- [ ] Test all content updates

### Phase 5: Polish
- [ ] Add image preview for media fields
- [ ] Implement smooth scroll navigation
- [ ] Add input labels and placeholders
- [ ] Replace emojis with SVG icons
- [ ] Test on different browsers
- [ ] Add error handling and validation

---

## 🔧 Customization Guide

### Adding a New Section

**1. Update content.json:**
```json
{
  "newSection": {
    "title": "New Section Title",
    "items": []
  }
}
```

**2. Add admin form in index.php:**
```html
<section id="new-section" class="bg-zinc-900 p-6 rounded-xl">
    <h2>New Section</h2>
    <input type="text" id="new-section-title">
    <div id="new-section-items"></div>
</section>
```

**3. Add sidebar link:**
```html
<a href="#new-section" class="sidebar-nav-item">New Section</a>
```

**4. Update admin.js to load/save:**
```javascript
// In loadContent()
document.getElementById('new-section-title').value = contentData.newSection.title;

// In saveAllChanges()
newSection: {
    title: document.getElementById('new-section-title').value,
    items: collectNewSectionItems()
}
```

**5. Update content-loader.js:**
```javascript
// Render new section on public site
const newSectionTitle = content.newSection.title;
document.querySelector('.new-section h2').textContent = newSectionTitle;
```

---

## 📚 Best Practices

### Security
- Always use `password_hash()` and `password_verify()`
- Never store passwords in plain text
- Validate and sanitize all user inputs
- Use sessions for authentication
- Protect sensitive files from direct access
- Add CSRF tokens for forms (optional but recommended)

### Performance
- Use cache busting for JSON files (`?v=timestamp`)
- Minimize JSON file size (remove unnecessary data)
- Use `JSON_PRETTY_PRINT` only in development
- Consider gzip compression for large JSON files

### Maintainability
- Use consistent naming conventions
- Add comments for complex logic
- Keep functions small and focused
- Use data attributes for dynamic elements
- Document JSON structure in comments

### UX
- Show loading states during operations
- Provide clear error messages
- Use custom modals instead of alerts
- Add confirmation for destructive actions
- Implement auto-save (optional)
- Show success feedback after saves

---

## 🐛 Common Issues & Solutions

### Issue: Changes not appearing on public site
**Solution:** Add cache busting to content.json fetch
```javascript
fetch('data/content.json?v=' + Date.now())
```

### Issue: Session not persisting
**Solution:** Ensure `session_start()` is called before any output
```php
<?php
session_start(); // Must be first
require_once 'auth.php';
?>
```

### Issue: JSON file not writable
**Solution:** Set correct file permissions
```bash
chmod 666 data/content.json
chmod 666 data/admin.json
```

### Issue: Inputs not saving correctly
**Solution:** Use data-field attributes and querySelector
```javascript
// Instead of positional selectors
const name = fields[0].value; // ❌

// Use data attributes
const name = element.querySelector('[data-field="name"]').value; // ✅
```

---

## 📖 Summary

This admin CMS architecture provides:

✅ **Lightweight** - No database, minimal dependencies  
✅ **Modern** - Tailwind CSS, clean dark UI  
✅ **Secure** - Password hashing, session auth  
✅ **Flexible** - Easy to adapt to any website  
✅ **User-friendly** - Intuitive interface for non-technical users  
✅ **Maintainable** - Clean code, clear patterns  

Use this document as a blueprint to create similar admin systems for any static or semi-static website. The key is to analyze the content structure, map it to JSON, and build a clean interface for editing.
