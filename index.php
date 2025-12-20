<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Le Gamin de Poissy - Restaurant français authentique à Poissy. Cuisine généreuse faite maison avec des produits frais du terroir.">
    <meta name="keywords" content="restaurant, Poissy, cuisine française, fait maison, terroir">

    <!-- Open Graph -->
    <meta property="og:title" content="Le Gamin de Poissy - Restaurant Français">
    <meta property="og:description" content="Cuisine française généreuse et authentique au cœur de Poissy">
    <meta property="og:type" content="restaurant">
    <meta property="og:url" content="https://le-gamin-de-poissy.fr">

    <title>Le Gamin de Poissy - Restaurant Français à Poissy</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600&family=Cormorant+Garamond:wght@400;600&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="css/animations.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/reservation-modal.css?v=<?php echo time(); ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        accent: {
                            DEFAULT: '#d4af37',
                            hover: '#f0c75e',
                        },
                        dark: {
                            primary: '#1a1a1a',
                            secondary: '#2a2a2a',
                            tertiary: '#3a3a3a',
                        }
                    },
                    fontFamily: {
                        heading: ['Playfair Display', 'serif'],
                        body: ['Inter', 'sans-serif'],
                        accent: ['Cormorant Garamond', 'serif'],
                    },
                }
            }
        }
    </script>

    <!-- Custom styles for menu grid (applied to dynamic content) -->
    <style>
        .menu__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        @media (max-width: 1024px) {
            .menu__grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .menu__grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .menu__grid { grid-template-columns: 1fr; }
        }
        .menu__item {
            aspect-ratio: 1 / 1;
            background-color: #27272a;
            position: relative;
        }
        .menu__item img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .menu__category {
            margin-bottom: 3rem;
        }
        .menu__category-title {
            color: #d4af37;
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .menu__subcategory {
            color: #d4af37;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            margin: 1.5rem 0 1rem;
            padding-left: 0.5rem;
            border-left: 3px solid #d4af37;
        }
    </style>

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="images/images.jpg">
</head>

<body class="dark">
    <!-- Navigation -->
    <header class="fixed top-0 left-0 w-full bg-zinc-900/95 backdrop-blur-lg z-[1000] border-b border-zinc-800" id="header">
        <nav class="max-w-7xl mx-auto px-8 flex justify-between items-center py-4">
            <div class="flex items-center gap-4">
                <img src="images/images.jpg" alt="Le Gamin de Poissy Logo" class="w-12 h-12 rounded-full object-cover">
                <span class="font-heading text-xl text-accent">Le Gamin de Poissy</span>
            </div>

            <div class="nav__menu flex items-center gap-8" id="nav-menu">
                <ul class="nav__list flex list-none gap-8">
                    <li class="nav__item">
                        <a href="#home" class="nav__link text-white font-medium py-2 relative hover:text-accent transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full" data-i18n="nav.home">Accueil</a>
                    </li>
                    <li class="nav__item">
                        <a href="#about" class="nav__link text-white font-medium py-2 relative hover:text-accent transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full" data-i18n="nav.about">À propos</a>
                    </li>
                    <li class="nav__item">
                        <a href="#menu" class="nav__link text-white font-medium py-2 relative hover:text-accent transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full" data-i18n="nav.menu">Menu</a>
                    </li>
                    <li class="nav__item">
                        <a href="#hours" class="nav__link text-white font-medium py-2 relative hover:text-accent transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full" data-i18n="nav.hours">Horaires</a>
                    </li>
                    <li class="nav__item">
                        <a href="#contact" class="nav__link text-white font-medium py-2 relative hover:text-accent transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full" data-i18n="nav.contact">Contact</a>
                    </li>
                </ul>

                <div class="nav__actions flex items-center gap-4">
                    <select class="language-select bg-zinc-800 text-white border border-zinc-700 px-4 py-2 rounded cursor-pointer text-sm" id="language-select">
                        <option value="fr">🇫🇷 FR</option>
                        <option value="en">🇬🇧 EN</option>
                    </select>
                    <button class="btn btn-primary bg-accent text-zinc-900 px-6 py-2 rounded-lg font-semibold uppercase text-sm tracking-wide hover:bg-accent-hover transition-all duration-300 hover:-translate-y-0.5 reservation-btn" data-i18n="nav.reserve">Réserver</button>
                </div>
            </div>

            <div class="nav__toggle hidden flex-col gap-1.5 cursor-pointer" id="nav-toggle">
                <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex flex-col justify-center items-center bg-cover bg-center bg-fixed overflow-hidden" 
             style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/hero-background.jpg') center/cover no-repeat;" id="home">
        <div class="relative z-10 text-center px-8 max-w-4xl">
            <img src="images/images.jpg" alt="Le Gamin de Poissy" class="w-36 h-36 mx-auto mb-8 rounded-full border-4 border-accent shadow-[0_0_20px_rgba(212,175,55,0.3)] fade-in">
            <h1 class="font-heading text-5xl md:text-6xl lg:text-7xl text-accent mb-4 fade-in" style="text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8), 0 0 20px rgba(0, 0, 0, 0.6);" data-i18n="hero.title">Le Gamin de Poissy</h1>
            <p class="font-accent text-xl md:text-2xl text-white mb-12 font-medium fade-in" style="text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.9), 0 0 15px rgba(0, 0, 0, 0.7);" data-i18n="hero.subtitle">Cuisine française généreuse et authentique</p>
            <div class="flex gap-4 justify-center flex-wrap fade-in">
                <a href="#menu" class="bg-accent text-zinc-900 px-8 py-4 rounded-lg font-semibold uppercase text-sm tracking-wide hover:bg-accent-hover transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.3)]" data-i18n="hero.viewMenu">Voir le menu</a>
                <button class="bg-transparent text-accent border-2 border-accent px-8 py-4 rounded-lg font-semibold uppercase text-sm tracking-wide hover:bg-accent hover:text-zinc-900 transition-all duration-300 hover:-translate-y-1 reservation-btn" data-i18n="hero.reserve">Réserver une table</button>
            </div>
        </div>
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-center text-zinc-400 text-sm animate-bounce">
            <span data-i18n="hero.scroll">Défiler</span>
            <svg class="w-5 h-5 mx-auto mt-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-24 bg-zinc-800" id="about">
        <div class="max-w-7xl mx-auto px-8">
            <h2 class="text-center mb-16 text-accent font-heading text-4xl md:text-5xl relative fade-in after:content-[''] after:block after:w-20 after:h-1 after:bg-accent after:mx-auto after:mt-4" data-i18n="about.title">À propos de nous</h2>
            <div class="grid gap-16">
                <div class="max-w-4xl mx-auto text-center fade-in">
                    <p class="text-lg leading-relaxed text-zinc-300 mb-6" data-i18n="about.description">
                        Le Gamin de Poissy est bien plus qu'un restaurant : c'est un lieu de vie où se mêlent
                        gourmandise,
                        convivialité et authenticité. Niché au cœur de Poissy, notre établissement vous invite à
                        partager
                        un moment chaleureux autour d'une cuisine française généreuse, faite maison et inspirée des
                        saveurs du terroir.
                    </p>
                    <p class="text-lg leading-relaxed text-zinc-300" data-i18n="about.description2">
                        Que ce soit pour un déjeuner entre collègues, un dîner en famille ou une soirée entre amis,
                        nous mettons un point d'honneur à vous accueillir comme à la maison. Dans une ambiance à la fois
                        élégante et décontractée, chaque plat raconte une histoire : celle des produits frais
                        soigneusement
                        sélectionnés et des recettes préparées avec passion.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mt-8 fade-in">
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.terrace">Terrasse</h3>
                    </div>
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.ac">Climatisation</h3>
                    </div>
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.takeaway">À emporter</h3>
                    </div>
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.wifi">Wi-Fi</h3>
                    </div>
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.pets">Animaux acceptés</h3>
                    </div>
                    <div class="text-center p-6 bg-zinc-900 rounded-lg transition-transform duration-300 hover:-translate-y-2">
                        <svg class="w-12 h-12 mx-auto mb-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <h3 class="text-base text-white font-medium" data-i18n="features.accessible">Accessible PMR</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-24 bg-zinc-900" id="menu">
        <div class="max-w-7xl mx-auto px-8">
            <h2 class="text-center mb-16 text-accent font-heading text-4xl md:text-5xl relative fade-in after:content-[''] after:block after:w-20 after:h-1 after:bg-accent after:mx-auto after:mt-4" data-i18n="menu.title">Notre Menu</h2>

            <!-- Special Offers -->
            <div class="mb-16 fade-in">
                <h3 class="text-accent text-2xl md:text-3xl font-heading mb-8 text-center" data-i18n="menu.specials">Formules & Menus</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="menu__item bg-zinc-800 p-6 rounded-lg border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent">
                        <div class="flex flex-col gap-2 mb-4">
                            <h4 class="font-accent text-white text-xl font-semibold" data-i18n="menu.formule.name">Formule du Gamin</h4>
                            <span class="text-accent font-bold text-lg">19,50€</span>
                        </div>
                        <p class="text-zinc-300 text-sm mb-3 leading-relaxed" data-i18n="menu.formule.desc">
                            Plat formule + Tarte du jour + Café bio
                        </p>
                        <span class="inline-block text-xs text-accent italic mt-2 px-3 py-1 bg-accent/15 rounded" data-i18n="menu.formule.time">Mar-Ven, 12h-14h</span>
                    </div>

                    <div class="menu__item bg-zinc-800 p-6 rounded-lg border border-zinc-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-accent">
                        <div class="flex flex-col gap-2 mb-4">
                            <h4 class="font-accent text-white text-xl font-semibold" data-i18n="menu.kids.name">Menu Enfant</h4>
                            <span class="text-accent font-bold text-lg">12,00€</span>
                        </div>
                        <p class="text-zinc-300 text-sm leading-relaxed" data-i18n="menu.kids.desc">
                            Jus de fruit + Plat au choix + Glace artisanale
                        </p>
                    </div>

                    <div class="menu__item menu__item--highlight bg-gradient-to-br from-zinc-800 to-accent/10 p-6 rounded-lg border-2 border-accent transition-all duration-300 hover:-translate-y-1 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
                        <div class="flex flex-col gap-2 mb-4">
                            <h4 class="font-accent text-white text-xl font-semibold" data-i18n="menu.happy.name">Happy Hour</h4>
                            <span class="text-accent font-bold text-lg">5,50€</span>
                        </div>
                        <p class="text-zinc-300 text-sm mb-3 leading-relaxed" data-i18n="menu.happy.desc">
                            Bière Sirius ou Cocktail "Le Gamin"
                        </p>
                        <span class="inline-block text-xs text-accent italic mt-2 px-3 py-1 bg-accent/15 rounded" data-i18n="menu.happy.time">Mar-Ven, 16h-19h</span>
                    </div>
                </div>
            </div>

            <!-- Starters -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.starters">Entrées</h3>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Œufs Mimosa Bio</h4>
                            <span class="menu__item-price">6,80€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Falafels Maison</h4>
                            <span class="menu__item-price">8,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Briques de Chèvre</h4>
                            <span class="menu__item-price">9,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Accras de Morue</h4>
                            <span class="menu__item-price">9,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Planche de Charcuterie</h4>
                            <span class="menu__item-price">12,00€</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Courses -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.mains">Plats</h3>

                <h4 class="menu__subcategory">Viandes</h4>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Confit de Canard</h4>
                            <span class="menu__item-price">19,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Magret de Canard</h4>
                            <span class="menu__item-price">19,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Andouillette</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Faux-Filet</h4>
                            <span class="menu__item-price">19,50€</span>
                        </div>
                    </div>
                </div>

                <h4 class="menu__subcategory">Burgers</h4>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Buns Classique</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Burger BBQ</h4>
                            <span class="menu__item-price">18,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Burger Poulet</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                    </div>
                </div>

                <h4 class="menu__subcategory">Végétarien</h4>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Lasagnes Veggie</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Ravioles du Dauphiné</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Salads -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.salads">Salades</h3>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Salade César</h4>
                            <span class="menu__item-price">16,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Salade du Berger</h4>
                            <span class="menu__item-price">17,50€</span>
                        </div>
                        <p class="menu__item-description">Chèvre chaud</p>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Salade Farfalle</h4>
                            <span class="menu__item-price">18,00€</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tartares -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.tartares">Tartares</h3>
                <p class="menu__category-subtitle">Coupés au couteau</p>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Tartare Traditionnel</h4>
                            <span class="menu__item-price">18,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Tartare Italien</h4>
                            <span class="menu__item-price">19,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Tartare Thaï</h4>
                            <span class="menu__item-price">19,50€</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fish -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.fish">Poissons</h3>
                <div class="menu__grid">
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Bar Frais</h4>
                            <span class="menu__item-price">22,50€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Tartare de Daurade</h4>
                            <span class="menu__item-price">21,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Pavé de Saumon</h4>
                            <span class="menu__item-price">21,00€</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desserts -->
            <div class="menu__category fade-in">
                <h3 class="menu__category-title" data-i18n="menu.desserts">Desserts</h3>
                <div class="menu__grid">
                    <div class="menu__item menu__item--highlight">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Tiramisu "Légendaire"</h4>
                            <span class="menu__item-price">9,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Brioche Perdue</h4>
                            <span class="menu__item-price">9,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Cheesecake</h4>
                            <span class="menu__item-price">9,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Moelleux au Chocolat</h4>
                            <span class="menu__item-price">9,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Café Gourmand</h4>
                            <span class="menu__item-price">11,00€</span>
                        </div>
                    </div>
                    <div class="menu__item">
                        <div class="menu__item-header">
                            <h4 class="menu__item-name">Champagne Gourmand</h4>
                            <span class="menu__item-price">16,00€</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Opening Hours -->
    <section class="py-24 bg-zinc-800" id="hours">
        <div class="max-w-7xl mx-auto px-8">
            <h2 class="text-center mb-16 text-accent font-heading text-4xl md:text-5xl relative fade-in after:content-[''] after:block after:w-20 after:h-1 after:bg-accent after:mx-auto after:mt-4" data-i18n="hours.title">Horaires d'ouverture</h2>
            <div class="max-w-2xl mx-auto fade-in">
                <div class="bg-zinc-900 rounded-lg overflow-hidden">
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="1">
                        <span class="font-semibold text-white" data-i18n="hours.monday">Lundi</span>
                        <span class="text-zinc-400" data-i18n="hours.closed">Fermé</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="2">
                        <span class="font-semibold text-white" data-i18n="hours.tuesday">Mardi</span>
                        <span class="text-zinc-400">09:00 - 23:30</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="3">
                        <span class="font-semibold text-white" data-i18n="hours.wednesday">Mercredi</span>
                        <span class="text-zinc-400">09:00 - 23:30</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="4">
                        <span class="font-semibold text-white" data-i18n="hours.thursday">Jeudi</span>
                        <span class="text-zinc-400">09:00 - 00:00</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="5">
                        <span class="font-semibold text-white" data-i18n="hours.friday">Vendredi</span>
                        <span class="text-zinc-400">09:00 - 00:00</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 border-b border-zinc-800 hover:bg-zinc-800 transition-colors duration-200" data-day="6">
                        <span class="font-semibold text-white" data-i18n="hours.saturday">Samedi</span>
                        <span class="text-zinc-400">09:00 - 00:00</span>
                    </div>
                    <div class="hours__row flex justify-between px-8 py-4 hover:bg-zinc-800 transition-colors duration-200" data-day="0">
                        <span class="font-semibold text-white" data-i18n="hours.sunday">Dimanche</span>
                        <span class="text-zinc-400">10:00 - 16:00</span>
                    </div>
                </div>
                <div class="text-center mt-8 px-4 py-4 bg-zinc-900 rounded-lg">
                    <span class="hours__status-text text-lg font-semibold" id="status-text">Actuellement fermé</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-24 bg-zinc-900" id="contact">
        <div class="max-w-7xl mx-auto px-8">
            <h2 class="text-center mb-16 text-accent font-heading text-4xl md:text-5xl relative fade-in after:content-[''] after:block after:w-20 after:h-1 after:bg-accent after:mx-auto after:mt-4" data-i18n="contact.title">Nous contacter</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div class="flex flex-col gap-8 fade-in">
                    <div class="flex gap-4 p-8 bg-zinc-800 rounded-lg">
                        <svg class="w-8 h-8 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <h3 class="text-accent text-lg mb-2 font-semibold" data-i18n="contact.address">Adresse</h3>
                            <p class="text-zinc-300 mb-1">18 Rue du 8 Mai 1945</p>
                            <p class="text-zinc-300 mb-1">En face de la Mairie, Place de la République</p>
                            <p class="text-zinc-300">78300 POISSY, France</p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-8 bg-zinc-800 rounded-lg">
                        <svg class="w-8 h-8 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <h3 class="text-accent text-lg mb-2 font-semibold" data-i18n="contact.phone">Téléphone</h3>
                            <p class="mb-1"><a href="tel:+33139195903" class="text-zinc-300 hover:text-accent transition-colors">+33 1 39 19 59 03</a></p>
                            <p><a href="tel:+33661425422" class="text-zinc-300 hover:text-accent transition-colors">+33 6 61 42 54 22</a></p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-8 bg-zinc-800 rounded-lg">
                        <svg class="w-8 h-8 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <h3 class="text-accent text-lg mb-2 font-semibold" data-i18n="contact.email">Email</h3>
                            <p><a href="mailto:contactlegamindepoissy@gmail.com" class="text-zinc-300 hover:text-accent transition-colors">contactlegamindepoissy@gmail.com</a></p>
                        </div>
                    </div>

                    <div class="flex gap-4 flex-wrap">
                        <a href="tel:+33139195903" class="bg-accent text-zinc-900 px-8 py-4 rounded-lg font-semibold uppercase text-sm tracking-wide hover:bg-accent-hover transition-all duration-300 hover:-translate-y-1" data-i18n="contact.call">Appeler maintenant</a>
                        <button class="bg-transparent text-accent border-2 border-accent px-8 py-4 rounded-lg font-semibold uppercase text-sm tracking-wide hover:bg-accent hover:text-zinc-900 transition-all duration-300 hover:-translate-y-1 reservation-btn" data-i18n="contact.reserve">Réserver une table</button>
                    </div>
                </div>

                <div class="contact__map rounded-lg overflow-hidden shadow-lg fade-in">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2619.8!2d2.0439495!3d48.92789750000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDjCsDU1JzQwLjQiTiAywrAwMiczOC4yIkU!5e0!3m2!1sfr!2sfr!4v1234567890"
                        width="100%" height="100%" style="border:0; min-height: 400px;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-zinc-800 py-16 border-t border-zinc-700">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 mb-16">
                <div>
                    <h3 class="text-accent text-xl font-heading mb-4">Le Gamin de Poissy</h3>
                    <p class="text-zinc-400 text-sm mb-2">Restaurant français authentique</p>
                    <p class="text-zinc-400 text-sm">Cuisine généreuse et faite maison</p>
                </div>

                <div>
                    <h3 class="text-accent text-xl font-heading mb-4" data-i18n="footer.links">Liens utiles</h3>
                    <ul class="space-y-2">
                        <li><a href="#menu" class="text-zinc-400 hover:text-accent transition-colors text-sm" data-i18n="nav.menu">Menu</a></li>
                        <li><a href="#hours" class="text-zinc-400 hover:text-accent transition-colors text-sm" data-i18n="nav.hours">Horaires</a></li>
                        <li><a href="#contact" class="text-zinc-400 hover:text-accent transition-colors text-sm" data-i18n="nav.contact">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-accent text-xl font-heading mb-4" data-i18n="footer.legal">Informations légales</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-zinc-400 hover:text-accent transition-colors text-sm" data-i18n="footer.privacy">Protection des données</a></li>
                        <li><a href="#" class="text-zinc-400 hover:text-accent transition-colors text-sm" data-i18n="footer.terms">Mentions légales</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-zinc-700 pt-8 flex justify-between items-center flex-wrap gap-4">
                <p class="text-zinc-500 text-sm">&copy; 2024 Le Gamin de Poissy. Tous droits réservés.</p>
                <!-- Discreet admin access -->
                <a href="admin/" class="text-zinc-700 hover:text-zinc-500 transition-opacity text-xs" 
                   style="opacity: 0.05;" 
                   onmouseover="this.style.opacity='0.3'" onmouseout="this.style.opacity='0.05'">🔒</a>
            </div>
        </div>
    </footer>

    <!-- Reservation Modal -->
    <div class="reservation-modal" id="reservation-modal">
        <div class="reservation-modal__overlay"></div>
        <div class="reservation-modal__content">
            <button class="reservation-modal__close" id="close-modal">
                <span>&times;</span>
            </button>
            <div class="reservation-modal__header">
                <h2 data-i18n="modal.title">Réserver une table</h2>
            </div>
            <div class="reservation-modal__body">
                <iframe id="reservationWidget"
                    src="https://reservation.dish.co/widget/hydra-88ede1f0-579c-11ee-a000-7bfc336b06dc?&eid=hydra-88ede1f0-579c-11ee-a000-7bfc336b06dc&tagid=hors-hydra-88ede1f0-579c-11ee-a000-7bfc336b06dc&width=100%&height=500&foregroundColor=#575656&backgroundColor=#fff&linkColor=&errorColor=#ffa500&primaryButtonForegroundColor=#fff&primaryButtonBackgroundColor=#ff5722&secondaryButtonForegroundColor=#000&secondaryButtonBackgroundColor=#fff&cookieAcceptanceLevel=2"
                    width="100%" height="600" frameborder="0">
                    <p>Your browser does not support iframes.</p>
                </iframe>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="js/content-loader.js?v=<?php echo time(); ?>"></script>
    <script src="js/main.js?v=<?php echo time(); ?>"></script>
    <script src="js/i18n.js?v=<?php echo time(); ?>"></script>
    <script src="js/reservation.js?v=<?php echo time(); ?>"></script>
    
    <!-- Discreet Admin Access -->
    <script>
        // URL parameter access: ?admin
        if (window.location.search.includes('admin')) {
            window.location.href = 'admin/';
        }
        
        // Keyboard shortcut: Ctrl+Shift+A
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key === 'A') {
                e.preventDefault();
                window.location.href = 'admin/';
            }
        });
    </script>
</body>

</html>