// ===================================
// DYNAMIC CONTENT LOADER
// ===================================

document.addEventListener('DOMContentLoaded', async () => {
    console.log('DOM loaded, starting content loader...');
    await loadDynamicContent();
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
        console.log('Content loaded successfully:', content);

        // Render menu items with images
        renderMenuCategory('specials', content.menu.specials);
        renderMenuCategory('starters', content.menu.starters);
        renderMenuCategory('mains-viandes', content.menu.mains.viandes);
        renderMenuCategory('mains-burgers', content.menu.mains.burgers);
        renderMenuCategory('mains-vegetarien', content.menu.mains.vegetarien);
        renderMenuCategory('salads', content.menu.salads);
        renderMenuCategory('tartares', content.menu.tartares);
        renderMenuCategory('fish', content.menu.fish);
        renderMenuCategory('desserts', content.menu.desserts);

        console.log('All menu categories rendered successfully');

        // Set dynamic Google Maps URL for address card
        if (content.contact && content.contact.address && content.contact.address.googleMapsUrl) {
            const addressLink = document.querySelector('a[href*="google.com/maps"]');
            if (addressLink) {
                addressLink.href = content.contact.address.googleMapsUrl;
            }
        }

        // Make menu items visible (trigger fade-in animation)
        setTimeout(() => {
            const menuItems = document.querySelectorAll('.menu__item.fade-in');
            menuItems.forEach(item => {
                item.classList.add('visible');
            });
            console.log(`Made ${menuItems.length} menu items visible`);
        }, 100);

    } catch (error) {
        console.error('Failed to load dynamic content:', error);
        alert('Error loading menu: ' + error.message + '. Please refresh the page.');
    }
}

function renderMenuCategory(categoryId, items) {
    // Find the container for this category
    let container;

    // Map category IDs to their containers in the HTML
    const categoryMap = {
        'specials': document.querySelector('.menu__category:nth-of-type(1) .menu__grid'),
        'starters': document.querySelector('.menu__category:nth-of-type(2) .menu__grid'),
        'mains-viandes': document.querySelector('.menu__category:nth-of-type(3) .menu__grid:nth-of-type(1)'),
        'mains-burgers': document.querySelector('.menu__category:nth-of-type(3) .menu__grid:nth-of-type(2)'),
        'mains-vegetarien': document.querySelector('.menu__category:nth-of-type(3) .menu__grid:nth-of-type(3)'),
        'salads': document.querySelector('.menu__category:nth-of-type(4) .menu__grid'),
        'tartares': document.querySelector('.menu__category:nth-of-type(5) .menu__grid'),
        'fish': document.querySelector('.menu__category:nth-of-type(6) .menu__grid'),
        'desserts': document.querySelector('.menu__category:nth-of-type(7) .menu__grid')
    };

    container = categoryMap[categoryId];

    if (!container) {
        console.warn(`Container not found for category: ${categoryId}`);
        return;
    }

    // Clear existing items
    container.innerHTML = '';

    // Render each item
    items.forEach(item => {
        const itemEl = createMenuItem(item);
        container.appendChild(itemEl);
    });
}

function createMenuItem(item) {
    const div = document.createElement('div');

    // Base classes - relative positioning for overlay, cursor pointer for clickable
    div.className = 'menu__item relative rounded-lg overflow-hidden border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent fade-in cursor-pointer';

    if (item.highlight) {
        div.className = 'menu__item relative rounded-lg overflow-hidden border-2 border-accent transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.2)] fade-in cursor-pointer';
    }

    // Store item data for lightbox
    div.dataset.name = item.name;
    div.dataset.price = item.price;
    div.dataset.imageUrl = item.imageUrl || '';
    div.dataset.description = item.description || '';

    // Add click handler for lightbox
    div.addEventListener('click', () => openMenuLightbox(item));

    // Build HTML
    let html = '';

    // Full-bleed background image or placeholder
    if (item.imageUrl && item.imageUrl.trim() !== '') {
        html += `<img src="${item.imageUrl}" alt="${item.name}" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">`;
    }

    // Dark gradient overlay for readability
    html += '<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>';

    // Label box at bottom with title and price
    html += '<div class="absolute bottom-0 left-0 right-0 p-3 bg-zinc-900/90 backdrop-blur-sm">';
    html += '<div class="flex justify-between items-center gap-2">';
    html += `<h4 class="font-accent text-accent text-lg font-semibold truncate">${item.name}</h4>`;

    const formattedPrice = item.price.toString().replace('.', ',');
    html += `<span class="text-accent font-bold text-lg whitespace-nowrap">${formattedPrice}€</span>`;
    html += '</div>';
    html += '</div>';

    div.innerHTML = html;
    return div;
}

// Lightbox functions for menu item preview
function openMenuLightbox(item) {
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
                    <p id="lightbox-description" class="text-zinc-300 text-base"></p>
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
    document.getElementById('lightbox-image').src = item.imageUrl || '';
    document.getElementById('lightbox-name').textContent = item.name;
    document.getElementById('lightbox-price').textContent = item.price.toString().replace('.', ',') + '€';
    document.getElementById('lightbox-description').textContent = item.description || '';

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
