// ===================================
// UNIFIED CONTENT & TRANSLATION LOADER
// ===================================
// This file handles ALL content loading and translation.
// No separate i18n.js needed - everything uses content.json as source of truth.

// Global content cache
window.menuContent = null;
window.currentLanguage = 'fr';

// ===================================
// INITIALIZATION
// ===================================
document.addEventListener('DOMContentLoaded', async () => {
    console.log('Initializing unified content loader...');

    // 1. Detect language first
    detectLanguage();

    // 2. Load content and render
    await loadDynamicContent();

    // 3. Setup language selector
    setupLanguageSelector();
});

// ===================================
// LANGUAGE DETECTION
// ===================================
function detectLanguage() {
    const urlParams = new URLSearchParams(window.location.search);
    const urlLang = urlParams.get('lang');
    const savedLang = localStorage.getItem('preferredLanguage');
    const browserLang = navigator.language.split('-')[0];

    // Priority: URL > localStorage > browser > default (fr)
    window.currentLanguage = urlLang || savedLang || browserLang || 'fr';

    console.log('Language detected:', window.currentLanguage);
}

// ===================================
// LANGUAGE SWITCHING
// ===================================
function changeLanguage(lang) {
    window.currentLanguage = lang;

    // Update URL
    const url = new URL(window.location);
    url.searchParams.set('lang', lang);
    window.history.pushState({}, '', url);

    // Save preference
    localStorage.setItem('preferredLanguage', lang);

    // Update HTML lang attribute
    document.documentElement.lang = lang;

    // Update language selector
    const selector = document.getElementById('language-select');
    if (selector) selector.value = lang;

    // Re-render all content with new language
    if (window.menuContent) {
        renderAllContent(window.menuContent);
    }

    console.log('Language changed to:', lang);
}

function setupLanguageSelector() {
    const selector = document.getElementById('language-select');
    if (!selector) return;

    // Set current value
    selector.value = window.currentLanguage;

    // Listen for changes
    selector.addEventListener('change', (e) => {
        changeLanguage(e.target.value);
    });
}

// ===================================
// CONTENT LOADING
// ===================================
async function loadDynamicContent() {
    try {
        // Load content from JSON with cache busting
        const response = await fetch('admin/data/content.json?v=' + Date.now());

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const content = await response.json();
        window.menuContent = content;
        console.log('Content loaded successfully');

        // Update language selector options based on available languages
        if (content.settings && content.settings.languages) {
            updateLanguageSelectorOptions(content.settings.languages);
        }

        // Render all content
        renderAllContent(content);

    } catch (error) {
        console.error('Failed to load dynamic content:', error);
    }
}

// ===================================
// RENDER ALL CONTENT
// ===================================
function renderAllContent(content) {
    // Update static UI elements (nav, hero, hours, contact, footer)
    if (content.translations) {
        updateStaticUI(content.translations);
    }

    // Render About Section
    if (content.about) {
        renderAboutSection(content.about);
    }

    // Render Menu
    renderAllCategories(content);

    // Render Services
    if (content.services && content.services.items) {
        renderServices(content.services.items);
    }

    // Render Contact Information
    if (content.contact) {
        renderContactInfo(content.contact);
    }
}

// ===================================
// STATIC UI TRANSLATION
// ===================================
function updateStaticUI(translations) {
    const lang = window.currentLanguage;
    const langTranslations = translations[lang] || translations['en'] || translations['fr'] || {};

    // Get all elements with data-i18n attribute
    const elements = document.querySelectorAll('[data-i18n]');

    elements.forEach(element => {
        const key = element.getAttribute('data-i18n');

        // Skip about.* keys - they're handled separately from content.about
        if (key.startsWith('about.')) return;

        // Get translation
        let translation = langTranslations[key];

        // Fallback chain: requested lang > en > fr
        if (!translation && translations['en']) {
            translation = translations['en'][key];
        }
        if (!translation && translations['fr']) {
            translation = translations['fr'][key];
        }

        if (translation) {
            translation = decodeHtmlEntities(translation);

            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                element.placeholder = translation;
            } else {
                element.textContent = translation;
            }
        }
    });
}

