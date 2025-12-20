// ===================================
// ADMIN PANEL JAVASCRIPT
// ===================================

let contentData = null;

// Initialize
document.addEventListener('DOMContentLoaded', async () => {
    await checkAuth();
    setupEventListeners();
});

// Check authentication status
async function checkAuth() {
    try {
        const response = await fetch('api.php?action=checkSetup');
        const data = await response.json();

        if (!data.setupComplete) {
            showScreen('setup-screen');
        } else if (!data.loggedIn) {
            showScreen('login-screen');
        } else {
            showScreen('dashboard-screen');
            await loadContent();
        }
    } catch (error) {
        console.error('Auth check failed:', error);
        showError('Failed to check authentication status');
    }
}

// Show specific screen
function showScreen(screenId) {
    document.querySelectorAll('.screen').forEach(screen => {
        screen.classList.add('hidden');
        screen.style.removeProperty('display'); // Clear any inline styles
    });
    const target = document.getElementById(screenId);
    target.classList.remove('hidden');
}

// Current auth mode (for Google callback)
let currentAuthMode = null;

// Google Client ID - Set from PHP config via window global
const GOOGLE_CLIENT_ID = window.GOOGLE_CLIENT_ID || '';

// Setup event listeners
function setupEventListeners() {
    // Logout buttons (use optional chaining since logout-btn doesn't exist in new design)
    document.getElementById('logout-btn')?.addEventListener('click', handleLogout);
    document.getElementById('logout-btn-sidebar')?.addEventListener('click', handleLogout);

    // Save buttons
    document.getElementById('save-all-btn')?.addEventListener('click', saveAllChanges);
    document.getElementById('save-all-btn-bottom')?.addEventListener('click', saveAllChanges);

    // Sidebar navigation
    document.querySelectorAll('.sidebar-nav-item').forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = item.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);

            if (targetSection) {
                // Update active state
                document.querySelectorAll('.sidebar-nav-item').forEach(nav => {
                    nav.classList.remove('active', 'bg-zinc-800', 'text-primary-500');
                    nav.classList.add('text-zinc-400');
                });
                item.classList.remove('text-zinc-400');
                item.classList.add('active', 'bg-zinc-800', 'text-primary-500');

                // Smooth scroll to section
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

                // Close sidebar on mobile
                closeSidebar();
            }
        });
    });

    // Mobile Sidebar Toggles
    document.getElementById('sidebar-toggle')?.addEventListener('click', openSidebar);
    document.getElementById('sidebar-close')?.addEventListener('click', closeSidebar);
    document.getElementById('sidebar-overlay')?.addEventListener('click', closeSidebar);
}

// Open sidebar
function openSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (sidebar && overlay) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        // Small delay to allow display:block to apply before opacity transition
        setTimeout(() => overlay.classList.remove('opacity-0'), 10);
    }
}

// Close sidebar
function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (sidebar && overlay) {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0');
        setTimeout(() => overlay.classList.add('hidden'), 300);
    }
}

// Handle Google Sign-In button click
window.handleGoogleSignIn = function (mode) {
    currentAuthMode = mode;

    // Initialize Google Sign-In
    google.accounts.id.initialize({
        client_id: GOOGLE_CLIENT_ID,
        callback: handleGoogleCallback,
        auto_select: false,
        cancel_on_tap_outside: true
    });

    // Prompt the user
    google.accounts.id.prompt((notification) => {
        if (notification.isNotDisplayed()) {
            // Fallback to OAuth popup if One Tap is not displayed
            showGoogleOAuthPopup();
        }
    });
};

// Fallback OAuth popup
function showGoogleOAuthPopup() {
    const client = google.accounts.oauth2.initTokenClient({
        client_id: GOOGLE_CLIENT_ID,
        scope: 'email profile',
        callback: async (response) => {
            if (response.access_token) {
                // Get user info from access token
                const userInfo = await fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
                    headers: { Authorization: `Bearer ${response.access_token}` }
                }).then(r => r.json());

                // Get ID token via different method
                handleGoogleCallbackWithUserInfo(userInfo);
            }
        }
    });
    client.requestAccessToken();
}

