<?php
require_once 'auth.php';

// If logged in, show dashboard
// If setup not complete, show setup
// Otherwise, show login
?>
<!DOCTYPE html>
<html lang="fr">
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
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="dark bg-zinc-950 text-white">
    <div id="app">
        <!-- Setup Screen -->
        <div id="setup-screen" class="screen" style="display: none;">
            <div class="auth-container">
                <div class="auth-card">
                    <h1>🔐 Admin Setup</h1>
                    <p>Create your admin password to get started</p>
                    <form id="setup-form">
                        <div class="form-group">
                            <input type="password" id="setup-password" class="form-control" required minlength="8" 
                                   placeholder=" ">
                            <label for="setup-password">Password</label>
                        </div>
                        <div class="form-group">
                            <input type="password" id="setup-confirm" class="form-control" required minlength="8" 
                                   placeholder=" ">
                            <label for="setup-confirm">Confirm Password</label>
                        </div>
                        <div id="setup-error" class="error-message"></div>
                        <button type="submit" class="btn btn-primary">Create Admin Account</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Login Screen -->
        <div id="login-screen" class="screen" style="display: none;">
            <div class="auth-container">
                <div class="auth-card">
                    <h1>🔐 Admin Login</h1>
                    <p>Le Gamin de Poissy</p>
                    <form id="login-form">
                        <div class="form-group">
                            <input type="password" id="login-password" class="form-control" required 
                                   placeholder=" ">
                            <label for="login-password">Password</label>
                        </div>
                        <div id="login-error" class="error-message"></div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Dashboard Screen -->
        <div id="dashboard-screen" class="screen" style="display: none;">
            <!-- Sidebar -->
            <aside class="admin-sidebar">
                <div class="admin-sidebar__header">
                    <div class="admin-sidebar__logo">
                        🍽️ Le Gamin de Poissy
                    </div>
                </div>
                <nav class="admin-sidebar__nav">
                    <a href="#about" class="sidebar-nav-item" data-section="about">
                        📝 About Section
                    </a>
                    <a href="#menu" class="sidebar-nav-item active" data-section="menu">
                        🍽️ Menu Management
                    </a>
                    <a href="#hours" class="sidebar-nav-item" data-section="hours">
                        ⏰ Opening Hours
                    </a>
                    <a href="#contact" class="sidebar-nav-item" data-section="contact">
                        📞 Contact Info
                    </a>
                </nav>
                <div class="admin-sidebar__footer">
                    <button id="logout-btn-sidebar" class="btn btn-secondary" style="width: 100%;">🚪 Logout</button>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="admin-content">
                <header class="admin-header">
                    <div class="admin-header__content">
                        <h1>Dashboard</h1>
                        <div class="admin-header__actions">
                            <button id="save-all-btn" class="btn btn-success">💾 Save All Changes</button>
                        </div>
                    </div>
                </header>

            <main class="admin-main">
                <div class="admin-container">
                    
                    <!-- About Section -->
                    <section class="admin-section">
                        <h2 class="section-title">📝 About Section</h2>
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" id="about-title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Description (Paragraph 1)</label>
                            <textarea id="about-desc1" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Description (Paragraph 2)</label>
                            <textarea id="about-desc2" class="form-control" rows="4"></textarea>
                        </div>
                    </section>

                    <!-- Menu Sections -->
                    <section class="admin-section">
                        <h2 class="section-title">🍽️ Menu Management</h2>
                        
                        <!-- Specials -->
                        <div class="menu-category">
                            <h3>Formules & Menus</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('specials')">+ Add Item</button>
                            <div id="menu-specials" class="menu-items"></div>
                        </div>

                        <!-- Starters -->
                        <div class="menu-category">
                            <h3>Entrées</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('starters')">+ Add Item</button>
                            <div id="menu-starters" class="menu-items"></div>
                        </div>

                        <!-- Mains - Viandes -->
                        <div class="menu-category">
                            <h3>Plats - Viandes</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('mains-viandes')">+ Add Item</button>
                            <div id="menu-mains-viandes" class="menu-items"></div>
                        </div>

                        <!-- Mains - Burgers -->
                        <div class="menu-category">
                            <h3>Plats - Burgers</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('mains-burgers')">+ Add Item</button>
                            <div id="menu-mains-burgers" class="menu-items"></div>
                        </div>

                        <!-- Mains - Végétarien -->
                        <div class="menu-category">
                            <h3>Plats - Végétarien</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('mains-vegetarien')">+ Add Item</button>
                            <div id="menu-mains-vegetarien" class="menu-items"></div>
                        </div>

                        <!-- Salads -->
                        <div class="menu-category">
                            <h3>Salades</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('salads')">+ Add Item</button>
                            <div id="menu-salads" class="menu-items"></div>
                        </div>

                        <!-- Tartares -->
                        <div class="menu-category">
                            <h3>Tartares</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('tartares')">+ Add Item</button>
                            <div id="menu-tartares" class="menu-items"></div>
                        </div>

                        <!-- Fish -->
                        <div class="menu-category">
                            <h3>Poissons</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('fish')">+ Add Item</button>
                            <div id="menu-fish" class="menu-items"></div>
                        </div>

                        <!-- Desserts -->
                        <div class="menu-category">
                            <h3>Desserts</h3>
                            <button class="btn btn-small btn-add" onclick="addMenuItem('desserts')">+ Add Item</button>
                            <div id="menu-desserts" class="menu-items"></div>
                        </div>
                    </section>

                    <!-- Opening Hours -->
                    <section class="admin-section">
                        <h2 class="section-title">⏰ Opening Hours</h2>
                        <div id="hours-container"></div>
                    </section>

                    <!-- Contact -->
                    <section class="admin-section">
                        <h2 class="section-title">📞 Contact Information</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Street Address</label>
                                <input type="text" id="contact-street" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Additional Info</label>
                                <input type="text" id="contact-additional" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" id="contact-city" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Country</label>
                                <input type="text" id="contact-country" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Main Phone</label>
                                <input type="tel" id="contact-phone-main" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Mobile Phone</label>
                                <input type="tel" id="contact-phone-mobile" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="contact-email" class="form-control">
                        </div>
                    </section>

                    <!-- Save Button (Bottom) -->
                    <div class="admin-footer">
                        <button id="save-all-btn-bottom" class="btn btn-success btn-large">💾 Save All Changes</button>
                    </div>

                </div>
            </main>
            </div><!-- .admin-content -->
        </div><!-- #dashboard-screen -->

        <!-- Loading Overlay -->
        <div id="loading-overlay" style="display: none;">
            <div class="spinner"></div>
        </div>

        <!-- Success Message -->
        <div id="success-message" class="toast" style="display: none;"></div>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>
