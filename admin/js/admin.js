// ===================================
// ADMIN PANEL JAVASCRIPT
// ===================================

let contentData = null;
let privacyEditor = null;
let termsEditor = null;
let cookiesEditor = null;

// Initialize
document.addEventListener('DOMContentLoaded', async () => {
    setupLegalEditors();
    await checkAuth();
    setupEventListeners();
});

function setupLegalEditors() {
    const toolbarOptions = [
        [{ 'header': [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        [{ 'color': [] }, { 'background': [] }],
        ['link'],
        ['clean']
    ];

    const options = {
        theme: 'snow',
        modules: {
            toolbar: toolbarOptions
        }
    };

    if (document.getElementById('legal-privacy-editor')) {
        privacyEditor = new Quill('#legal-privacy-editor', options);
    }
    if (document.getElementById('legal-terms-editor')) {
        termsEditor = new Quill('#legal-terms-editor', options);
    }
    if (document.getElementById('legal-cookies-editor')) {
        cookiesEditor = new Quill('#legal-cookies-editor', options);
    }
}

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
            showError('API Error: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Load content error:', error);
        showError('Failed to load content: ' + error.message);
    } finally {
        showLoading(false);
    }
}

// Helper to decode HTML entities
function decodeHtml(html) {
    if (!html) return '';
    const txt = document.createElement("textarea");
    txt.innerHTML = html;
    return txt.value;
}

// Populate form with content
function populateForm() {
    // Languages
    if (contentData.settings && contentData.settings.languages) {
        // Reset first
        document.querySelectorAll('input[id^="lang-"]').forEach(cb => {
            if (cb.value !== 'fr') cb.checked = false; // Keep FR checked
        });

        contentData.settings.languages.forEach(lang => {
            const cb = document.getElementById('lang-' + lang);
            if (cb) cb.checked = true;
        });
    }

    // About section
    document.getElementById('about-title').value = decodeHtml(contentData.about.title);
    document.getElementById('about-desc1').value = decodeHtml(contentData.about.description);
    document.getElementById('about-desc2').value = decodeHtml(contentData.about.description2);

    // Menu sections - Dynamic
    renderMenuSections();

    // Hours
    renderHours();

    // Contact
    document.getElementById('contact-street').value = decodeHtml(contentData.contact.address.street);
    document.getElementById('contact-additional').value = decodeHtml(contentData.contact.address.additional);
    document.getElementById('contact-city').value = decodeHtml(contentData.contact.address.city);
    document.getElementById('contact-country').value = decodeHtml(contentData.contact.address.country);
    document.getElementById('contact-phone-main').value = decodeHtml(contentData.contact.phone.main);
    document.getElementById('contact-phone-mobile').value = decodeHtml(contentData.contact.phone.mobile);
    document.getElementById('contact-email').value = decodeHtml(contentData.contact.email);
    document.getElementById('contact-google-maps').value = decodeHtml(contentData.contact.address.googleMapsUrl || '');

    // Services
    // Support both array (legacy/fallback) and object (new)
    if (Array.isArray(contentData.services)) {
        // Migration on the fly if needed, or just guard
        renderServices(contentData.services);
    } else if (contentData.services && contentData.services.items) {
        renderServices(contentData.services.items);
    }

    // Legal Documents
    if (contentData.legal) {
        if (contentData.legal.privacy && privacyEditor) {
            privacyEditor.root.innerHTML = decodeHtml(contentData.legal.privacy.content || '');
        }
        if (contentData.legal.terms && termsEditor) {
            termsEditor.root.innerHTML = decodeHtml(contentData.legal.terms.content || '');
        }
        if (contentData.legal.cookies && cookiesEditor) {
            cookiesEditor.root.innerHTML = decodeHtml(contentData.legal.cookies.content || '');
        }
    }

    // Update map preview
    updateMapPreview();
}

// ===================================
// DYNAMIC MENU MANAGEMENT
// ===================================

function renderMenuSections() {
    const container = document.getElementById('menu-editor-container');
    if (!container) {
        console.warn('menu-editor-container not found');
        return;
    }

    container.innerHTML = '';

    // Add "Add Section" button at the top
    const addBtn = document.createElement('button');
    addBtn.type = 'button';
    addBtn.className = 'w-full py-4 mb-8 bg-zinc-900 border-2 border-dashed border-zinc-800 rounded-xl text-zinc-400 hover:text-emerald-400 hover:border-emerald-500/50 hover:bg-emerald-500/5 transition-all flex items-center justify-center gap-2 group';
    addBtn.onclick = addMenuSection;
    addBtn.innerHTML = `
        <div class="w-8 h-8 rounded-full bg-zinc-800 group-hover:bg-emerald-500/20 flex items-center justify-center transition-colors">
            <i class="fa-solid fa-plus text-sm"></i>
        </div>
        <span class="font-medium">Ajouter une nouvelle section</span>
    `;
    container.appendChild(addBtn);

    if (Array.isArray(contentData.menu)) {
        contentData.menu.forEach((section, index) => {
            renderMenuSection(container, section, index);
        });
    }
}

function renderMenuSection(container, section, sectionIndex) {
    const sectionEl = document.createElement('div');
    sectionEl.className = 'bg-zinc-900 rounded-xl p-6 border border-zinc-800 mb-8 relative group';
    sectionEl.dataset.sectionIndex = sectionIndex;

    // Header with Title Input and Remove Button
    const header = document.createElement('div');
    header.className = 'flex items-center justify-between gap-4 mb-6 border-b border-zinc-800 pb-4';

    header.innerHTML = `
        <div class="flex-1 flex gap-4 items-center">
            <div class="w-10 h-10 rounded-lg bg-zinc-800 flex items-center justify-center text-zinc-500 font-bold border border-zinc-700">
                ${sectionIndex + 1}
            </div>
            <div class="flex-1">
                <label class="block text-xs text-zinc-500 mb-1 uppercase tracking-wider">Titre de la section</label>
                <input type="text" 
                    value="${decodeHtml(section.title || '')}" 
                    onchange="updateSectionTitle(${sectionIndex}, this.value)"
                    class="w-full bg-transparent border-0 text-xl font-heading text-accent p-0 focus:ring-0 placeholder-zinc-700" 
                    placeholder="Nom de la section (ex: Entrées)">
            </div>
        </div>
        <button type="button" onclick="removeMenuSection(${sectionIndex})" 
            class="w-8 h-8 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all opacity-0 group-hover:opacity-100" 
            title="Supprimer la section">
            <i class="fa-solid fa-trash-can text-sm"></i>
        </button>
    `;

    // Items Container
    const itemsContainer = document.createElement('div');
    itemsContainer.className = 'space-y-4';
    itemsContainer.id = `menu-section-${sectionIndex}-items`;

    // Render items within this section
    renderItemsForSection(itemsContainer, section.items, sectionIndex);

    // Add Item Button
    const addItemBtn = document.createElement('button');
    addItemBtn.type = 'button';
    addItemBtn.className = 'w-full py-3 mt-4 bg-zinc-950 border border-zinc-800 rounded-lg text-zinc-400 text-sm hover:text-emerald-400 hover:border-emerald-500/30 transition-all flex items-center justify-center gap-2';
    addItemBtn.onclick = () => addMenuItemToSection(sectionIndex);
    addItemBtn.innerHTML = `
        <i class="fa-solid fa-plus text-xs"></i>
        <span>Ajouter un plat</span>
    `;

    sectionEl.appendChild(header);
    sectionEl.appendChild(itemsContainer);
    sectionEl.appendChild(addItemBtn);
    container.appendChild(sectionEl);
}

function updateSectionTitle(index, newTitle) {
    if (contentData.menu && contentData.menu[index]) {
        contentData.menu[index].title = newTitle;
    }
}

function addMenuSection() {
    if (!contentData.menu) contentData.menu = [];
    contentData.menu.push({
        id: `section-${Date.now()}`,
        title: "Nouvelle Section",
        items: []
    });
    renderMenuSections();
}

function removeMenuSection(index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette section et tous ses plats ?')) {
        contentData.menu.splice(index, 1);
        renderMenuSections();
    }
}