// Handle Google callback with user info (fallback method)
async function handleGoogleCallbackWithUserInfo(userInfo) {
    showLoading(true);
    const errorEl = document.getElementById(currentAuthMode === 'register' ? 'setup-error' : 'login-error');

    try {
        // For fallback, we need to use a different approach
        // This is less secure but works when One Tap fails
        const endpoint = currentAuthMode === 'register' ? 'registerGoogle' : 'loginGoogle';

        // Note: This path requires the backend to accept user info directly
        // For production, always use ID token verification
        errorEl.textContent = 'Please try again. If Google One Tap is blocked, try using a different browser or allow popups.';
        errorEl.classList.remove('hidden');
    } catch (error) {
        errorEl.textContent = 'Authentication failed. Please try again.';
        errorEl.classList.remove('hidden');
    } finally {
        showLoading(false);
    }
}

// Handle Google Sign-In callback
async function handleGoogleCallback(response) {
    if (!response.credential) {
        console.error('No credential received');
        return;
    }

    showLoading(true);
    const errorEl = document.getElementById(currentAuthMode === 'register' ? 'setup-error' : 'login-error');

    try {
        const endpoint = currentAuthMode === 'register' ? 'registerGoogle' : 'loginGoogle';

        const result = await fetch(`api.php?action=${endpoint}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ idToken: response.credential })
        });

        const data = await result.json();

        if (data.success) {
            showToast(currentAuthMode === 'register' ? 'Admin account created!' : 'Login successful!');
            setTimeout(() => window.location.reload(), 500);
        } else {
            errorEl.textContent = data.message || 'Authentication failed';
            errorEl.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Auth error:', error);
        errorEl.textContent = 'Authentication failed. Please try again.';
        errorEl.classList.remove('hidden');
    } finally {
        showLoading(false);
    }
}

// Handle logout
async function handleLogout() {
    if (!await customConfirm('Logout', 'Are you sure you want to logout?')) return;

    showLoading(true);

    try {
        await fetch('api.php?action=logout');
        window.location.reload();
    } catch (error) {
        showError('Logout failed');
    } finally {
        showLoading(false);
    }
}

// Load content
async function loadContent() {
    showLoading(true);

    try {
        const response = await fetch('api.php?action=getContent');
        const result = await response.json();

        if (result.success) {
            contentData = result.data;
            populateForm();
        } else {
            showError('Failed to load content');
        }
    } catch (error) {
        showError('Failed to load content');
    } finally {
        showLoading(false);
    }
}

// Populate form with content
function populateForm() {
    // About section
    document.getElementById('about-title').value = contentData.about.title;
    document.getElementById('about-desc1').value = contentData.about.description;
    document.getElementById('about-desc2').value = contentData.about.description2;

    // Menu sections
    renderMenuItems('specials', contentData.menu.specials);
    renderMenuItems('starters', contentData.menu.starters);
    renderMenuItems('mains-viandes', contentData.menu.mains.viandes);
    renderMenuItems('mains-burgers', contentData.menu.mains.burgers);
    renderMenuItems('mains-vegetarien', contentData.menu.mains.vegetarien);
    renderMenuItems('salads', contentData.menu.salads);
    renderMenuItems('tartares', contentData.menu.tartares);
    renderMenuItems('fish', contentData.menu.fish);
    renderMenuItems('desserts', contentData.menu.desserts);

    // Hours
    renderHours();

    // Contact
    document.getElementById('contact-street').value = contentData.contact.address.street;
    document.getElementById('contact-additional').value = contentData.contact.address.additional;
    document.getElementById('contact-city').value = contentData.contact.address.city;
    document.getElementById('contact-country').value = contentData.contact.address.country;
    document.getElementById('contact-phone-main').value = contentData.contact.phone.main;
    document.getElementById('contact-phone-mobile').value = contentData.contact.phone.mobile;
    document.getElementById('contact-email').value = contentData.contact.email;
    document.getElementById('contact-google-maps').value = contentData.contact.address.googleMapsUrl || '';

    // Update map preview
    updateMapPreview();
}

// Update map preview based on address fields
function updateMapPreview() {
    const street = document.getElementById('contact-street').value;
    const city = document.getElementById('contact-city').value;
    const country = document.getElementById('contact-country').value;
    const googleMapsUrl = document.getElementById('contact-google-maps').value;

    // Build address query for embed
    const address = `${street}, ${city}, ${country}`.trim().replace(/,\s*,/g, ',');
    const encodedAddress = encodeURIComponent(address);

    // Create Google Maps embed URL
    const embedUrl = `https://www.google.com/maps?q=${encodedAddress}&output=embed`;

    // Update iframe
    const iframe = document.getElementById('map-preview-iframe');
    if (iframe) {
        iframe.src = embedUrl;
    }

    // Update link
    const link = document.getElementById('map-preview-link');
    if (link && googleMapsUrl) {
        link.href = googleMapsUrl;
    } else if (link) {
        link.href = `https://www.google.com/maps/search/?api=1&query=${encodedAddress}`;
    }
}

// Render menu items
function renderMenuItems(category, items) {
    const container = document.getElementById(`menu-${category}`);
    container.innerHTML = '';

    items.forEach((item, index) => {
        const itemEl = createMenuItemElement(category, item, index);
        container.appendChild(itemEl);
    });
}

// Create menu item element
function createMenuItemElement(category, item, index) {
    const div = document.createElement('div');
    div.className = 'bg-zinc-800 p-4 rounded-lg border border-zinc-700 hover:border-zinc-600 transition-all menu-item-draggable';
    div.draggable = true;
    div.dataset.category = category;
    div.dataset.index = index;

    const imagePreviewId = `preview-${category}-${index}-${Date.now()}`;
    const imageInputId = `img-input-${category}-${index}-${Date.now()}`;

    div.innerHTML = `
        <div class="flex flex-col sm:flex-row gap-4 mb-3">
            <div class="flex-shrink-0 flex sm:flex-col items-center gap-3 sm:gap-2">
                <div class="drag-handle cursor-grab active:cursor-grabbing p-2 bg-zinc-700 hover:bg-zinc-600 rounded-lg transition-all" title="Drag to reorder">
                    <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                    </svg>
                </div>
                <div class="text-xs font-medium text-zinc-400 sm:hidden">Image</div>
                <div id="${imagePreviewId}" class="w-16 h-16 sm:w-24 sm:h-24 bg-zinc-900 border border-zinc-700 rounded-lg overflow-hidden flex items-center justify-center">
                    ${item.imageUrl ?
            `<img src="${item.imageUrl.startsWith('http') ? item.imageUrl : '../' + item.imageUrl}" alt="Preview" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<span class=\\'text-zinc-600 text-xs\\'>No image</span>'">` :
            '<span class="text-zinc-600 text-xs">No image</span>'
        }
                </div>
                <label class="hidden sm:block text-xs font-medium text-zinc-400 mb-1">Image</label>
            </div>
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1">Name *</label>
                    <input type="text" placeholder="e.g., Steak Frites" value="${item.name}" data-field="name"
                           class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1">Price (€) *</label>
                    <input type="text" placeholder="e.g., 19.50" value="${item.price}" data-field="price"
                           class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1">Image URL</label>
                    <input type="text" id="${imageInputId}" placeholder="https://..." value="${item.imageUrl || ''}" data-field="imageUrl"
                           class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400 mb-1">Or Upload</label>
                    <div class="flex gap-2">
                        <input type="file" id="file-${imageInputId}" accept="image/*" class="hidden">
                        <button type="button" onclick="document.getElementById('file-${imageInputId}').click()" 
                                class="flex-1 px-3 py-2 bg-zinc-700 hover:bg-zinc-600 border border-zinc-600 rounded-lg text-white text-sm transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Upload
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
            <div>
                <label class="block text-xs font-medium text-zinc-400 mb-1">Description</label>
                <input type="text" placeholder="e.g., Served with seasonal vegetables" value="${item.description || ''}" data-field="description"
                       class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-400 mb-1">Note</label>
                <input type="text" placeholder="e.g., Chef's special" value="${item.note || ''}" data-field="note"
                       class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
            </div>
        </div>
        <button onclick="removeMenuItem('${category}', ${index})" 
                class="bg-red-500 hover:bg-red-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm flex items-center gap-2 w-full justify-center sm:w-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Remove
        </button>
    `;

    // Add event listener for image URL input after element is added to DOM
    setTimeout(() => {
        const imageInput = document.getElementById(imageInputId);
        const imagePreview = document.getElementById(imagePreviewId);
        const fileInput = document.getElementById(`file-${imageInputId}`);

        if (imageInput && imagePreview) {
            imageInput.addEventListener('input', (e) => {
                const url = e.target.value.trim();
                if (url) {
                    const displayUrl = url.startsWith('http') ? url : '../' + url;
                    imagePreview.innerHTML = `<img src="${displayUrl}" alt="Preview" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<span class=\\'text-zinc-600 text-xs\\'>Invalid URL</span>'">`;
                } else {
                    imagePreview.innerHTML = '<span class="text-zinc-600 text-xs">No image</span>';
                }
            });
        }

        // File upload handler
        if (fileInput && imageInput && imagePreview) {
            fileInput.addEventListener('change', async (e) => {
                const file = e.target.files[0];
                if (!file) return;

                // Show loading state
                imagePreview.innerHTML = '<span class="text-zinc-400 text-xs">Uploading...</span>';

                try {
                    const formData = new FormData();
                    formData.append('image', file);

                    const response = await fetch('upload.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Update URL input with new image path
                        imageInput.value = result.imageUrl;
                        // Update preview
                        imagePreview.innerHTML = `<img src="../${result.imageUrl}" alt="Preview" class="w-full h-full object-cover">`;
                        showToast('Image uploaded successfully!');
                    } else {
                        imagePreview.innerHTML = '<span class="text-red-400 text-xs">Upload failed</span>';
                        customAlert('Upload failed: ' + result.error);
                    }
                } catch (error) {
                    console.error('Upload error:', error);
                    imagePreview.innerHTML = '<span class="text-red-400 text-xs">Upload error</span>';
                    customAlert('Upload failed: ' + error.message);
                }

                // Reset file input
                fileInput.value = '';
            });
        }
    }, 0);

    return div;
}

