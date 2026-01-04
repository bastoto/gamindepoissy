# AI Guide: Migrating a Static Website to the CMS System

**Target Audience:** AI Assistants with zero prior knowledge of this specific stack.
**Goal:** Convert a static one-page HTML website into a dynamic, translatable system managed by the provided Admin Panel.
**Core Stack:** `admin/data/content.json` (Database) + `js/content-loader.js` (Engine). **NO `i18n.js` is used.**

---

## 🔍 Phase 1: content.json Creation (The "Brain")

Your first task is to read the raw HTML and extract content into a structured `admin/data/content.json` file. This file is the **Single Source of Truth**.

### 1.1 Analyze the Page Structure
Look for these common patterns in the HTML:
*   **"Sections"**: Distinct blocks like "Starters", "Products", "Main Courses", "Services", "About Us".
*   **"Products"**: Repeating, card-like elements within a section (e.g., a specific meal, a service).
*   **"Static UI"**: Navigation links, buttons like "Book text", "Contact us" headers, Footer links.

### 1.2 The JSON Schema
You must construct the JSON following this exact structure. Detect the language of the source HTML (usually French or English) and use it as the default.

```json
{
    "settings": {
        "languages": ["fr", "en", "es", "de", "it", "pt"] // Standard supported languages
    },
    
    // DYNAMIC CONTENT (Editable in Admin -> "Menu Management")
    // Identify repeating "cards" in the HTML.
    "menu": [
        {
            "id": "section-uniqueid", // Generate a unique ID
            "title": "Entrées",       // Section Title found in HTML
            "items": [
                {
                    "id": "item-uniqueid", 
                    "name": "Foie Gras",           // Product Name
                    "price": "18.00",              // Extract price number (string)
                    "description": "Maison...",    // Description text
                    "imageUrl": "admin/images/productimages/foie.jpg", // Image path (stored in admin/images/productimages/)
                    "highlight": false             // true if it has special CSS class
                }
            ]
        }
        // ... repeat for all sections
    ],

    // SERVICES (Editable in Admin -> "Services")
    "services": {
        "items": [
            {
                "id": "service-1",
                "icon": "fa-solid fa-wifi", // FontAwesome class
                "name": "Wifi Gratuit",     // Title
                "active": true
            }
        ]
    },

    // ABOUT SECTION (Editable in Admin -> "About")
    "about": {
        "title": "Notre Histoire",
        "description": "Paragraph 1 content...",
        "description2": "Paragraph 2 content (optional)..."
    },

    // STATIC UI TRANSLATIONS (Everything else)
    // Identify independent text nodes (nav links, button labels, titles).
    "translations": {
        "fr": {
            "nav.home": "Accueil",
            "hero.title": "Le Restaurant",
            "contact.address": "Adresse",
            "footer.rights": "Tous droits réservés"
        },
        "en": {
            "nav.home": "Home",
            "hero.title": "The Restaurant"
            // ... translate other keys
        }
    }
}
```

> **Important Terminology:** In the JSON and Admin, we use the term **"Products"** (items) inside sections. A "Product" can be a Meal, a Room, a Service, or a Book depending on the business functionality.

---

## 🛠️ Phase 2: HTML Rewrite (The "Hand")

Now you must modify the `index.php` (or `.html`) to stop displaying static text and start listening to `content-loader.js`.

### 2.1 Dynamic Sections (The "Menu" & "Services")
**ACTION:** **Delete** the hardcoded HTML list items/cards and replace them with a single **Empty Container**.

**Example (Menu):**
*Before:*
```html
<div id="starters">
  <h2>Starters</h2>
  <div class="card">Onion Soup...</div>
  <div class="card">Salad...</div>
</div>
```

*After:* (The generic container used by `content-loader.js`)
```html
<!-- The ID ensures content-loader puts the correct section here -->
<!-- Note: The loader targets specific container structures usually defined in main.js/content-loader.js logic. -->
<!-- For this specific stack, usually we target a main wrapper or distinct IDs per section type. -->
<section id="menu">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Loader will inject Sections & Products here -->
    </div>
</section>
```

### 2.2 About Section
**ACTION:** Add identifiers so the loader can inject text. Use generic selectors or specific IDs if configured. The current system prefers `data-i18n` for specific "About" text blocks.

*Code:*
```html
<h2 data-i18n="about.title">...</h2>
<p data-i18n="about.description">...</p>
<p data-i18n="about.description2">...</p>
```

### 2.3 Static UI Elements (Translation)
**ACTION:** For every other piece of text (Nav, Headers, Buttons), replace the text with a `data-i18n` attribute matching the key you created in `content.json`.

*Before:*
```html
<a href="#contact">Contact Us</a>
```

*After:*
```html
<a href="#contact" data-i18n="nav.contact">Contact Us</a> 
<!-- The inner text "Contact Us" serves as a fallback until JS loads -->
```

**Rule:** ensure the key (e.g., `nav.contact`) exists in `content.json` -> `translations` -> `fr` (and other langs).

### 2.4 Scripts
**ACTION:** Ensure only these scripts are present at the bottom of the body. **Delete `i18n.js`**.

```html
<script src="js/content-loader.js?v=<?php echo time(); ?>"></script>
<script src="js/main.js?v=<?php echo time(); ?>"></script>
```

---

## 🧠 Logic Check: Static vs Dynamic?

How to decide if text goes into `menu/services` array or `translations` object?

**Question**: *Is this an item in a list that might grow/shrink?* (e.g., a new dish, a new team member).
*   **YES** -> It is a **Product**. Put it in the `menu` array. (Dynamic)
*   **NO** -> It is a UI label (e.g., "Our Menu", "Read More", "Monday"). Put it in `translations`. (Static)

**Exception**: The "About Us" main text is often dynamic (editable) but structurally unique, so it gets its own object in `content.json` (`about`).

---

## 🚀 Summary Checklist for the AI

1.  [ ] **Read** the HTML.
2.  [ ] **Extract** Menu/Products -> `admin/data/content.json` (`menu` array).
3.  [ ] **Extract** About Text -> `admin/data/content.json` (`about` object).
4.  [ ] **Extract** UI Labels -> `admin/data/content.json` (`translations` object).
5.  [ ] **Clean** HTML: Remove hardcoded lists, leave containers.
6.  [ ] **Tag** HTML: Add `data-i18n="key"` to all remaining text.
7.  [ ] **Verify**: Ensure `content-loader.js` is the ONLY translation script.
