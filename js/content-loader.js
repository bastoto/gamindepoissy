// ===================================
// DYNAMIC CONTENT LOADER
// ===================================

// Global content cache
window.menuContent = null;

document.addEventListener('DOMContentLoaded', async () => {
    console.log('DOM loaded, starting content loader...');
    await loadDynamicContent();

    // Listen for language changes
    window.addEventListener('languageChanged', (e) => {
        console.log('Language changed to:', e.detail.language);
        if (window.menuContent) {
            // Re-render menu with new language
            renderAllCategories(window.menuContent);

            // Re-render services with new language
            if (window.menuContent.services && window.menuContent.services.items) {
                renderServices(window.menuContent.services.items);
            }

            // Re-render about section
            if (window.menuContent.about) {
                const aboutTitle = document.getElementById('about-title');
                const aboutDesc1 = document.getElementById('about-description');
                const aboutDesc2 = document.getElementById('about-description-2');

                if (aboutTitle) aboutTitle.textContent = getLocalizedContent(window.menuContent.about, 'title');
                if (aboutDesc1) aboutDesc1.innerHTML = getLocalizedContent(window.menuContent.about, 'description');
                if (aboutDesc2) aboutDesc2.innerHTML = getLocalizedContent(window.menuContent.about, 'description2');
            }
        }
    });
});

async function loadDynamicContent() {
    try {
        console.log('Loading dynamic content...');

        // Load content from JSON with cache busting
        const response = await fetch('data/content.json?v=' + Date.now());

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const content = await response.json();
        window.menuContent = content; // Cache it
        console.log('Content loaded successfully:', content);

        renderAllCategories(content);

        // Populate About Section
        if (content.about) {
            const aboutTitle = document.getElementById('about-title');
            const aboutDesc1 = document.getElementById('about-description');
            const aboutDesc2 = document.getElementById('about-description-2');

            if (aboutTitle) aboutTitle.textContent = getLocalizedContent(content.about, 'title');
            if (aboutDesc1) aboutDesc1.innerHTML = getLocalizedContent(content.about, 'description');
            if (aboutDesc2) aboutDesc2.innerHTML = getLocalizedContent(content.about, 'description2');
        }

        // Update Language Selector
        if (content.settings && content.settings.languages) {
            updateLanguageSelector(content.settings.languages);
        }

        // Update Dynamic Translations (UI strings)
        if (content.translations && window.updateTranslations) {
            window.updateTranslations(content.translations);
        }

        // Render Services
        if (content.services && content.services.items) {
            renderServices(content.services.items);
            // Optionally update title if element exists
            // const serviceTitle = document.getElementById('services-title');
            // if (serviceTitle) serviceTitle.textContent = getLocalizedContent(content.services, 'title');
        }

        // Set dynamic Google Maps URL for address card
        if (content.contact && content.contact.address && content.contact.address.googleMapsUrl) {
            const addressLink = document.querySelector('a[href*="google.com/maps"]');
            if (addressLink) {
                // Decode entities just in case
                const url = content.contact.address.googleMapsUrl.replace(/&amp;/g, '&');
                addressLink.href = url;
            }
        }

    } catch (error) {
        console.error('Failed to load dynamic content:', error);
        // Silent fail or minimal alert
    }
}

// Update renderAllCategories to use dynamic structure
function renderAllCategories(content) {
    const parentContainer = document.querySelector('#menu .max-w-7xl');
    if (!parentContainer) {
        console.error('Menu container not found');
        return;
    }

    // Clear existing menu categories (keep the title)
    // We assume the first child is the H2 title, we remove everything after it
    const title = parentContainer.querySelector('h2');
    parentContainer.innerHTML = '';
    if (title) parentContainer.appendChild(title);

    // Render dynamic menu sections
    if (Array.isArray(content.menu)) {
        content.menu.forEach(section => {
            renderDynamicMenuSection(parentContainer, section);
        });
    }

    console.log('All menu categories rendered successfully');

    // Make menu items visible (trigger fade-in animation)
    setTimeout(() => {
        const menuItems = document.querySelectorAll('.menu__item.fade-in');
        menuItems.forEach(item => {
            item.classList.add('visible');
        });
    }, 100);
}

function renderDynamicMenuSection(parentContainer, section) {
    // Create Section Container
    const sectionDiv = document.createElement('div');
    sectionDiv.className = 'menu__category mb-12';

    // Section Title
    const title = document.createElement('h3');
    title.className = 'menu__category-title text-accent font-heading text-3xl font-bold text-center mb-8 relative inline-block w-full';
    title.style.fontFamily = "'Playfair Display', serif"; // Ensure font

    // Get translated title
    title.textContent = getLocalizedContent(section, 'title');

    // Grid Container
    const grid = document.createElement('div');
    grid.className = 'menu__grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6';

    // Render Items
    if (section.items && section.items.length > 0) {
        section.items.forEach(item => {
            const itemEl = createMenuItem(item);
            grid.appendChild(itemEl);
        });
    }

    sectionDiv.appendChild(title);
    sectionDiv.appendChild(grid);
    parentContainer.appendChild(sectionDiv);
}

// NOTE: renderMenuCategory is deprecated/removed in favor of renderDynamicMenuSection