// Add menu item
window.addMenuItem = function (category) {
    const newItem = {
        id: 'new-' + Date.now(),
        name: '',
        price: '',
        description: '',
        imageUrl: '',
        note: ''
    };

    const path = getMenuPath(category);
    const items = getNestedValue(contentData.menu, path);
    items.push(newItem);

    renderMenuItems(category, items);
};

// Remove menu item
window.removeMenuItem = async function (category, index) {
    if (!await customConfirm('Remove Item', 'Are you sure you want to remove this item?')) return;

    const path = getMenuPath(category);
    const items = getNestedValue(contentData.menu, path);
    items.splice(index, 1);

    renderMenuItems(category, items);
};

// Get menu path
function getMenuPath(category) {
    const paths = {
        'specials': 'specials',
        'starters': 'starters',
        'mains-viandes': 'mains.viandes',
        'mains-burgers': 'mains.burgers',
        'mains-vegetarien': 'mains.vegetarien',
        'salads': 'salads',
        'tartares': 'tartares',
        'fish': 'fish',
        'desserts': 'desserts'
    };
    return paths[category];
}

// Get nested value
function getNestedValue(obj, path) {
    return path.split('.').reduce((current, prop) => current[prop], obj);
}

// Render hours
function renderHours() {
    const container = document.getElementById('hours-container');
    const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    const dayNames = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

    container.innerHTML = '';

    days.forEach((day, index) => {
        const dayData = contentData.hours[day];
        const div = document.createElement('div');
        div.className = 'grid grid-cols-3 gap-4 items-center p-4 bg-zinc-800 rounded-lg border border-zinc-700';
        div.innerHTML = `
            <strong class="text-sm font-semibold">${dayNames[index]}</strong>
            <input type="text" placeholder="e.g., 09:00 - 23:30" value="${dayData.hours}" data-day="${day}"
                   class="px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            <label class="flex items-center gap-2 text-sm text-zinc-300">
                <input type="checkbox" ${dayData.open ? 'checked' : ''} data-day-open="${day}"
                       class="w-4 h-4 rounded border-zinc-700 bg-zinc-900 text-primary-500 focus:ring-2 focus:ring-primary-500">
                Open
            </label>
        `;
        container.appendChild(div);
    });
}

