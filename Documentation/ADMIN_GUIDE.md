# Admin CMS - User Guide

> Simple guide for managing your restaurant website content

---

## 🔐 Accessing the Admin Panel

You have **three discreet ways** to access the admin panel:

### Method 1: URL Parameter (Easiest)
Add `?admin` to your website URL:
```
http://localhost/GaminDePoissy/?admin
```

### Method 2: Keyboard Shortcut
Press `Ctrl + Shift + A` anywhere on the website

### Method 3: Hidden Footer Icon
Hover over the bottom of the footer to reveal a small lock icon 🔒 and click it

---

## 🚀 First-Time Setup

### Step 1: Access Admin Panel
Use one of the three methods above to access the admin panel

### Step 2: Create Admin Password
- You'll see a setup screen
- Enter a password (minimum 8 characters)
- Confirm your password
- Click "Create Admin Account"

**Important:** Remember this password! You'll need it to login later.

---

## 🔑 Logging In

1. Access the admin panel
2. Enter your password
3. Click "Login"

You'll stay logged in until you logout or close your browser.

---

## ✏️ Editing Content

### About Section
1. Scroll to "📝 About Section"
2. Edit the title and descriptions
3. Click "💾 Save All Changes" when done

### Menu Items

#### Adding a New Item
1. Find the category (e.g., "Entrées", "Plats", "Desserts")
2. Click "+ Add Item"
3. Fill in:
   - **Name**: Dish name
   - **Price**: Price in euros (e.g., "12.50")
   - **Description**: Optional description
   - **Note**: Optional note (e.g., "Mar-Ven, 12h-14h")
4. Click "💾 Save All Changes"

#### Editing an Item
1. Find the item in its category
2. Change the name, price, description, or note
3. Click "💾 Save All Changes"

#### Removing an Item
1. Find the item you want to remove
2. Click "🗑️ Remove"
3. Confirm the deletion
4. Click "💾 Save All Changes"

### Opening Hours
1. Scroll to "⏰ Opening Hours"
2. For each day:
   - Enter hours (e.g., "09:00 - 23:30")
   - Check/uncheck "Open" box
   - Use "Fermé" for closed days
3. Click "💾 Save All Changes"

### Contact Information
1. Scroll to "📞 Contact Information"
2. Update:
   - Street address
   - Additional info
   - City and country
   - Phone numbers
   - Email
3. Click "💾 Save All Changes"

---

## 💾 Saving Changes

**Important:** Always click "💾 Save All Changes" after making edits!

- There are two save buttons: one at the top and one at the bottom
- Both do the same thing
- You'll see a green success message when saved
- Changes appear on the public website immediately

---

## 🚪 Logging Out

Click the "🚪 Logout" button in the top right corner

---

## 📁 Menu Categories

Your menu is organized into these categories:

- **Formules & Menus** - Special offers and set menus
- **Entrées** - Starters
- **Plats - Viandes** - Meat main courses
- **Plats - Burgers** - Burgers
- **Plats - Végétarien** - Vegetarian mains
- **Salades** - Salads
- **Tartares** - Tartares
- **Poissons** - Fish dishes
- **Desserts** - Desserts

---

## 🔒 Security Tips

1. **Use a strong password** (at least 8 characters, mix of letters and numbers)
2. **Don't share your password** with anyone
3. **Always logout** when finished
4. **Don't access admin on public computers**

---

## ❓ Troubleshooting

### I forgot my password
Contact your web developer to reset it. They'll need to delete the `data/admin.json` file and you can set up a new password.

### Changes aren't saving
1. Make sure you clicked "💾 Save All Changes"
2. Check that you're still logged in
3. Try refreshing the page and logging in again

### Can't access admin panel
1. Make sure your WAMP server is running
2. Try all three access methods
3. Check that you're using the correct URL

### Menu items disappeared
Check if you accidentally deleted them. If so, you'll need to add them back manually.

---

## 📞 Support

For technical support, contact your web developer:
- Email: bastien.berardi@gmail.com

---

## 🎯 Quick Tips

- **Save often** - Click save after each major change
- **Test changes** - View the public site to see your updates
- **Keep it simple** - Don't overcomplicate menu descriptions
- **Be consistent** - Use the same format for all prices (e.g., "12.50€")
- **Backup** - Your developer can backup the `data/content.json` file

---

## 📊 File Locations (For Developers)

- **Content Data**: `data/content.json`
- **Admin Credentials**: `data/admin.json`
- **Admin Panel**: `admin/index.php`
- **Public Site**: `index.php`

---

**Last Updated:** December 2024
