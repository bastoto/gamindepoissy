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

    // Base classes - relative positioning for overlay
    div.className = 'menu__item relative rounded-lg overflow-hidden border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent fade-in';

    if (item.highlight) {
        div.className = 'menu__item relative rounded-lg overflow-hidden border-2 border-accent transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.2)] fade-in';
    }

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