// Save all changes
async function saveAllChanges() {
    if (!await customConfirm('Save Changes', 'Save all changes to the website content?')) return;

    showLoading(true);

    try {
        // Collect all data
        const updatedData = {
            about: {
                title: document.getElementById('about-title').value,
                description: document.getElementById('about-desc1').value,
                description2: document.getElementById('about-desc2').value
            },
            menu: collectMenuData(),
            hours: collectHoursData(),
            contact: {
                address: {
                    street: document.getElementById('contact-street').value,
                    additional: document.getElementById('contact-additional').value,
                    city: document.getElementById('contact-city').value,
                    country: document.getElementById('contact-country').value,
                    googleMapsUrl: document.getElementById('contact-google-maps').value
                },
                phone: {
                    main: document.getElementById('contact-phone-main').value,
                    mobile: document.getElementById('contact-phone-mobile').value
                },
                email: document.getElementById('contact-email').value
            }
        };

        const response = await fetch('api.php?action=saveContent', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(updatedData)
        });

        const result = await response.json();

        if (result.success) {
            showToast('✅ Changes saved successfully!');
            contentData = updatedData;
        } else {
            console.error('Save failed:', result);
            showError('Failed to save changes: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Save error:', error);
        showError('Failed to save changes. Check console for details.');
    } finally {
        showLoading(false);
    }
}

