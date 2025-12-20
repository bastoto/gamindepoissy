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
    div.className = 'menu__item fade-in';

    if (item.highlight) {
        div.classList.add('menu__item--highlight');
    }

    // Build HTML with image if available
    let html = '';

    // Add image if URL exists
    if (item.imageUrl && item.imageUrl.trim() !== '') {
        html += `<img src="${item.imageUrl}" alt="${item.name}" class="menu__item-image" onerror="this.style.display='none'">`;
    }

    // Add content wrapper
    html += '<div class="menu__item-content">';

    // Add header (name and price)
    html += '<div class="menu__item-header">';
    html += `<h4 class="menu__item-name">${item.name}</h4>`;
    // Format price with comma (replace . with ,)
    const formattedPrice = item.price.toString().replace('.', ',');
    html += `<span class="menu__item-price">${formattedPrice}€</span>`;
    html += '</div>';

    // Add description if exists
    if (item.description && item.description.trim() !== '') {
        html += `<p class="menu__item-description">${item.description}</p>`;
    }

    // Add note if exists
    if (item.note && item.note.trim() !== '') {
        html += `<span class="menu__item-note">${item.note}</span>`;
    }

    html += '</div>'; // Close content wrapper

    div.innerHTML = html;
    return div;
}