function renderItemsForSection(container, items, sectionIndex) {
    container.innerHTML = '';
    if (!items || items.length === 0) return;

    items.forEach((item, itemIndex) => {
        const itemEl = createMenuItemElement(item, sectionIndex, itemIndex);
        container.appendChild(itemEl);
    });
}

function addMenuItemToSection(sectionIndex) {
    if (!contentData.menu[sectionIndex].items) contentData.menu[sectionIndex].items = [];

    contentData.menu[sectionIndex].items.push({
        id: `item-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`,
        name: "",
        price: "",
        description: "",
        imageUrl: "",
        note: ""
    });

    const container = document.getElementById(`menu-section-${sectionIndex}-items`);
    if (container) {
        renderItemsForSection(container, contentData.menu[sectionIndex].items, sectionIndex);
    } else {
        renderMenuSections();
    }
}

function removeMenuItemFromSection(sectionIndex, itemIndex) {
    if (confirm('Supprimer ce plat ?')) {
        contentData.menu[sectionIndex].items.splice(itemIndex, 1);
        const container = document.getElementById(`menu-section-${sectionIndex}-items`);
        if (container) {
            renderItemsForSection(container, contentData.menu[sectionIndex].items, sectionIndex);
        } else {
            renderMenuSections();
        }
    }
}

