# Administration Panel Documentation

A comprehensive content management system for managing website content, including multi-language support, menu items, contact information, email templates, and legal pages.

---

## 🔐 Authentication

The admin panel uses **Google OAuth 2.0** for secure authentication.

### First-Time Setup
- The first Google account to sign in becomes the administrator
- Requires Google OAuth configuration (Client ID in `oauth-config.php`)
- A setup guide is available at `guide-oauth.html`

### Returning Users
- Administrators sign in with their linked Google account
- Session-based authentication for persistent login

---

## 📋 Sections Overview

### 1. 🌍 Languages
**Purpose:** Configure which languages are available on the website.

**Features:**
- Select supported languages from: French (fr), English (en), Spanish (es), German (de), Italian (it), Portuguese (pt)
- Toggle languages on/off
- Automatic translation generation for all content when languages are enabled

---

### 2. 📝 About / À propos
**Purpose:** Manage the "About Us" section of the website.

**Features:**
- Edit the section title
- Two description paragraphs for detailed business information
- All text fields support multi-language translations
- Content automatically translates to enabled languages

**Fields:**
| Field | Description |
|-------|-------------|
| Title | Section heading |
| Description 1 | First paragraph of about text |
| Description 2 | Second paragraph of about text |

---

### 3. ⚙️ Services & Equipment
**Purpose:** Display available services and amenities.

**Features:**
- Pre-defined service list with icons (FontAwesome)
- Toggle services on/off (active/inactive)
- Each service has a name and icon

**Available Services:**
- 🏖️ Terrace
- ❄️ Air Conditioning
- 🛍️ Takeaway
- 📶 Wi-Fi
- 🐾 Pets Allowed
- ♿ Wheelchair Accessible
- 🅿️ Parking
- 🥕 Vegetarian Options

---

### 4. 🛍️ Products / Catalog (Carte)
**Purpose:** Manage products, services, or items with categories, pricing, and images.

**Features:**
- **Categories/Sections:**
  - Create, edit, delete product categories
  - Drag & drop to reorder categories
  - Each category has a title (multi-language)

- **Products/Items:**
  - Add/edit/delete items within categories
  - Drag & drop to reorder items
  - Image upload for each product
  - Support for external image URLs

**Item Fields:**
| Field | Description |
|-------|-------------|
| Name | Product/item name (multi-language) |
| Price | Price in your currency |
| Description | Product description (multi-language) |
| Note | Special notes, availability, tags (multi-language) |
| Image | Product image (upload or URL) |

**Use Cases:**
- Restaurant menus
- E-commerce product catalogs
- Service listings with pricing
- Portfolio items
- Any priced offering

---

### 5. 🕐 Opening Hours
**Purpose:** Configure business operating hours.

**Features:**
- Day-by-day schedule (Monday - Sunday)
- Toggle each day as open/closed
- Set specific hours for each day
- Closed days display "Fermé"

**Format:** `HH:MM - HH:MM` (e.g., `09:00 - 23:30`)

---

### 6. 📞 Contact Information
**Purpose:** Manage all contact details and SMTP email settings.

**Address Fields:**
| Field | Description |
|-------|-------------|
| Street | Street address |
| Additional | Building, floor, etc. |
| City | City name |
| Country | Country name |
| Google Maps URL | Link for map embed |

**Phone Numbers:**
| Field | Description |
|-------|-------------|
| Main | Primary phone number |
| Mobile | Secondary/mobile number |

**Email:**
- Contact email address (receives form submissions)
- Displayed on website

**SMTP Configuration:**
| Field | Description |
|-------|-------------|
| Enabled | Toggle SMTP on/off |
| Host | SMTP server (e.g., smtp.gmail.com) |
| Port | Server port (587 for TLS) |
| Security | TLS or SSL |
| Username | SMTP login email |
| Password | SMTP password or app password |
| From Name | Sender display name |

---

### 7. ✉️ Email Templates
**Purpose:** Design HTML email templates for the contact form.

**Two Templates:**

#### Confirmation Email
- Sent TO the person who submitted the form
- Thanks them for their message
- Shows summary of their submission

#### Notification Email
- Sent TO the admin (you)
- Alerts you about new contact submissions
- Contains all sender details

**Editor Features:**
- **Code HTML:** Direct HTML editing
- **Éditeur visuel:** WYSIWYG visual editor
- **Aperçu:** Live preview with sample data

**Available Variables:**
| Variable | Replaced With |
|----------|---------------|
| `{{sendername}}` | Sender's name |
| `{{senderemail}}` | Sender's email |
| `{{senderphone}}` | Sender's phone |
| `{{sendertopic}}` | Message subject |
| `{{sendermessage}}` | Message content |

---

### 8. 📜 Legal Pages
**Purpose:** Manage legal content required by law.

**Three Legal Pages:**

#### Privacy Policy (Protection des données)
- GDPR compliance information
- Data collection practices
- User rights

#### Terms & Conditions (Mentions légales)
- Business identity
- Legal notices
- Contact information

#### Cookie Policy (Options de confidentialité)
- Cookie usage explanation
- Types of cookies used
- User consent options

**Features:**
- Rich text WYSIWYG editor (Quill)
- Full HTML formatting support
- Multi-language support

---

## 💾 Data Storage

All content is stored in JSON format:
- **Location:** `admin/data/content.json`
- **Format:** UTF-8 encoded JSON with pretty printing
- **Backup:** Recommended to backup before major changes

---

## 🌐 Multi-Language System

**How it works:**
1. Enable desired languages in the Languages section
2. Content is automatically translated via AI/API
3. Translations stored with suffix: `_en`, `_es`, `_de`, etc.

**Example:**
```json
{
  "title": "À propos de nous",
  "title_en": "About Us",
  "title_es": "Sobre nosotros"
}
```

---

## 🔄 Auto-Sync with Website

Changes made in the admin panel are:
- Saved to `content.json` immediately
- Reflected on the website on next page load
- No deployment or restart required

---

## 📱 Responsive Design

The admin panel is fully responsive:
- Works on desktop, tablet, and mobile
- Sidebar navigation collapses on mobile
- Touch-friendly interface

---

## 🛡️ Security Features

- Google OAuth 2.0 authentication
- Session-based access control
- HTML sanitization (XSS prevention)
- Script tag removal in user content
- CSRF protection on forms

---

## 📁 File Structure

```
admin/
├── index.php          # Main admin panel
├── api.php            # Backend API endpoints
├── auth.php           # Authentication logic
├── oauth-config.php   # Google OAuth settings
├── config.php         # Core configuration
├── data/
│   ├── content.json   # All website content
│   └── admin.json     # Admin user data
├── images/
│   └── productimages/ # Uploaded menu images
└── js/
    ├── admin.js       # Main admin JavaScript
    └── email-templates.js # Email editor logic
```

---

## ⚡ Quick Actions

| Action | How To |
|--------|--------|
| Save Changes | Click "Enregistrer" button |
| Switch Section | Click sidebar navigation |
| Add Menu Item | Click "+" in menu section |
| Upload Image | Click image placeholder or upload button |
| Preview Email | Click "Aperçu" tab in email editor |
| Logout | Click profile menu → "Déconnexion" |