function createMenuItem(item) {
    const div = document.createElement('div');
    const name = getLocalizedContent(item, 'name');
    const price = item.price;
    const imageUrl = item.imageUrl || '';

    // Base classes with aspect-ratio for proper height
    div.className = 'menu__item relative rounded-lg overflow-hidden border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent fade-in cursor-pointer aspect-[4/3] bg-zinc-800';

    if (item.highlight) {
        div.className = 'menu__item relative rounded-lg overflow-hidden border-2 border-accent transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.2)] fade-in cursor-pointer aspect-[4/3] bg-zinc-800';
    }

    // Store original item data for lightbox (helper will be called inside lightbox)
    div.itemData = item;

    // Add click handler for lightbox
    div.addEventListener('click', () => openMenuLightbox(item));

    // Build HTML
    let html = '';

    // Full-bleed background image or placeholder
    if (imageUrl && imageUrl.trim() !== '') {
        html += `<img src="${imageUrl}" alt="${name}" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">`;
    }

    // Dark gradient overlay
    html += '<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>';

    // Label box at bottom with title and price
    html += '<div class="absolute bottom-0 left-0 right-0 p-3 bg-zinc-900/90 backdrop-blur-sm">';
    html += '<div class="flex justify-between items-center gap-2">';
    html += `<h4 class="font-accent text-accent text-lg font-semibold truncate">${name}</h4>`;

    const formattedPrice = price.toString().replace('.', ',');
    html += `<span class="text-accent font-bold text-lg whitespace-nowrap">${formattedPrice}€</span>`;
    html += '</div>';
    html += '</div>';

    div.innerHTML = html;
    return div;
}

// Update language selector options
function updateLanguageSelector(languages) {
    const selector = document.getElementById('language-select');
    if (!selector || !languages) return;

    const flags = {
        'fr': '🇫🇷 FR',
        'en': '🇬🇧 EN',
        'es': '🇪🇸 ES',
        'de': '🇩🇪 DE',
        'it': '🇮🇹 IT',
        'pt': '🇵🇹 PT'
    };

    let html = '';
    languages.forEach(lang => {
        const label = flags[lang] || lang.toUpperCase();
        html += `<option value="${lang}">${label}</option>`;
    });

    selector.innerHTML = html;

    // Restore current selection
    if (window.currentLanguage) {
        selector.value = window.currentLanguage;
    }
}

// Render services grid
function renderServices(services) {
    const container = document.getElementById('features-grid');
    if (!container || !services) return;

    container.innerHTML = '';

    services.forEach(service => {
        if (!service.active) return;

        const name = getLocalizedContent(service, 'name');

        const div = document.createElement('div');
        div.className = 'text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2';
        div.innerHTML = `
            <div class="w-12 h-12 mx-auto mb-4 flex items-center justify-center text-accent">
                <i class="${service.icon} text-4xl"></i>
            </div>
            <h3 class="text-base text-white font-medium">${name}</h3>
        `;
        container.appendChild(div);
    });
}


// Lightbox functions for menu item preview
function openMenuLightbox(item) {
    const name = getLocalizedContent(item, 'name');
    const description = getLocalizedContent(item, 'description');
    const note = getLocalizedContent(item, 'note');

    // Create lightbox if it doesn't exist
    let lightbox = document.getElementById('menu-lightbox');
    if (!lightbox) {
        lightbox = document.createElement('div');
        lightbox.id = 'menu-lightbox';
        lightbox.className = 'fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300';
        lightbox.innerHTML = `
            <div class="relative max-w-4xl w-full bg-zinc-900 rounded-2xl overflow-hidden shadow-2xl">
                <button onclick="closeMenuLightbox()" class="absolute top-4 right-4 z-10 w-10 h-10 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <img id="lightbox-image" src="" alt="" class="w-full max-h-[60vh] object-cover">
                <div class="p-6 bg-zinc-900">
                    <div class="flex justify-between items-start mb-3">
                        <h3 id="lightbox-name" class="font-heading text-accent text-2xl font-bold"></h3>
                        <span id="lightbox-price" class="text-accent font-bold text-2xl"></span>
                    </div>
                    <p id="lightbox-description" class="text-zinc-300 text-base mb-2"></p>
                    <p id="lightbox-note" class="text-zinc-500 text-sm italic"></p>
                </div>
            </div>
        `;
        document.body.appendChild(lightbox);

        // Close on backdrop click
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeMenuLightbox();
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenuLightbox();
        });
    }

    // Populate lightbox content
    const imgParam = item.imageUrl || '';
    document.getElementById('lightbox-image').src = imgParam;
    document.getElementById('lightbox-image').style.display = imgParam ? 'block' : 'none';

    document.getElementById('lightbox-name').textContent = name;
    document.getElementById('lightbox-price').textContent = item.price.toString().replace('.', ',') + '€';
    document.getElementById('lightbox-description').textContent = description;

    // Note field (added if exists)
    const noteEl = document.getElementById('lightbox-note');
    if (noteEl) noteEl.textContent = note;

    // Show lightbox
    lightbox.classList.remove('opacity-0', 'pointer-events-none');
}

function closeMenuLightbox() {
    const lightbox = document.getElementById('menu-lightbox');
    if (lightbox) {
        lightbox.classList.add('opacity-0', 'pointer-events-none');
    }
}

// Make closeMenuLightbox available globally
window.closeMenuLightbox = closeMenuLightbox;