// Drag and Drop State
// (Variables are defined at the top of the scope or check for existence)
if (typeof draggedItem === 'undefined') {
    var draggedItem = null;
    var draggedSectionIndex = null;
    var draggedItemIndex = null;
}

function createMenuItemElement(item, sectionIndex, itemIndex) {
    const div = document.createElement('div');
    div.className = 'bg-zinc-950 p-4 rounded-lg border border-zinc-800 hover:border-zinc-700 transition-colors draggable-item relative';
    // Start with draggable FALSE (enabled only via handle)
    div.draggable = false;
    div.dataset.sectionIndex = sectionIndex;
    div.dataset.itemIndex = itemIndex;

    div.addEventListener('dragstart', (e) => {
        // Ensure we are allowed to drag (property set by handle mousedown)
        if (div.draggable !== true) {
            e.preventDefault();
            return;
        }
        draggedItem = item;
        draggedSectionIndex = sectionIndex;
        draggedItemIndex = itemIndex;
        e.dataTransfer.effectAllowed = 'move';
        setTimeout(() => div.classList.add('dragging'), 0);
    });

    div.addEventListener('dragend', () => {
        div.classList.remove('dragging', 'border-t-2', 'border-b-2', 'border-emerald-500');

        // Reset transforms
        const container = document.getElementById(`menu-section-${sectionIndex}-items`);
        if (container) {
            container.querySelectorAll('.draggable-item').forEach(el => {
                el.style.transform = '';
            });
        }
        draggedItem = null;
        draggedSectionIndex = null;
        draggedItemIndex = null;
    });

    div.addEventListener('dragover', (e) => {
        e.preventDefault(); // Necessary to allow dropping
        e.dataTransfer.dropEffect = 'move';

        if (draggedSectionIndex !== sectionIndex) return;

        // Visual Feedback: Shift items to create a gap
        const container = document.getElementById(`menu-section-${sectionIndex}-items`);
        // Select direct children that are draggable items (in case of nested weirdness, but here structure is flat)
        const siblings = [...container.querySelectorAll('.draggable-item:not(.dragging)')];

        // Find closest sibling based on mouse position
        const nextSibling = siblings.find(sibling => {
            const rect = sibling.getBoundingClientRect();
            const midpoint = rect.top + rect.height / 2;
            return e.clientY <= midpoint;
        });

        siblings.forEach(sib => {
            if (sib === nextSibling) {
                // Mouse is above this element's midpoint -> Drop before
                sib.style.transform = 'translateY(20px)'; // Move it down to make space above
                sib.style.transition = 'transform 0.2s cubic-bezier(0.2, 0, 0, 1)';
            } else {
                sib.style.transform = '';
                sib.style.transition = 'transform 0.2s cubic-bezier(0.2, 0, 0, 1)';
            }
        });
    });

    div.addEventListener('dragleave', () => {
        // Optional cleanup if needed
    });

    div.addEventListener('drop', (e) => {
        e.preventDefault();
        if (draggedSectionIndex === null || draggedSectionIndex !== sectionIndex) return;
        if (draggedItemIndex === itemIndex) return;

        // Determine drop position
        const rect = div.getBoundingClientRect();
        const midpoint = rect.top + rect.height / 2;
        const dropPosition = e.clientY < midpoint ? 'before' : 'after';

        // Calculate target index
        let targetIndex = itemIndex;

        const items = contentData.menu[sectionIndex].items;
        const [removedItem] = items.splice(draggedItemIndex, 1);

        // If we removed an item from before the drop target, indices shifted
        if (draggedItemIndex < targetIndex) {
            if (dropPosition === 'before') targetIndex -= 1;
        } else {
            if (dropPosition === 'after') targetIndex += 1;
        }

        items.splice(targetIndex, 0, removedItem);

        // Re-render
        const container = document.getElementById(`menu-section-${sectionIndex}-items`);
        renderItemsForSection(container, items, sectionIndex);
    });



    // Helper to get display URL (add ../ for relative paths since we're in /admin/)
    const getDisplayUrl = (url) => {
        if (!url) return 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1MCIgaGVpZ2h0PSI1MCIgdmlld0JveD0iMCAwIDUwIDUwIj48cmVjdCB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIGZpbGw9IiMzMzMiLz48L3N2Zz4=';
        if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('data:')) return url;
        return '../' + url;
    };

    const displayImageUrl = getDisplayUrl(item.imageUrl);
    const imageInputId = `img-${sectionIndex}-${itemIndex}-${Date.now()}`;
    const fileInputId = `file-${sectionIndex}-${itemIndex}-${Date.now()}`;

    // Only show external URLs in the "external URL" field - local paths are hidden (managed by upload)
    const isExternalUrl = (url) => url && (url.startsWith('http://') || url.startsWith('https://'));
    const externalUrlValue = isExternalUrl(item.imageUrl) ? item.imageUrl : '';

    div.innerHTML = `
        <!-- Drag Handle - Visible on Desktop & Mobile -->
        <div class="absolute top-0 bottom-0 left-0 w-8 bg-zinc-900/50 hover:bg-zinc-800 rounded-l-lg flex items-center justify-center cursor-grab drag-handle group-hover:bg-zinc-800 transition-colors z-20">
            <i class="fa-solid fa-grip-lines-vertical text-zinc-500 group-hover:text-zinc-300"></i>
        </div>

        <!-- Content (Added pl-10 padding for handle) -->
        <div class="flex flex-col md:flex-row gap-4 relative pl-8">
            <!-- Image & Upload -->
            <div class="flex md:block gap-4 items-start">
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-lg bg-zinc-900 overflow-hidden border border-zinc-700 flex-shrink-0" id="preview-${imageInputId}">
                    <img src="${displayImageUrl}" 
                         class="w-full h-full object-cover ${!item.imageUrl ? 'opacity-30' : ''}"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1MCIgaGVpZ2h0PSI1MCIgdmlld0JveD0iMCAwIDUwIDUwIj48cmVjdCB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIGZpbGw9IiMzMzMiLz48L3N2Zz4='">
                </div>
                <div class="flex flex-col gap-2 mt-2">
                    <label for="${fileInputId}" class="flex items-center justify-center gap-1.5 px-3 py-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 rounded-lg cursor-pointer transition-colors">
                        <i class="fa-solid fa-upload text-xs text-zinc-400"></i>
                        <span class="text-xs text-zinc-300">Upload</span>
                    </label>
                    <button type="button" onclick="removeMenuItemFromSection(${sectionIndex}, ${itemIndex})" 
                            class="flex md:hidden items-center justify-center gap-1.5 px-3 py-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white border border-red-500/30 rounded-lg transition-all">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                        <span class="text-xs">Supprimer</span>
                    </button>
                </div>
                <input type="file" id="${fileInputId}" accept="image/*" class="hidden" 
                       onchange="handleImageUpload(this, ${sectionIndex}, ${itemIndex}, '${imageInputId}')">
            </div>

            <!-- Content Fields - full width -->
            <div class="flex-1 space-y-3">
                <!-- Name and Price side by side -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <label class="block text-xs text-zinc-500 mb-1">Nom du plat</label>
                        <input type="text" value="${decodeHtml(item.name || '')}"
                               onchange="updateMenuItemProperty(${sectionIndex}, ${itemIndex}, 'name', this.value)"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 rounded-lg text-white placeholder-zinc-600 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-base"
                               placeholder="Ex: Confit de Canard">
                    </div>
                    <div class="w-full sm:w-28">
                        <label class="block text-xs text-zinc-500 mb-1">Prix (€)</label>
                        <input type="text" value="${item.price || ''}"
                               onchange="updateMenuItemProperty(${sectionIndex}, ${itemIndex}, 'price', this.value)"
                               class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 rounded-lg text-accent font-bold sm:text-right placeholder-zinc-600 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-base"
                               placeholder="19.50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-zinc-500 mb-1">Description</label>
                    <input type="text" value="${decodeHtml(item.description || '')}"
                           onchange="updateMenuItemProperty(${sectionIndex}, ${itemIndex}, 'description', this.value)"
                           class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 rounded-lg text-zinc-300 placeholder-zinc-600 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-base"
                           placeholder="Description du plat...">
                </div>

                <div>
                    <label class="block text-xs text-zinc-500 mb-1">URL externe de l'image (optionnel)</label>
                    <input type="text" id="${imageInputId}" value="${decodeHtml(externalUrlValue)}"
                           oninput="updateExternalImageUrl(${sectionIndex}, ${itemIndex}, this.value, '${imageInputId}')"
                           class="w-full px-3 py-2.5 bg-zinc-900 border border-zinc-700 rounded-lg text-zinc-400 placeholder-zinc-600 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-sm font-mono"
                           placeholder="https://example.com/image.jpg">
                </div>
            </div>

            <!-- Delete Button - desktop only (mobile button is next to upload) -->
            <div class="hidden md:flex flex-shrink-0">
                <button type="button" onclick="removeMenuItemFromSection(${sectionIndex}, ${itemIndex})" 
                        class="w-8 h-8 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all"
                        title="Supprimer ce plat">
                    <i class="fa-solid fa-trash-can text-sm"></i>
                </button>
            </div>
        </div>
    `;

    // Add Handle Logic - Only enable drag when holding the handle
    const handle = div.querySelector('.drag-handle');
    if (handle) {
        handle.addEventListener('mousedown', () => {
            div.draggable = true;
        });
        handle.addEventListener('mouseup', () => {
            // Small delay to allow dragstart to fire if needed, but usually dragstart fires on mousedown+move
            // Actually, if we release, we shouldn't be dragging. 
            // But if we are mid-drag, mouseup might happen differently. 
            // Ideally we reset on dragend. But if just clicking, reset.
            div.draggable = false;
        });
        handle.addEventListener('mouseleave', () => {
            // If cursor leaves handle without dragging, disable.
            // But valid drag interactions might be fast. 
            // Safer to just disable on mouseup or dragend.
            // Use a timeout or just on dragend is sufficient if we trust dragstart.
            // But to be safe against "click and move away":
            if (!div.classList.contains('dragging')) {
                div.draggable = false;
            }
        });
    }

    return div;
}

