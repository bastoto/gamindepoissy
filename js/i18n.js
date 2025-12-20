// ===================================
// INTERNATIONALIZATION (i18n)
// ===================================

// Translation data
const translations = {
    fr: {
        // Navigation
        "nav.home": "Accueil",
        "nav.about": "À propos",
        "nav.menu": "Menu",
        "nav.hours": "Horaires",
        "nav.contact": "Contact",
        "nav.reserve": "Réserver",

        // Hero
        "hero.title": "Le Gamin de Poissy",
        "hero.subtitle": "Cuisine française généreuse et authentique",
        "hero.viewMenu": "Voir le menu",
        "hero.reserve": "Réserver une table",
        "hero.scroll": "Défiler",

        // About
        "about.title": "À propos de nous",
        "about.description": "Le Gamin de Poissy est bien plus qu'un restaurant : c'est un lieu de vie où se mêlent gourmandise, convivialité et authenticité. Niché au cœur de Poissy, notre établissement vous invite à partager un moment chaleureux autour d'une cuisine française généreuse, faite maison et inspirée des saveurs du terroir.",
        "about.description2": "Que ce soit pour un déjeuner entre collègues, un dîner en famille ou une soirée entre amis, nous mettons un point d'honneur à vous accueillir comme à la maison. Dans une ambiance à la fois élégante et décontractée, chaque plat raconte une histoire : celle des produits frais soigneusement sélectionnés et des recettes préparées avec passion.",

        // Features
        "features.terrace": "Terrasse",
        "features.ac": "Climatisation",
        "features.takeaway": "À emporter",
        "features.wifi": "Wi-Fi",
        "features.pets": "Animaux acceptés",
        "features.accessible": "Accessible PMR",

        // Menu
        "menu.title": "Notre Menu",
        "menu.specials": "Formules & Menus",
        "menu.starters": "Entrées",
        "menu.mains": "Plats",
        "menu.salads": "Salades",
        "menu.tartares": "Tartares",
        "menu.fish": "Poissons",
        "menu.desserts": "Desserts",

        // Special offers
        "menu.formule.name": "Formule du Gamin",
        "menu.formule.desc": "Plat formule + Tarte du jour + Café bio",
        "menu.formule.time": "Mar-Ven, 12h-14h",
        "menu.kids.name": "Menu Enfant",
        "menu.kids.desc": "Jus de fruit + Plat au choix + Glace artisanale",
        "menu.happy.name": "Happy Hour",
        "menu.happy.desc": "Bière Sirius ou Cocktail \"Le Gamin\"",
        "menu.happy.time": "Mar-Ven, 16h-19h",

        // Hours
        "hours.title": "Horaires d'ouverture",
        "hours.monday": "Lundi",
        "hours.tuesday": "Mardi",
        "hours.wednesday": "Mercredi",
        "hours.thursday": "Jeudi",
        "hours.friday": "Vendredi",
        "hours.saturday": "Samedi",
        "hours.sunday": "Dimanche",
        "hours.closed": "Fermé",

        // Contact
        "contact.title": "Nous contacter",
        "contact.address": "Adresse",
        "contact.phone": "Téléphone",
        "contact.email": "Email",
        "contact.call": "Appeler maintenant",
        "contact.reserve": "Réserver une table",

        // Footer
        "footer.links": "Liens utiles",
        "footer.legal": "Informations légales",
        "footer.privacy": "Protection des données",
        "footer.terms": "Mentions légales",

        // Modal
        "modal.title": "Réserver une table"
    },

    en: {
        // Navigation
        "nav.home": "Home",
        "nav.about": "About",
        "nav.menu": "Menu",
        "nav.hours": "Hours",
        "nav.contact": "Contact",
        "nav.reserve": "Book",

        // Hero
        "hero.title": "Le Gamin de Poissy",
        "hero.subtitle": "Generous and authentic French cuisine",
        "hero.viewMenu": "View menu",
        "hero.reserve": "Book a table",
        "hero.scroll": "Scroll",

        // About
        "about.title": "About us",
        "about.description": "Le Gamin de Poissy is much more than a restaurant: it's a place where gourmandise, conviviality and authenticity come together. Nestled in the heart of Poissy, our establishment invites you to share a warm moment around generous French cuisine, homemade and inspired by local flavors.",
        "about.description2": "Whether for a lunch with colleagues, a family dinner or an evening with friends, we make it a point of honor to welcome you as if you were at home. In an atmosphere that is both elegant and relaxed, each dish tells a story: that of carefully selected fresh products and recipes prepared with passion.",

        // Features
        "features.terrace": "Terrace",
        "features.ac": "Air Conditioning",
        "features.takeaway": "Takeaway",
        "features.wifi": "Wi-Fi",
        "features.pets": "Pets Welcome",
        "features.accessible": "Wheelchair Accessible",

        // Menu
        "menu.title": "Our Menu",
        "menu.specials": "Special Offers & Menus",
        "menu.starters": "Starters",
        "menu.mains": "Main Courses",
        "menu.salads": "Salads",
        "menu.tartares": "Tartares",
        "menu.fish": "Fish",
        "menu.desserts": "Desserts",

        // Special offers
        "menu.formule.name": "Gamin's Formula",
        "menu.formule.desc": "Main course + Tart of the day + Organic coffee",
        "menu.formule.time": "Tue-Fri, 12pm-2pm",
        "menu.kids.name": "Kids Menu",
        "menu.kids.desc": "Fruit juice + Choice of main + Artisanal ice cream",
        "menu.happy.name": "Happy Hour",
        "menu.happy.desc": "Sirius beer or \"Le Gamin\" cocktail",
        "menu.happy.time": "Tue-Fri, 4pm-7pm",

        // Hours
        "hours.title": "Opening Hours",
        "hours.monday": "Monday",
        "hours.tuesday": "Tuesday",
        "hours.wednesday": "Wednesday",
        "hours.thursday": "Thursday",
        "hours.friday": "Friday",
        "hours.saturday": "Saturday",
        "hours.sunday": "Sunday",
        "hours.closed": "Closed",

        // Contact
        "contact.title": "Contact us",
        "contact.address": "Address",
        "contact.phone": "Phone",
        "contact.email": "Email",
        "contact.call": "Call now",
        "contact.reserve": "Book a table",

        // Footer
        "footer.links": "Useful links",
        "footer.legal": "Legal information",
        "footer.privacy": "Privacy policy",
        "footer.terms": "Legal notice",

        // Modal
        "modal.title": "Book a table"
    }
};