// ===================================
// ABOUT SECTION
// ===================================
function renderAboutSection(about) {
    const aboutTitle = document.querySelector('[data-i18n="about.title"]');
    const aboutDesc1 = document.querySelector('[data-i18n="about.description"]');
    const aboutDesc2 = document.querySelector('[data-i18n="about.description2"]');

    if (aboutTitle) aboutTitle.textContent = getLocalizedContent(about, 'title');
    if (aboutDesc1) aboutDesc1.innerHTML = getLocalizedContent(about, 'description');
    if (aboutDesc2) aboutDesc2.innerHTML = getLocalizedContent(about, 'description2');
}

// ===================================
// MENU RENDERING
// ===================================
function renderAllCategories(content) {
    const parentContainer = document.querySelector('#menu .max-w-7xl');
    if (!parentContainer) return;

    // Keep the H2 title
    const title = parentContainer.querySelector('h2');
    parentContainer.innerHTML = '';
    if (title) parentContainer.appendChild(title);

    // Render menu sections
    if (Array.isArray(content.menu)) {
        content.menu.forEach(section => {
            renderDynamicMenuSection(parentContainer, section);
        });
    }

    // Trigger fade-in animations
    setTimeout(() => {
        document.querySelectorAll('.menu__item.fade-in').forEach(item => {
            item.classList.add('visible');
        });
    }, 100);
}

function renderDynamicMenuSection(parentContainer, section) {
    const sectionDiv = document.createElement('div');
    sectionDiv.className = 'menu__category mb-12';

    // Section Title
    const title = document.createElement('h3');
    title.className = 'menu__category-title text-accent font-heading text-3xl font-bold text-center mb-8 relative inline-block w-full';
    title.style.fontFamily = "'Playfair Display', serif";
    title.textContent = getLocalizedContent(section, 'title');

    // Grid Container
    const grid = document.createElement('div');
    grid.className = 'menu__grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6';

    // Render Items
    if (section.items && section.items.length > 0) {
        section.items.forEach(item => {
            grid.appendChild(createMenuItem(item));
        });
    }

    sectionDiv.appendChild(title);
    sectionDiv.appendChild(grid);
    parentContainer.appendChild(sectionDiv);
}

function createMenuItem(item) {
    const div = document.createElement('div');
    const name = getLocalizedContent(item, 'name');
    const price = item.price;
    const imageUrl = item.imageUrl || '';

    div.className = item.highlight
        ? 'menu__item relative rounded-lg overflow-hidden border-2 border-accent transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.2)] fade-in cursor-pointer aspect-[4/3] bg-zinc-800'
        : 'menu__item relative rounded-lg overflow-hidden border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent fade-in cursor-pointer aspect-[4/3] bg-zinc-800';

    div.itemData = item;
    div.addEventListener('click', () => openMenuLightbox(item));

    let html = '';
    if (imageUrl && imageUrl.trim() !== '') {
        html += `<img src="${imageUrl}" alt="${name}" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">`;
    }
    html += '<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>';
    html += '<div class="absolute bottom-0 left-0 right-0 p-3 bg-zinc-900/90 backdrop-blur-sm">';
    html += '<div class="flex justify-between items-center gap-2">';
    html += `<h4 class="font-accent text-accent text-lg font-semibold truncate">${name}</h4>`;
    html += `<span class="text-accent font-bold text-lg whitespace-nowrap">${price.toString().replace('.', ',')}€</span>`;
    html += '</div></div>';

    div.innerHTML = html;
    return div;
}

// ===================================
// SERVICES RENDERING
// ===================================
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