// Collect menu data
function collectMenuData() {
    const categories = ['specials', 'starters', 'mains-viandes', 'mains-burgers', 'mains-vegetarien', 'salads', 'tartares', 'fish', 'desserts'];
    const menuData = {
        specials: [],
        starters: [],
        mains: { viandes: [], burgers: [], vegetarien: [] },
        salads: [],
        tartares: [],
        fish: [],
        desserts: []
    };

    categories.forEach(category => {
        const container = document.getElementById(`menu-${category}`);
        const items = [];

        container.querySelectorAll('.bg-zinc-800').forEach(itemEl => {
            const item = {
                id: 'item-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9),
                name: itemEl.querySelector('[data-field="name"]')?.value || '',
                price: itemEl.querySelector('[data-field="price"]')?.value || '',
                imageUrl: itemEl.querySelector('[data-field="imageUrl"]')?.value || '',
                description: itemEl.querySelector('[data-field="description"]')?.value || '',
                note: itemEl.querySelector('[data-field="note"]')?.value || ''
            };
            items.push(item);
        });

        // Set to correct path
        if (category === 'mains-viandes') menuData.mains.viandes = items;
        else if (category === 'mains-burgers') menuData.mains.burgers = items;
        else if (category === 'mains-vegetarien') menuData.mains.vegetarien = items;
        else menuData[category] = items;
    });

    return menuData;
}

// Collect hours data
function collectHoursData() {
    const hoursData = {};
    const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    days.forEach(day => {
        const input = document.querySelector(`input[data-day="${day}"]`);
        const checkbox = document.querySelector(`input[data-day-open="${day}"]`);

        hoursData[day] = {
            open: checkbox.checked,
            hours: input.value
        };
    });

    return hoursData;
}

// Show loading overlay
function showLoading(show) {
    const overlay = document.getElementById('loading-overlay');
    if (show) {
        overlay.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
    }
}

