<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="fr" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Le Gamin de Poissy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 3px; }
    </style>
</head>
<body class="bg-zinc-950 text-white">
    <div id="app">
        <!-- Setup Screen -->
        <div id="setup-screen" class="screen hidden">
            <div class="min-h-screen flex items-center justify-center p-8 bg-gradient-to-br from-purple-600 to-purple-900">
                <div class="bg-zinc-900 p-8 rounded-2xl shadow-2xl max-w-md w-full border border-zinc-800">
                    <h1 class="text-2xl font-bold text-center mb-2">🔐 Admin Setup</h1>
                    <p class="text-center text-zinc-400 mb-8">Create your admin password to get started</p>
                    <form id="setup-form">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-zinc-300 mb-2">Password</label>
                            <input type="password" id="setup-password" required minlength="8" 
                                   placeholder="Minimum 8 characters"
                                   class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-zinc-300 mb-2">Confirm Password</label>
                            <input type="password" id="setup-confirm" required minlength="8" 
                                   placeholder="Re-enter password"
                                   class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                        </div>
                        <div id="setup-error" class="hidden text-red-400 text-sm mb-4 p-3 bg-red-500/10 border-l-4 border-red-500 rounded"></div>
                        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white font-semibold py-3 rounded-lg transition-all duration-150 hover:-translate-y-0.5">
                            Create Admin Account
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Login Screen -->
        <div id="login-screen" class="screen hidden">
            <div class="min-h-screen flex items-center justify-center p-8 bg-gradient-to-br from-purple-600 to-purple-900">
                <div class="bg-zinc-900 p-8 rounded-2xl shadow-2xl max-w-md w-full border border-zinc-800">
                    <h1 class="text-2xl font-bold text-center mb-2">🔐 Admin Login</h1>
                    <p class="text-center text-zinc-400 mb-8">Le Gamin de Poissy</p>
                    <form id="login-form">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-zinc-300 mb-2">Password</label>
                            <input type="password" id="login-password" required 
                                   placeholder="Enter your password"
                                   class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                        </div>
                        <div id="login-error" class="hidden text-red-400 text-sm mb-4 p-3 bg-red-500/10 border-l-4 border-red-500 rounded"></div>
                        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white font-semibold py-3 rounded-lg transition-all duration-150 hover:-translate-y-0.5">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Dashboard Screen -->
        <div id="dashboard-screen" class="screen hidden flex min-h-screen">
            <!-- Sidebar -->
            <aside class="w-60 bg-zinc-900 border-r border-zinc-800 fixed left-0 top-0 bottom-0 overflow-y-auto flex flex-col">
                <div class="p-6 border-b border-zinc-800">
                    <div class="text-base font-bold flex items-center gap-2">
                        🍽️ Le Gamin de Poissy
                    </div>
                </div>
                <nav class="p-3 flex-1">
                    <a href="#about" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        📝 About Section
                    </a>
                    <a href="#menu" class="sidebar-nav-item active flex items-center gap-3 px-4 py-2.5 text-sm font-medium bg-zinc-800 text-primary-500 rounded-lg transition-all cursor-pointer mb-1">
                        🍽️ Menu Management
                    </a>
                    <a href="#hours" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        ⏰ Opening Hours
                    </a>
                    <a href="#contact" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        📞 Contact Info
                    </a>
                </nav>
                <div class="p-6 border-t border-zinc-800">
                    <button id="logout-btn-sidebar" class="w-full bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-2.5 rounded-lg transition-all text-sm">
                        🚪 Logout
                    </button>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="ml-60 flex-1 flex flex-col min-h-screen">
                <header class="bg-zinc-900 border-b border-zinc-800 px-8 py-4 sticky top-0 z-50">
                    <div class="flex justify-between items-center max-w-6xl">
                        <h1 class="text-lg font-semibold">Dashboard</h1>
                        <button id="save-all-btn" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-4 py-2 rounded-lg transition-all text-sm hover:-translate-y-0.5">
                            💾 Save All Changes
                        </button>
                    </div>
                </header>

                <main class="p-8 flex-1 bg-zinc-950">
                    <div class="max-w-6xl">
                        
                        <!-- About Section -->
                        <section id="about" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800">📝 About Section</h2>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Title</label>
                                <input type="text" id="about-title" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Description (Paragraph 1)</label>
                                <textarea id="about-desc1" rows="4" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"></textarea>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Description (Paragraph 2)</label>
                                <textarea id="about-desc2" rows="4" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"></textarea>
                            </div>
                        </section>

                        <!-- Menu Sections -->
                        <section id="menu" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800">🍽️ Menu Management</h2>
                            
                            <!-- Specials -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Formules & Menus</h3>
                                    <button onclick="addMenuItem('specials')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-specials" class="space-y-3"></div>
                            </div>

                            <!-- Starters -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Entrées</h3>
                                    <button onclick="addMenuItem('starters')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-starters" class="space-y-3"></div>
                            </div>

                            <!-- Mains - Viandes -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Plats - Viandes</h3>
                                    <button onclick="addMenuItem('mains-viandes')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-mains-viandes" class="space-y-3"></div>
                            </div>

                            <!-- Mains - Burgers -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Plats - Burgers</h3>
                                    <button onclick="addMenuItem('mains-burgers')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-mains-burgers" class="space-y-3"></div>
                            </div>

                            <!-- Mains - Végétarien -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Plats - Végétarien</h3>
                                    <button onclick="addMenuItem('mains-vegetarien')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-mains-vegetarien" class="space-y-3"></div>
                            </div>

                            <!-- Salads -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Salades</h3>
                                    <button onclick="addMenuItem('salads')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-salads" class="space-y-3"></div>
                            </div>

                            <!-- Tartares -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Tartares</h3>
                                    <button onclick="addMenuItem('tartares')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-tartares" class="space-y-3"></div>
                            </div>

                            <!-- Fish -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Poissons</h3>
                                    <button onclick="addMenuItem('fish')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-fish" class="space-y-3"></div>
                            </div>

                            <!-- Desserts -->
                            <div class="mb-6 p-6 bg-zinc-950 rounded-lg border border-zinc-800">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-base font-semibold">Desserts</h3>
                                    <button onclick="addMenuItem('desserts')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-3 py-1.5 rounded-lg transition-all text-sm">
                                        + Add Item
                                    </button>
                                </div>
                                <div id="menu-desserts" class="space-y-3"></div>
                            </div>
                        </section>

                        <!-- Opening Hours -->
                        <section id="hours" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800">⏰ Opening Hours</h2>
                            <div id="hours-container" class="space-y-3"></div>
                        </section>

                        <!-- Contact -->
                        <section id="contact" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800">📞 Contact Information</h2>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Street Address</label>
                                    <input type="text" id="contact-street" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Additional Info</label>
                                    <input type="text" id="contact-additional" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">City</label>
                                    <input type="text" id="contact-city" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Country</label>
                                    <input type="text" id="contact-country" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Main Phone</label>
                                    <input type="tel" id="contact-phone-main" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Mobile Phone</label>
                                    <input type="tel" id="contact-phone-mobile" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Email</label>
                                <input type="email" id="contact-email" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                            </div>
                        </section>

                        <!-- Save Button (Bottom) -->
                        <div class="text-center py-8">
                            <button id="save-all-btn-bottom" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-8 py-3 rounded-lg transition-all hover:-translate-y-0.5">
                                💾 Save All Changes
                            </button>
                        </div>

                    </div>
                </main>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div id="loading-overlay" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-[9999]">
            <div class="w-12 h-12 border-4 border-zinc-700 border-t-primary-500 rounded-full animate-spin"></div>
        </div>

        <!-- Success Message -->
        <div id="success-message" class="hidden fixed top-6 right-6 bg-emerald-500 text-white px-6 py-4 rounded-lg shadow-2xl z-[10000] font-medium text-sm"></div>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>
