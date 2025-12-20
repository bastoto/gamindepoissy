// ===================================
// MAIN JAVASCRIPT
// ===================================

document.addEventListener('DOMContentLoaded', function () {
    // Initialize all features
    initMobileMenu();
    initSmoothScroll();
    initScrollAnimations();
    initOpeningHours();
    initHeaderScroll();
});

// ===================================
// MOBILE MENU TOGGLE
// ===================================
function initMobileMenu() {
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    const navLinks = document.querySelectorAll('.nav__link');

    if (navToggle) {
        navToggle.addEventListener('click', () => {
            // Toggle visibility for Tailwind (hidden class)
            if (navMenu.classList.contains('hidden')) {
                navMenu.classList.remove('hidden');
                navMenu.classList.add('flex');
            } else {
                navMenu.classList.add('hidden');
                navMenu.classList.remove('flex');
            }
            navToggle.classList.toggle('active');
        });
    }

    // Close menu when clicking on a link
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) { // Only on mobile
                navMenu.classList.add('hidden');
                navMenu.classList.remove('flex');
                navToggle.classList.remove('active');
            }
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        if (window.innerWidth < 768) { // Only on mobile
            if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
                navMenu.classList.add('hidden');
                navMenu.classList.remove('flex');
                navToggle.classList.remove('active');
            }
        }
    });
}

// ===================================
// SMOOTH SCROLL
// ===================================
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                const headerOffset = 80;
                const elementPosition = targetSection.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ===================================
// SCROLL ANIMATIONS
// ===================================
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Observe all fade-in elements
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach(el => observer.observe(el));

    // Observe menu items for stagger effect
    const menuItems = document.querySelectorAll('.menu__item');
    menuItems.forEach(el => observer.observe(el));
}

// ===================================
// OPENING HOURS & STATUS
// ===================================
function initOpeningHours() {
    const now = new Date();
    const currentDay = now.getDay(); // 0 = Sunday, 1 = Monday, etc.
    const currentHour = now.getHours();
    const currentMinute = now.getMinutes();
    const currentTime = currentHour * 60 + currentMinute;

    // Highlight current day
    const dayRows = document.querySelectorAll('.hours__row');
    dayRows.forEach(row => {
        const dayValue = parseInt(row.getAttribute('data-day'));
        if (dayValue === currentDay) {
            row.classList.add('current-day');
        }
    });

    // Determine if restaurant is open
    const statusText = document.getElementById('status-text');
    if (statusText) {
        let isOpen = false;

        // Opening hours logic
        const schedule = {
            0: { open: 10 * 60, close: 16 * 60 }, // Sunday: 10:00 - 16:00
            1: null, // Monday: Closed
            2: { open: 9 * 60, close: 23 * 60 + 30 }, // Tuesday: 09:00 - 23:30
            3: { open: 9 * 60, close: 23 * 60 + 30 }, // Wednesday: 09:00 - 23:30
            4: { open: 9 * 60, close: 24 * 60 }, // Thursday: 09:00 - 00:00
            5: { open: 9 * 60, close: 24 * 60 }, // Friday: 09:00 - 00:00
            6: { open: 9 * 60, close: 24 * 60 }  // Saturday: 09:00 - 00:00
        };

        const todaySchedule = schedule[currentDay];

        if (todaySchedule && currentTime >= todaySchedule.open && currentTime <= todaySchedule.close) {
            isOpen = true;
        }

        if (isOpen) {
            statusText.textContent = '🟢 Actuellement ouvert';
            statusText.classList.add('open');
            statusText.classList.remove('closed');
        } else {
            statusText.textContent = '🔴 Actuellement fermé';
            statusText.classList.add('closed');
            statusText.classList.remove('open');
        }
    }
}

// ===================================
// HEADER SCROLL BEHAVIOR
// ===================================
function initHeaderScroll() {
    const header = document.getElementById('header');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        // Add background when scrolled
        if (currentScroll > 100) {
            header.style.background = 'rgba(26, 26, 26, 0.98)';
            header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.3)';
        } else {
            header.style.background = 'rgba(26, 26, 26, 0.95)';
            header.style.boxShadow = 'none';
        }

        // Hide header on scroll down, show on scroll up
        if (currentScroll > lastScroll && currentScroll > 500) {
            header.classList.add('hidden');
        } else {
            header.classList.remove('hidden');
        }

        lastScroll = currentScroll;
    });
}

// ===================================
// UTILITY FUNCTIONS
// ===================================

// Check if element is in viewport
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

// Debounce function for performance
function debounce(func, wait = 20, immediate = true) {
    let timeout;
    return function () {
        const context = this;
        const args = arguments;
        const later = function () {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}

// ===================================
// LEGAL POPUP FUNCTIONS
// ===================================

// Open legal content popup
function openLegalPopup(type) {
    const modal = document.getElementById('legal-modal');
    const titleEl = document.getElementById('legal-modal-title');
    const contentEl = document.getElementById('legal-modal-content');

    if (!modal || !titleEl || !contentEl) return;

    // Map type to content.json keys
    const typeMap = {
        'privacy': { key: 'privacy', titleFr: 'Protection des données' },
        'terms': { key: 'terms', titleFr: 'Mentions légales' },
        'cookies': { key: 'cookies', titleFr: 'Options de confidentialité' }
    };

    const config = typeMap[type];
    if (!config) return;

    // Get content from cached menu content (legal section)
    if (window.menuContent && window.menuContent.legal) {
        const legal = window.menuContent.legal;
        const item = legal[config.key];

        if (item) {
            // Get localized title
            titleEl.textContent = getLocalizedContent(item, 'title') || config.titleFr;
            // Get localized content
            contentEl.innerHTML = getLocalizedContent(item, 'content') || '';
        } else {
            titleEl.textContent = config.titleFr;
            contentEl.innerHTML = '<p>Contenu en cours de chargement...</p>';
        }
    } else {
        titleEl.textContent = config.titleFr;
        contentEl.innerHTML = '<p>Contenu en cours de chargement...</p>';
    }

    // Show modal
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100');
    document.body.style.overflow = 'hidden';
}

// Close legal popup
function closeLegalPopup() {
    const modal = document.getElementById('legal-modal');
    if (!modal) return;

    modal.classList.add('opacity-0', 'pointer-events-none');
    modal.classList.remove('opacity-100');
    document.body.style.overflow = '';
}

// Close on escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeLegalPopup();
    }
});

// Close on overlay click
document.addEventListener('click', (e) => {
    const modal = document.getElementById('legal-modal');
    if (modal && e.target === modal) {
        closeLegalPopup();
    }
});