// ===================================
// CONTACT INFO RENDERING
// ===================================
function renderContactInfo(contact) {
    if (!contact) return;

    // Update address
    if (contact.address) {
        const addressLines = document.querySelectorAll('#contact .text-zinc-300');
        if (addressLines.length >= 3) {
            addressLines[0].textContent = contact.address.street || '';
            addressLines[1].textContent = contact.address.additional || '';
            addressLines[2].textContent = `${contact.address.city || ''}, ${contact.address.country || ''}`;
        }

        // Update Google Maps link
        if (contact.address.googleMapsUrl) {
            const addressLink = document.querySelector('a[href*="google.com/maps"]');
            if (addressLink) {
                addressLink.href = contact.address.googleMapsUrl.replace(/&amp;/g, '&');
            }
        }
    }

    // Update phone numbers
    if (contact.phone) {
        const phoneLinks = document.querySelectorAll('#contact a[href^="tel:"]');
        if (phoneLinks.length >= 2) {
            const mainPhone = contact.phone.main || '';
            const mobilePhone = contact.phone.mobile || '';

            // Format phone numbers for display and links
            phoneLinks[0].href = `tel:${mainPhone.replace(/\s/g, '')}`;
            phoneLinks[0].textContent = mainPhone;
            phoneLinks[1].href = `tel:${mobilePhone.replace(/\s/g, '')}`;
            phoneLinks[1].textContent = mobilePhone;

            // Update the "Call now" button
            const callButton = document.querySelector('#contact a.bg-accent[data-i18n="contact.call"]');
            if (callButton) {
                callButton.href = `tel:${mainPhone.replace(/\s/g, '')}`;
            }
        }
    }

    // Update email
    if (contact.email) {
        const emailLink = document.querySelector('a[href^="mailto:"]');
        const emailText = document.querySelector('#contact p.text-zinc-300:last-of-type');
        if (emailLink) {
            emailLink.href = `mailto:${contact.email}`;
        }
        if (emailText && emailText.textContent.includes('@')) {
            emailText.textContent = contact.email;
        }
    }
}

// ===================================
// LANGUAGE SELECTOR OPTIONS
// ===================================
function updateLanguageSelectorOptions(languages) {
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

    selector.innerHTML = languages.map(lang =>
        `<option value="${lang}">${flags[lang] || lang.toUpperCase()}</option>`
    ).join('');

    selector.value = window.currentLanguage;
}

// ===================================
// LIGHTBOX
// ===================================
function openMenuLightbox(item) {
    const name = getLocalizedContent(item, 'name');
    const description = getLocalizedContent(item, 'description');
    const note = getLocalizedContent(item, 'note');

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

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeMenuLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenuLightbox();
        });
    }

    const imgParam = item.imageUrl || '';
    document.getElementById('lightbox-image').src = imgParam;
    document.getElementById('lightbox-image').style.display = imgParam ? 'block' : 'none';
    document.getElementById('lightbox-name').textContent = name;
    document.getElementById('lightbox-price').textContent = item.price.toString().replace('.', ',') + '€';
    document.getElementById('lightbox-description').textContent = description;
    document.getElementById('lightbox-note').textContent = note;

    lightbox.classList.remove('opacity-0', 'pointer-events-none');
}

function closeMenuLightbox() {
    const lightbox = document.getElementById('menu-lightbox');
    if (lightbox) {
        lightbox.classList.add('opacity-0', 'pointer-events-none');
    }
}

window.closeMenuLightbox = closeMenuLightbox;

// ===================================
// HELPER FUNCTIONS
// ===================================

// Get localized content from a data object
// Looks for property_lang (e.g., name_en) or falls back to base property (e.g., name)
function getLocalizedContent(obj, property) {
    if (!obj) return '';

    const lang = window.currentLanguage || 'fr';

    // Try language-specific property first (e.g., name_en, title_es)
    const localizedKey = `${property}_${lang}`;
    if (obj[localizedKey] && obj[localizedKey].trim() !== '') {
        return decodeHtmlEntities(obj[localizedKey]);
    }

    // Fall back to base property (e.g., name, title - usually French)
    if (obj[property]) {
        return decodeHtmlEntities(obj[property]);
    }

    return '';
}

// Helper to decode HTML entities (handles double-encoding)
function decodeHtmlEntities(str) {
    if (!str || typeof str !== 'string') return str;
    const txt = document.createElement('textarea');
    // Decode twice to handle double-encoded entities like &amp;#039;
    txt.innerHTML = str;
    let decoded = txt.value;
    txt.innerHTML = decoded;
    return txt.value;
}