// Current language
let currentLanguage = 'fr';

// Initialize i18n
function initI18n() {
    // Get language from URL or localStorage
    const urlParams = new URLSearchParams(window.location.search);
    const urlLang = urlParams.get('lang');
    const savedLang = localStorage.getItem('preferredLanguage');

    if (urlLang && translations[urlLang]) {
        currentLanguage = urlLang;
    } else if (savedLang && translations[savedLang]) {
        currentLanguage = savedLang;
    } else {
        const browserLang = navigator.language.split('-')[0];
        if (translations[browserLang]) {
            currentLanguage = browserLang;
        }
    }

    window.currentLanguage = currentLanguage; // Expose globally

    // Set language selector
    const languageSelect = document.getElementById('language-select');
    if (languageSelect) {
        languageSelect.value = currentLanguage;
        languageSelect.addEventListener('change', (e) => {
            changeLanguage(e.target.value);
        });
    }

    // Apply translations
    updateContent(currentLanguage);
}

// Change language
function changeLanguage(lang) {
    if (!translations[lang]) return;

    currentLanguage = lang;
    window.currentLanguage = lang; // Expose globally

    // Update URL
    const url = new URL(window.location);
    url.searchParams.set('lang', lang);
    window.history.pushState({}, '', url);

    // Save preference
    localStorage.setItem('preferredLanguage', lang);

    // Update content
    updateContent(lang);

    // Dispatch event for other scripts (like content-loader.js)
    window.dispatchEvent(new CustomEvent('languageChanged', { detail: { language: lang } }));
}

// Update all translatable content
function updateContent(lang) {
    const elements = document.querySelectorAll('[data-i18n]');

    elements.forEach(element => {
        const key = element.getAttribute('data-i18n');
        const translation = translations[lang][key];

        if (translation) {
            // Check if element is an input placeholder
            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                element.placeholder = translation;
            } else {
                element.textContent = translation;
            }
        }
    });

    // Update HTML lang attribute
    document.documentElement.lang = lang;

    // Update meta description if exists
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc && lang === 'en') {
        metaDesc.content = "Le Gamin de Poissy - Authentic French restaurant in Poissy. Generous homemade cuisine with fresh local products.";
    }
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initI18n);
} else {
    initI18n();
}