// Show toast message
function showToast(message) {
    const toast = document.getElementById('success-message');
    toast.textContent = message;
    toast.classList.remove('hidden');

    setTimeout(() => {
        toast.classList.add('hidden');
    }, 3000);
}

// Show error
function showError(message) {
    customAlert('Error', message, 'error');
}

// Custom modal functions
function showModal(title, message, type = 'info', buttons = []) {
    const modal = document.getElementById('custom-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalMessage = document.getElementById('modal-message');
    const modalIcon = document.getElementById('modal-icon');
    const modalButtons = document.getElementById('modal-buttons');

    // Set title and message
    modalTitle.textContent = title;
    modalMessage.textContent = message;

    // Set icon based on type
    const icons = {
        success: `<svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>`,
        error: `<svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>`,
        warning: `<svg class="w-12 h-12 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>`,
        info: `<svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>`
    };
    modalIcon.innerHTML = icons[type] || icons.info;

    // Set buttons
    modalButtons.innerHTML = '';
    buttons.forEach(btn => {
        const button = document.createElement('button');
        button.textContent = btn.text;
        button.className = btn.className || 'px-4 py-2 rounded-lg font-semibold text-sm transition-all';
        button.onclick = () => {
            hideModal();
            if (btn.onClick) btn.onClick();
        };
        modalButtons.appendChild(button);
    });

    // Show modal
    modal.classList.remove('hidden');
}

function hideModal() {
    document.getElementById('custom-modal').classList.add('hidden');
}

// Custom confirm dialog
async function customConfirm(title, message) {
    return new Promise((resolve) => {
        showModal(title, message, 'warning', [
            {
                text: 'Cancel',
                className: 'px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-white rounded-lg font-semibold text-sm transition-all',
                onClick: () => resolve(false)
            },
            {
                text: 'Confirm',
                className: 'px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg font-semibold text-sm transition-all',
                onClick: () => resolve(true)
            }
        ]);
    });
}

// Custom alert dialog
async function customAlert(title, message, type = 'info') {
    return new Promise((resolve) => {
        showModal(title, message, type, [
            {
                text: 'OK',
                className: 'px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg font-semibold text-sm transition-all',
                onClick: () => resolve(true)
            }
        ]);
    });
}

// =====================
// Drag and Drop Reordering
// =====================

let draggedItem = null;
let draggedCategory = null;

// Initialize drag and drop
function initDragAndDrop() {
    document.addEventListener('dragstart', handleDragStart);
    document.addEventListener('dragend', handleDragEnd);
    document.addEventListener('dragover', handleDragOver);
    document.addEventListener('dragenter', handleDragEnter);
    document.addEventListener('dragleave', handleDragLeave);
    document.addEventListener('drop', handleDrop);
}

function handleDragStart(e) {
    const menuItem = e.target.closest('.menu-item-draggable');
    if (!menuItem) return;

    draggedItem = menuItem;
    draggedCategory = menuItem.dataset.category;

    menuItem.classList.add('opacity-50', 'border-dashed', 'border-accent');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/html', menuItem.innerHTML);
}

function handleDragEnd(e) {
    const menuItem = e.target.closest('.menu-item-draggable');
    if (menuItem) {
        menuItem.classList.remove('opacity-50', 'border-dashed', 'border-accent');
    }

    // Remove all drag-over styles and reset transforms
    document.querySelectorAll('.menu-item-draggable').forEach(el => {
        el.classList.remove('drag-over');
        el.style.borderTop = '';
        el.style.borderBottom = '';
        el.style.transform = '';
        el.style.transition = '';
    });

    draggedItem = null;
    draggedCategory = null;
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';

    const menuItem = e.target.closest('.menu-item-draggable');
    if (!menuItem || !draggedItem || menuItem === draggedItem) return;
    if (menuItem.dataset.category !== draggedCategory) return;

    const container = menuItem.parentNode;
    const rect = menuItem.getBoundingClientRect();
    const midY = rect.top + rect.height / 2;

    // Remove existing placeholder styles from all items in this container
    container.querySelectorAll('.menu-item-draggable').forEach(el => {
        el.style.transform = '';
        el.style.transition = 'transform 0.2s ease';
    });

    // Determine if dropping above or below based on mouse position
    const allItems = [...container.querySelectorAll('.menu-item-draggable')];
    const draggedIndex = allItems.indexOf(draggedItem);
    const hoverIndex = allItems.indexOf(menuItem);

    if (draggedIndex < hoverIndex) {
        // Dragging down - items above should shift up
        for (let i = draggedIndex + 1; i <= hoverIndex; i++) {
            if (allItems[i] !== draggedItem) {
                allItems[i].style.transform = e.clientY > midY ? '' : 'translateY(10px)';
            }
        }
    } else {
        // Dragging up - items below should shift down
        for (let i = hoverIndex; i < draggedIndex; i++) {
            if (allItems[i] !== draggedItem) {
                allItems[i].style.transform = e.clientY < midY ? 'translateY(10px)' : '';
            }
        }
    }

    // Show drop indicator
    menuItem.classList.add('drag-over');
    if (e.clientY < midY) {
        menuItem.style.borderTop = '3px solid #d4af37';
        menuItem.style.borderBottom = '';
    } else {
        menuItem.style.borderBottom = '3px solid #d4af37';
        menuItem.style.borderTop = '';
    }
}

function handleDragEnter(e) {
    // Handled in dragOver for smoother behavior
}

function handleDragLeave(e) {
    const menuItem = e.target.closest('.menu-item-draggable');
    if (menuItem && !menuItem.contains(e.relatedTarget)) {
        menuItem.classList.remove('drag-over');
        menuItem.style.borderTop = '';
        menuItem.style.borderBottom = '';
        menuItem.style.transform = '';
    }
}

function handleDrop(e) {
    e.preventDefault();

    const dropTarget = e.target.closest('.menu-item-draggable');
    if (!dropTarget || !draggedItem || dropTarget === draggedItem) return;

    // Only allow dropping within same category
    if (dropTarget.dataset.category !== draggedCategory) return;

    const container = dropTarget.parentNode;
    const allItems = [...container.querySelectorAll('.menu-item-draggable')];

    const draggedIndex = allItems.indexOf(draggedItem);
    const dropIndex = allItems.indexOf(dropTarget);

    // Reorder in DOM
    if (draggedIndex < dropIndex) {
        container.insertBefore(draggedItem, dropTarget.nextSibling);
    } else {
        container.insertBefore(draggedItem, dropTarget);
    }

    // Update data indices and reorder in contentData
    reorderMenuItems(draggedCategory, draggedIndex, dropIndex);

    dropTarget.classList.remove('drag-over', 'border-t-2', 'border-accent');
    showToast('Item reordered! Remember to save changes.');
}

function reorderMenuItems(category, fromIndex, toIndex) {
    let items;

    // Get the right array based on category
    if (category === 'specials') {
        items = contentData.menu.specials;
    } else if (category === 'starters') {
        items = contentData.menu.starters;
    } else if (category === 'viandes') {
        items = contentData.menu.mains.viandes;
    } else if (category === 'burgers') {
        items = contentData.menu.mains.burgers;
    } else if (category === 'vegetarien') {
        items = contentData.menu.mains.vegetarien;
    } else if (category === 'salads') {
        items = contentData.menu.salads;
    } else if (category === 'tartares') {
        items = contentData.menu.tartares;
    } else if (category === 'fish') {
        items = contentData.menu.fish;
    } else if (category === 'desserts') {
        items = contentData.menu.desserts;
    }

    if (!items) return;

    // Reorder the array
    const [movedItem] = items.splice(fromIndex, 1);
    items.splice(toIndex, 0, movedItem);

    // Update data-index attributes
    const container = document.getElementById(`menu-${category}`);
    if (container) {
        container.querySelectorAll('.menu-item-draggable').forEach((el, idx) => {
            el.dataset.index = idx;
        });
    }
}

// Initialize drag and drop when DOM is ready
document.addEventListener('DOMContentLoaded', initDragAndDrop);