// Handle image upload
async function handleImageUpload(input, sectionIndex, itemIndex, imageInputId) {
    const file = input.files[0];
    if (!file) return;

    const previewContainer = document.getElementById('preview-' + imageInputId);
    if (previewContainer) {
        previewContainer.innerHTML = '<div class="w-full h-full flex items-center justify-center text-zinc-400 text-xs">Uploading...</div>';
    }

    try {
        const formData = new FormData();
        formData.append('image', file);

        const response = await fetch('upload.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            // Update the data
            updateMenuItemProperty(sectionIndex, itemIndex, 'imageUrl', result.imageUrl);
            // Update the URL input
            const urlInput = document.getElementById(imageInputId);
            if (urlInput) urlInput.value = result.imageUrl;
            // Update preview
            if (previewContainer) {
                previewContainer.innerHTML = `<img src="../${result.imageUrl}" class="w-full h-full object-cover">`;
            }
            showToast('Image uploadée avec succès!');
        } else {
            showError('Erreur: ' + (result.error || 'Upload failed'));
            // Re-render section to fix preview
            renderMenuSections();
        }
    } catch (error) {
        console.error('Upload error:', error);
        showError('Erreur lors de l\'upload: ' + error.message);
        renderMenuSections();
    }

    input.value = '';
}

