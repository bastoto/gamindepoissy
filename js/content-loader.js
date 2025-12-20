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

    } catch (error) {
        console.error('Failed to load dynamic content:', error);
        alert('Error loading menu: ' + error.message + '. Please refresh the page.');
    }
}