// Update image preview when URL changes
function updateImagePreview(imageInputId) {
    const urlInput = document.getElementById(imageInputId);
    const previewContainer = document.getElementById('preview-' + imageInputId);
    if (!urlInput || !previewContainer) return;

    const url = urlInput.value;
    let displayUrl = url;
    if (url && !url.startsWith('http://') && !url.startsWith('https://') && !url.startsWith('data:')) {
        displayUrl = '../' + url;
    }

    if (url) {
        previewContainer.innerHTML = `<img src="${displayUrl}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<div class=\\'w-full h-full flex items-center justify-center text-red-400 text-xs\\'>Invalid</div>'">`;
    }
}

// Update menu item property in contentData
function updateMenuItemProperty(sectionIndex, itemIndex, property, value) {
    if (contentData.menu[sectionIndex] && contentData.menu[sectionIndex].items[itemIndex]) {
        contentData.menu[sectionIndex].items[itemIndex][property] = value;
    }
}

// Update external image URL - preserves local paths if field is cleared
function updateExternalImageUrl(sectionIndex, itemIndex, newValue, imageInputId) {
    if (!contentData.menu[sectionIndex] || !contentData.menu[sectionIndex].items[itemIndex]) return;

    const currentUrl = contentData.menu[sectionIndex].items[itemIndex].imageUrl || '';
    const isCurrentLocal = currentUrl && !currentUrl.startsWith('http://') && !currentUrl.startsWith('https://');

    // If new value is empty and we have a local path, keep the local path
    if (!newValue.trim() && isCurrentLocal) {
        // Don't update - preserve local path
        updateImagePreview(imageInputId);
        return;
    }

    // Otherwise update with the new external URL (or empty if no local backup)
    contentData.menu[sectionIndex].items[itemIndex].imageUrl = newValue;
    updateImagePreview(imageInputId);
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

// NOTE: Old renderMenuItems, createMenuItemElement, addMenuItem, removeMenuItem, 
// getMenuPath, getNestedValue functions have been removed.
// The dynamic menu system now uses: renderMenuSections, renderMenuSection, 
// renderItemsForSection, createMenuItemElement (new), addMenuSection, removeMenuSection,
// addMenuItemToSection, removeMenuItemFromSection, updateMenuItemProperty, updateSectionTitle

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
        const languages = [];
        document.querySelectorAll('input[id^="lang-"]:checked').forEach(cb => {
            languages.push(cb.value);
        });

        const updatedData = {
            settings: {
                languages: languages
            },
            about: {
                title: document.getElementById('about-title').value,
                description: document.getElementById('about-desc1').value,
                description2: document.getElementById('about-desc2').value
            },
            menu: collectMenuData(),
            services: collectServicesData(),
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
            },
            legal: {
                privacy: {
                    title: "Protection des données",
                    content: privacyEditor ? privacyEditor.root.innerHTML : ''
                },
                terms: {
                    title: "Mentions légales",
                    content: termsEditor ? termsEditor.root.innerHTML : ''
                },
                cookies: {
                    title: "Options de confidentialité",
                    content: cookiesEditor ? cookiesEditor.root.innerHTML : ''
                }
            },
            // Persist translations object (dynamic, not edited in form)
            translations: contentData.translations || {}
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
    // We update contentData.menu directly in the editor, so we just return it
    // Ensure we don't save nulls
    return contentData.menu || [];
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

// Render Services
function renderServices(items) { // Accepted optional items argument
    const container = document.getElementById('services-grid');
    if (!container) return;

    container.innerHTML = '';

    // Determine valid services list
    let servicesList = [];
    if (items && Array.isArray(items)) {
        servicesList = items;
    } else if (Array.isArray(contentData.services)) {
        servicesList = contentData.services;
    } else if (contentData.services && Array.isArray(contentData.services.items)) {
        servicesList = contentData.services.items;
    }

    if (!servicesList) servicesList = [];

    servicesList.forEach((service, index) => {
        const isActive = service.active && service.active != "0"; // Handle string/bool
        const div = document.createElement('div');

        // Active visual state
        const activeClasses = isActive
            ? 'border-emerald-500 bg-emerald-500/10 shadow-[0_0_15px_rgba(16,185,129,0.1)]'
            : 'border-zinc-700 bg-zinc-900 opacity-60 hover:opacity-100 hover:border-zinc-500 hover:bg-zinc-800';

        div.className = `p-4 rounded-lg border flex flex-col gap-3 transition-all cursor-pointer select-none ${activeClasses}`;
        div.onclick = (e) => {
            // Prevent triggering if clicking something interactive
            if (e.target.tagName === 'INPUT' && e.target.type !== 'checkbox') return;

            const newStatus = !isActive;
            updateServiceState(index, newStatus);
        };

        div.innerHTML = `
            <div class="flex flex-col items-center justify-center gap-3 h-full pointer-events-none">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center ${isActive ? 'text-emerald-400 bg-emerald-500/20' : 'text-zinc-400 bg-zinc-800'} transition-colors">
                    <i class="${service.icon} text-2xl"></i>
                </div>
                
                <div class="text-center w-full">
                     <input type="text" value="${decodeHtml(service.name)}" 
                           readonly
                           class="w-full px-0 py-0 bg-transparent border-none text-white text-sm font-medium focus:ring-0 cursor-pointer text-center"
                           placeholder="Nom du service">
                </div>
            </div>
        `;
        container.appendChild(div);
    });
}

// Helper to update state and re-render
function updateServiceState(index, isActive) {
    let servicesList = [];
    if (Array.isArray(contentData.services)) {
        servicesList = contentData.services;
    } else if (contentData.services && Array.isArray(contentData.services.items)) {
        servicesList = contentData.services.items;
    }

    if (servicesList && servicesList[index]) {
        servicesList[index].active = isActive ? "1" : ""; // Store as string "1" or empty for consistency with JSON
        renderServices(servicesList);
    }
}

// Collect Services Data
function collectServicesData() {
    // Services are updated live in contentData via updateServiceState
    // We just return the current state
    return contentData.services;
}
