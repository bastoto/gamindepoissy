<?php
require_once 'auth.php';
require_once 'oauth-config.php';
?>
<!DOCTYPE html>
<html lang="fr" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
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
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill WYSIWYG Editor -->
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 3px; }
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 12px 24px;
            background: white;
            color: #1f1f1f;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .google-btn:hover {
            background: #f5f5f5;
            transform: translateY(-1px);
        }
        .google-btn svg {
            width: 20px;
            height: 20px;
        }
        /* Quill Dark Theme Styles */
        .ql-toolbar.ql-snow {
            background: #18181b;
            border-color: #3f3f46 !important;
            border-radius: 8px 8px 0 0;
        }
        .ql-container.ql-snow {
            background: #18181b;
            border-color: #3f3f46 !important;
            border-radius: 0 0 8px 8px;
            min-height: 200px;
            font-size: 14px;
        }
        .ql-editor {
            color: #fff;
            min-height: 200px;
        }
        .ql-editor.ql-blank::before {
            color: #71717a;
            font-style: normal;
        }
        .ql-snow .ql-stroke { stroke: #a1a1aa; }
        .ql-snow .ql-fill { fill: #a1a1aa; }
        .ql-snow .ql-picker { color: #a1a1aa; }
        .ql-snow .ql-picker-options { background: #27272a; border-color: #3f3f46; }
        .ql-snow .ql-picker-item:hover { color: #fff; }
        .ql-toolbar.ql-snow .ql-picker.ql-expanded .ql-picker-label { border-color: #6366f1; }
        .ql-toolbar.ql-snow button:hover,
        .ql-toolbar.ql-snow button:focus,
        .ql-toolbar.ql-snow .ql-picker-label:hover { color: #6366f1; }
        .ql-toolbar.ql-snow button:hover .ql-stroke,
        .ql-toolbar.ql-snow button:focus .ql-stroke { stroke: #6366f1; }
        
        /* Drag and Drop Animations */
        .draggable-item {
            cursor: grab;
            transition: transform 0.2s cubic-bezier(0.2, 0, 0, 1), box-shadow 0.2s;
            touch-action: none;
        }
        .draggable-item.dragging {
            cursor: grabbing;
            opacity: 0.5;
            background: #27272a; /* zinc-800 */
            border-color: #10b981; /* emerald-500 */
            z-index: 10;
        }
        
        /* Email Template Tabs */
        .email-template-tab {
            background: #27272a;
            color: #a1a1aa;
            border: 1px solid #3f3f46;
        }
        .email-template-tab.active {
            background: #6366f1;
            color: white;
            border-color: #6366f1;
        }
        .email-template-tab:hover:not(.active) {
            background: #3f3f46;
            color: white;
        }
        
        /* View Tabs */
        .view-tab {
            background: #27272a;
            color: #a1a1aa;
            border: 1px solid #3f3f46;
        }
        .view-tab.active {
            background: #6366f1;
            color: white;
            border-color: #6366f1;
        }
        .view-tab:hover:not(.active) {
            background: #3f3f46;
            color: white;
        }
        
        /* Variable Pills in WYSIWYG */
        .variable-pill {
            display: inline-block;
            padding: 2px 8px;
            margin: 0 2px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            box-shadow: 0 1px 3px rgba(16, 185, 129, 0.3);
        }
        .variable-pill:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }
    </style>
</head>
<body class="bg-zinc-950 text-white">
    <div id="app">
        <!-- Setup Screen (First-time Google Link) -->
        <div id="setup-screen" class="screen hidden">
            <div class="min-h-screen flex items-center justify-center p-8 bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950">
                <div class="bg-zinc-900 p-8 rounded-2xl shadow-2xl max-w-md w-full border border-zinc-800">
                    <div class="w-16 h-16 mx-auto mb-6 bg-primary-500/20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-center mb-2">Admin Setup</h1>
                    <p class="text-center text-zinc-400 mb-8">Link your Google account to claim admin access. The first account to sign in becomes the administrator.</p>
                    
                    <div id="setup-error" class="hidden text-red-400 text-sm mb-4 p-3 bg-red-500/10 border-l-4 border-red-500 rounded"></div>
                    
                    <?php if (isGoogleOAuthConfigured()): ?>
                    <!-- Google Sign-In Button -->
                    <button onclick="handleGoogleSignIn('register')" class="google-btn">
                        <svg viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Sign in with Google
                    </button>
                    
                    <p class="text-center text-zinc-500 text-xs mt-6">
                        By signing in, you agree to manage the website content responsibly.
                    </p>
                    <?php else: ?>
                    <!-- OAuth Not Configured - Show Tutorial Prompt -->
                    <div class="bg-amber-500/10 border border-amber-500/30 rounded-lg p-4 mb-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-amber-400 text-sm mb-1">Configuration requise</h3>
                                <p class="text-zinc-400 text-xs">Google OAuth n'est pas encore configuré. Suivez le guide ci-dessous pour obtenir et configurer votre ID client Google.</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="guide-oauth.html" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition-all text-center">
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Suivre le guide de configuration
                        </span>
                    </a>
                    <?php endif; ?>
                    
                    <div class="text-center mt-4 pt-4 border-t border-zinc-800">
                        <a href="guide-oauth.html" class="text-indigo-400 hover:text-indigo-300 text-sm inline-flex items-center gap-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Guide de configuration Google OAuth
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Screen (Returning User) -->
        <div id="login-screen" class="screen hidden">
            <div class="min-h-screen flex items-center justify-center p-8 bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950">
                <div class="bg-zinc-900 p-8 rounded-2xl shadow-2xl max-w-md w-full border border-zinc-800">
                    <div class="w-16 h-16 mx-auto mb-6 bg-primary-500/20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-center mb-2">Admin Login</h1>
                    <p class="text-center text-zinc-400 mb-8">Admin Panel</p>
                    
                    <div id="login-error" class="hidden text-red-400 text-sm mb-4 p-3 bg-red-500/10 border-l-4 border-red-500 rounded"></div>
                    
                    <?php if (isGoogleOAuthConfigured()): ?>
                    <button onclick="handleGoogleSignIn('login')" class="google-btn">
                        <svg viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Sign in with Google
                    </button>
                    <?php else: ?>
                    <div class="bg-amber-500/10 border border-amber-500/30 rounded-lg p-5 mb-6 text-center">
                        <div class="flex flex-col items-center gap-2 mb-3">
                            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <h3 class="font-bold text-amber-400 text-base">Action Requise : Configuration</h3>
                        </div>
                        <p class="text-zinc-300 text-sm mb-4">
                            L'accès à l'administration nécessite une configuration active (Client ID & Clé API).
                        </p>
                        <a href="guide-oauth.html" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition-all text-center">
                            Configurer l'accès maintenant
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <p class="text-center text-zinc-500 text-xs mt-6">
                        Only the registered admin account can access this panel.
                    </p>
                    <div class="text-center mt-4 pt-4 border-t border-zinc-800">
                        <!-- Helper link removed as the main button serves this purpose now -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Screen -->
        <div id="dashboard-screen" class="screen hidden flex min-h-screen relative">
            
            <!-- Mobile Sidebar Overlay -->
            <div id="sidebar-overlay" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-40 hidden md:hidden transition-opacity opacity-0"></div>

            <!-- Sidebar -->
            <aside id="sidebar" class="w-64 bg-zinc-900 border-r border-zinc-800 fixed left-0 top-0 bottom-0 overflow-y-auto flex flex-col z-50 transition-transform duration-300 transform -translate-x-full md:translate-x-0 font-medium">
                <div class="p-6 border-b border-zinc-800 flex justify-between items-center">
                    <div class="text-base font-bold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Admin Panel
                    </div>
                    <!-- Close button (Mobile only) -->
                    <button id="sidebar-close" class="md:hidden text-zinc-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <nav class="p-3 flex-1">
                    <a href="#languages" class="sidebar-nav-item active flex items-center gap-3 px-4 py-2.5 text-sm font-medium bg-zinc-800 text-primary-500 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                        Langues
                    </a>
                    <a href="#about" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Section À propos
                    </a>
                    <a href="#services" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                        Services & Équipements
                    </a>
                    <a href="#menu" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Gestion des produits
                    </a>
                    <a href="#hours" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Horaires d'ouverture
                    </a>
                    <a href="#contact" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Informations de contact
                    </a>
                    <a href="#email-templates" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                        </svg>
                        Modèles d'emails
                    </a>
                    <a href="#legal" class="sidebar-nav-item flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-all cursor-pointer mb-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Documents Légaux
                    </a>
                </nav>
                <div class="p-6 border-t border-zinc-800">
                    <button id="logout-btn-sidebar" class="w-full bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-2.5 rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Déconnexion
                    </button>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="md:ml-64 flex-1 flex flex-col min-h-screen transition-all duration-300 w-full">
                <header class="bg-zinc-900 border-b border-zinc-800 px-4 md:px-8 py-4 sticky top-0 z-40 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                         <!-- Hamburger Menu -->
                        <button id="sidebar-toggle" class="md:hidden text-zinc-400 hover:text-white p-1 rounded-lg hover:bg-zinc-800">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="text-lg font-semibold truncate">Tableau de bord</h1>
                    </div>

                        <button id="save-all-btn" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-4 py-2 rounded-lg transition-all text-sm hover:-translate-y-0.5 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            <span class="hidden sm:inline">Enregistrer</span>
                        </button>
                    <!-- End Header Flex -->
                </header>

                <main class="p-4 md:p-8 flex-1 bg-zinc-950">
                    <div class="max-w-6xl">
                        
                        <!-- Languages Section -->
                        <section id="languages" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                </svg>
                                Langues
                            </h2>
                            <div class="bg-blue-500/10 border border-blue-500/20 text-blue-200 p-4 rounded-lg mb-6 text-sm flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>L'enregistrement des modifications traduit automatiquement le texte dans les langues activées ci-dessous, et rend ces langues disponibles sur le site web.</p>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-fr" value="fr" checked disabled class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-not-allowed">
                                    <label for="lang-fr" class="text-sm font-medium text-white cursor-not-allowed">Français (Par défaut)</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-en" value="en" class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-pointer">
                                    <label for="lang-en" class="text-sm font-medium text-white cursor-pointer">Anglais</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-es" value="es" class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-pointer">
                                    <label for="lang-es" class="text-sm font-medium text-white cursor-pointer">Español</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-de" value="de" class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-pointer">
                                    <label for="lang-de" class="text-sm font-medium text-white cursor-pointer">Deutsch</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-it" value="it" class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-pointer">
                                    <label for="lang-it" class="text-sm font-medium text-white cursor-pointer">Italiano</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg border border-zinc-700">
                                    <input type="checkbox" id="lang-pt" value="pt" class="w-4 h-4 text-emerald-500 rounded focus:ring-emerald-500 bg-zinc-700 border-zinc-600 cursor-pointer">
                                    <label for="lang-pt" class="text-sm font-medium text-white cursor-pointer">Português</label>
                                </div>
                            </div>
                        </section>

                        <!-- About Section -->
                        <section id="about" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Section À propos
                            </h2>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Titre</label>
                                <input type="text" id="about-title" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Description (Paragraphe 1)</label>
                                <textarea id="about-desc1" rows="4" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"></textarea>
                            </div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Description (Paragraphe 2)</label>
                                <textarea id="about-desc2" rows="4" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"></textarea>
                            </div>
                        </section>

                        <!-- Services Section -->
                        <section id="services" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                                Services & Équipements
                            </h2>
                            <p class="text-zinc-400 mb-6 text-sm">Gérez les services affichés sur la page d'accueil. Vous pouvez activer/désactiver des services et changer leurs noms (la traduction se fera automatiquement).</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="services-grid">
                                <!-- Services loaded dynamically -->
                            </div>
                        </section>

                        <!-- Menu Sections -->
                        <section id="menu" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Gestion des produits
                            </h2>
                            <p class="text-zinc-400 text-sm mb-6">Gérez les sections et les plats de votre carte. Vous pouvez ajouter, modifier ou supprimer des sections et des plats.</p>
                            
                            <!-- Dynamic Menu Editor Container -->
                            <div id="menu-editor-container">
                                <!-- Loaded via JavaScript -->
                            </div>
                        </section>

                        <!-- Opening Hours -->
                        <section id="hours" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Horaires d'ouverture
                            </h2>
                            <div id="hours-container" class="space-y-3"></div>
                        </section>

                        <!-- Contact -->
                        <section id="contact" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Informations de contact
                            </h2>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Adresse</label>
                                    <input type="text" id="contact-street" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Complément d'adresse</label>
                                    <input type="text" id="contact-additional" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Ville</label>
                                    <input type="text" id="contact-city" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Pays</label>
                                    <input type="text" id="contact-country" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Téléphone principal</label>
                                    <input type="tel" id="contact-phone-main" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Téléphone mobile</label>
                                    <input type="tel" id="contact-phone-mobile" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Email</label>
                                <input type="email" id="contact-email" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                            </div>
                            
                            <!-- SMTP Settings -->
                            <div class="mt-8 pt-6 border-t border-zinc-800">
                                <h3 class="text-base font-semibold mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Configuration SMTP (Formulaire de contact)
                                </h3>
                                <p class="text-xs text-zinc-500 mb-4">Configurez l'envoi d'emails via SMTP pour le formulaire de contact. Pour Gmail, utilisez un <a href="https://myaccount.google.com/apppasswords" target="_blank" class="text-primary-500 hover:underline">mot de passe d'application</a>.</p>
                                
                                <div class="mb-4">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" id="smtp-enabled" class="w-4 h-4 text-primary-500 rounded focus:ring-primary-500 bg-zinc-700 border-zinc-600">
                                        <span class="text-sm font-medium text-zinc-300">Activer l'envoi SMTP</span>
                                    </label>
                                    <p class="text-xs text-zinc-500 mt-1 ml-6">Si désactivé, le formulaire utilisera la fonction mail() de PHP</p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Serveur SMTP</label>
                                        <input type="text" id="smtp-host" placeholder="smtp.gmail.com" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Port</label>
                                        <input type="text" id="smtp-port" placeholder="587" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Sécurité</label>
                                        <select id="smtp-secure" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                            <option value="tls">TLS (Port 587)</option>
                                            <option value="ssl">SSL (Port 465)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Nom d'expéditeur</label>
                                        <input type="text" id="smtp-from-name" placeholder="Le Gamin de Poissy" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Nom d'utilisateur SMTP</label>
                                        <input type="email" id="smtp-username" placeholder="votre@email.com" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-zinc-300 mb-2">Mot de passe SMTP</label>
                                        <input type="password" id="smtp-password" placeholder="Mot de passe d'application" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                    </div>
                                </div>
                                
                                <div class="bg-blue-500/10 border border-blue-500/20 text-blue-200 p-3 rounded-lg text-xs">
                                    <strong>Gmail:</strong> Utilisez smtp.gmail.com, port 587, TLS. Créez un <a href="https://myaccount.google.com/apppasswords" target="_blank" class="underline">mot de passe d'application</a> (pas votre mot de passe habituel).
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Google Maps URL</label>
                                <input type="url" id="contact-google-maps" placeholder="https://www.google.com/maps/search/?api=1&query=..." class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                <p class="text-xs text-zinc-500 mt-1">Le lien utilisé lorsqu'on clique sur la carte d'adresse</p>
                            </div>
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-zinc-300 mb-2">Aperçu de la carte</label>
                                <a id="map-preview-link" href="#" target="_blank" rel="noopener noreferrer" class="block">
                                    <div id="map-preview-container" class="w-full h-64 bg-zinc-800 border border-zinc-700 rounded-lg overflow-hidden cursor-pointer hover:border-primary-500 transition-colors">
                                        <iframe id="map-preview-iframe" 
                                            src="" 
                                            width="100%" 
                                            height="100%" 
                                            style="border:0; pointer-events:none;" 
                                            allowfullscreen="" 
                                            loading="lazy" 
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </a>
                                <p class="text-xs text-zinc-500 mt-1">Cliquez sur la carte pour ouvrir dans Google Maps</p>
                            </div>
                        </section>

                        <!-- Email Templates Section -->
                        <section id="email-templates" class="bg-zinc-900 p-6 rounded-xl mb-6 border border-zinc-800 scroll-mt-20">
                            <h2 class="text-lg font-semibold mb-6 pb-4 border-b border-zinc-800 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Modèles d'emails
                            </h2>
                            
                            <div class="bg-blue-500/10 border border-blue-500/20 text-blue-200 p-4 rounded-lg mb-6 text-sm">
                                <p><strong>Deux emails sont envoyés :</strong></p>
                                <ul class="list-disc ml-5 mt-2">
                                    <li><strong>Email de confirmation</strong> → Envoyé à la personne qui remplit le formulaire</li>
                                    <li><strong>Email de notification</strong> → Envoyé à l'administrateur (vous)</li>
                                </ul>
                            </div>

                            <!-- Tabs -->
                            <div class="flex gap-2 mb-6">
                                <button onclick="switchEmailTemplate('confirmation')" id="tab-confirmation" class="email-template-tab active px-6 py-3 rounded-lg font-medium transition-all">
                                    📧 Email de confirmation
                                </button>
                                <button onclick="switchEmailTemplate('notification')" id="tab-notification" class="email-template-tab px-6 py-3 rounded-lg font-medium transition-all">
                                    🔔 Email de notification
                                </button>
                            </div>

                            <!-- Confirmation Template -->
                            <div id="template-confirmation" class="template-editor">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Sujet de l'email</label>
                                    <input type="text" id="email-subject-confirmation" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>

                                <!-- Variable Buttons -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Variables disponibles (cliquez pour insérer)</label>
                                    <div class="flex flex-wrap gap-2">
                                        <button onclick="insertVariable('confirmation', '{{sendername}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendername}}
                                        </button>
                                        <button onclick="insertVariable('confirmation', '{{senderemail}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{senderemail}}
                                        </button>
                                        <button onclick="insertVariable('confirmation', '{{senderphone}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{senderphone}}
                                        </button>
                                        <button onclick="insertVariable('confirmation', '{{sendertopic}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendertopic}}
                                        </button>
                                        <button onclick="insertVariable('confirmation', '{{sendermessage}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendermessage}}
                                        </button>
                                    </div>
                                </div>

                                <!-- View Tabs -->
                                <div class="flex gap-2 mb-4 border-b border-zinc-700 pb-2">
                                    <button onclick="switchView('confirmation', 'code')" id="view-tab-confirmation-code" class="view-tab active px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        1️⃣ Code HTML
                                    </button>
                                    <button onclick="switchView('confirmation', 'wysiwyg')" id="view-tab-confirmation-wysiwyg" class="view-tab px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        2️⃣ Éditeur visuel
                                    </button>
                                    <button onclick="switchView('confirmation', 'preview')" id="view-tab-confirmation-preview" class="view-tab px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        3️⃣ Aperçu
                                    </button>
                                </div>

                                <!-- View 1: HTML Code Editor -->
                                <div id="view-confirmation-code" class="email-view">
                                    <textarea id="email-html-code-confirmation" rows="20" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm font-mono placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all resize-none" placeholder="Collez votre HTML ici..."></textarea>
                                    <p class="text-xs text-zinc-500 mt-2">Modifiez le code HTML directement. Les changements se synchronisent automatiquement.</p>
                                </div>

                                <!-- View 2: WYSIWYG Editor -->
                                <div id="view-confirmation-wysiwyg" class="email-view hidden">
                                    <div class="mb-3 flex flex-wrap gap-2 p-3 bg-zinc-800 border border-zinc-700 rounded-lg">
                                        <span class="text-xs text-zinc-400 mr-2">Insérer une variable:</span>
                                        <button onclick="insertVariable('confirmation', 'sendername')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Nom
                                        </button>
                                        <button onclick="insertVariable('confirmation', 'senderemail')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Email
                                        </button>
                                        <button onclick="insertVariable('confirmation', 'senderphone')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Téléphone
                                        </button>
                                        <button onclick="insertVariable('confirmation', 'sendertopic')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Sujet
                                        </button>
                                        <button onclick="insertVariable('confirmation', 'sendermessage')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Message
                                        </button>
                                    </div>
                                    <iframe id="email-wysiwyg-confirmation" class="w-full h-[500px] bg-white border-2 border-zinc-700 rounded-lg"></iframe>
                                    <p class="text-xs text-zinc-500 mt-2">Aperçu du rendu HTML. Les modifications ne sont PAS synchronisées automatiquement - utilisez le bouton "Enregistrer" pour sauvegarder.</p>
                                </div>

                                <!-- View 3: Preview -->
                                <div id="view-confirmation-preview" class="email-view hidden">
                                    <div class="bg-white rounded-lg border-2 border-zinc-700 overflow-hidden">
                                        <div class="text-sm text-zinc-700 px-4 py-3 border-b border-zinc-300 bg-zinc-50 font-medium">
                                            <strong>Sujet:</strong> <span id="preview-subject-confirmation" class="text-zinc-900"></span>
                                        </div>
                                        <div id="preview-html-confirmation" class="text-zinc-900 p-4 min-h-[400px]"></div>
                                    </div>
                                    <p class="text-xs text-zinc-500 mt-2">Aperçu avec des données de test. C'est ce que vos utilisateurs verront.</p>
                                </div>
                            </div>

                            <!-- Notification Template -->
                            <div id="template-notification" class="template-editor hidden">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Sujet de l'email</label>
                                    <input type="text" id="email-subject-notification" class="w-full px-4 py-2.5 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                                </div>

                                <!-- Variable Buttons -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Variables disponibles (cliquez pour insérer)</label>
                                    <div class="flex flex-wrap gap-2">
                                        <button onclick="insertVariable('notification', '{{sendername}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendername}}
                                        </button>
                                        <button onclick="insertVariable('notification', '{{senderemail}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{senderemail}}
                                        </button>
                                        <button onclick="insertVariable('notification', '{{senderphone}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{senderphone}}
                                        </button>
                                        <button onclick="insertVariable('notification', '{{sendertopic}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendertopic}}
                                        </button>
                                        <button onclick="insertVariable('notification', '{{sendermessage}}')" class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs font-mono hover:bg-emerald-500/30 transition-all">
                                            {{sendermessage}}
                                        </button>
                                    </div>
                                </div>

                                <!-- View Tabs -->
                                <div class="flex gap-2 mb-4 border-b border-zinc-700 pb-2">
                                    <button onclick="switchView('notification', 'code')" id="view-tab-notification-code" class="view-tab active px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        1️⃣ Code HTML
                                    </button>
                                    <button onclick="switchView('notification', 'wysiwyg')" id="view-tab-notification-wysiwyg" class="view-tab px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        2️⃣ Éditeur visuel
                                    </button>
                                    <button onclick="switchView('notification', 'preview')" id="view-tab-notification-preview" class="view-tab px-4 py-2 text-sm font-medium rounded-t transition-all">
                                        3️⃣ Aperçu
                                    </button>
                                </div>

                                <!-- View 1: HTML Code Editor -->
                                <div id="view-notification-code" class="email-view">
                                    <textarea id="email-html-code-notification" rows="20" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-lg text-white text-sm font-mono placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all resize-none" placeholder="Collez votre HTML ici..."></textarea>
                                    <p class="text-xs text-zinc-500 mt-2">Modifiez le code HTML directement. Les changements se synchronisent automatiquement.</p>
                                </div>

                                <!-- View 2: WYSIWYG Editor -->
                                <div id="view-notification-wysiwyg" class="email-view hidden">
                                    <div class="mb-3 flex flex-wrap gap-2 p-3 bg-zinc-800 border border-zinc-700 rounded-lg">
                                        <span class="text-xs text-zinc-400 mr-2">Insérer une variable:</span>
                                        <button onclick="insertVariable('notification', 'sendername')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Nom
                                        </button>
                                        <button onclick="insertVariable('notification', 'senderemail')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Email
                                        </button>
                                        <button onclick="insertVariable('notification', 'senderphone')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Téléphone
                                        </button>
                                        <button onclick="insertVariable('notification', 'sendertopic')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Sujet
                                        </button>
                                        <button onclick="insertVariable('notification', 'sendermessage')" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded text-xs hover:bg-emerald-500/30 transition-all">
                                            + Message
                                        </button>
                                    </div>
                                    <iframe id="email-wysiwyg-notification" class="w-full h-[500px] bg-white border-2 border-zinc-700 rounded-lg"></iframe>
                                    <p class="text-xs text-zinc-500 mt-2">Aperçu du rendu HTML. Les modifications ne sont PAS synchronisées automatiquement - utilisez le bouton "Enregistrer" pour sauvegarder.</p>
                                </div>

                                <!-- View 3: Preview -->
                                <div id="view-notification-preview" class="email-view hidden">
                                    <div class="bg-white rounded-lg border-2 border-zinc-700 overflow-hidden">
                                        <div class="text-sm text-zinc-700 px-4 py-3 border-b border-zinc-300 bg-zinc-50 font-medium">
                                            <strong>Sujet:</strong> <span id="preview-subject-notification" class="text-zinc-900"></span>
                                        </div>
                                        <div id="preview-html-notification" class="text-zinc-900 p-4 min-h-[400px]"></div>
                                    </div>
                                    <p class="text-xs text-zinc-500 mt-2">Aperçu avec des données de test. C'est ce que vos utilisateurs verront.</p>
                                </div>
                            </div>
                        </section>

                        <!-- Legal Documents Section -->
                        <section id="legal" class="section-content space-y-6">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-bold">Documents Légaux</h2>
                                    <p class="text-zinc-400 text-sm mt-1">Gérez les mentions légales, politique de confidentialité et options de cookies</p>
                                </div>
                            </div>

                            <!-- Privacy Policy -->
                            <div class="bg-zinc-800 rounded-xl p-6 border border-zinc-700">
                                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Protection des données
                                </h3>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Contenu</label>
                                    <div id="legal-privacy-editor" class="h-64"></div>
                                </div>
                            </div>

                            <!-- Terms / Legal Notice -->
                            <div class="bg-zinc-800 rounded-xl p-6 border border-zinc-700">
                                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Mentions légales
                                </h3>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Contenu</label>
                                    <div id="legal-terms-editor" class="h-64"></div>
                                </div>
                            </div>

                            <!-- Cookie Options -->
                            <div class="bg-zinc-800 rounded-xl p-6 border border-zinc-700">
                                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Options de confidentialité
                                </h3>
                                <div>
                                    <label class="block text-sm font-medium text-zinc-300 mb-2">Contenu</label>
                                    <div id="legal-cookies-editor" class="h-64"></div>
                                </div>
                            </div>
                        </section>

                        <!-- Save Button (Bottom) -->
                        <div class="text-center py-8">
                            <button id="save-all-btn-bottom" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-8 py-3 rounded-lg transition-all hover:-translate-y-0.5 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Enregistrer toutes les modifications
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

        <!-- Custom Modal -->
        <div id="custom-modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[10001]">
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div id="modal-icon" class="flex-shrink-0"></div>
                        <div class="flex-1">
                            <h3 id="modal-title" class="text-lg font-semibold mb-2"></h3>
                            <p id="modal-message" class="text-zinc-400 text-sm"></p>
                        </div>
                    </div>
                </div>
                <div id="modal-buttons" class="bg-zinc-950 px-6 py-4 flex gap-3 justify-end"></div>
            </div>
        </div>
    </div>

    <script>
        window.GOOGLE_CLIENT_ID = '<?php echo defined("GOOGLE_CLIENT_ID") ? GOOGLE_CLIENT_ID : ""; ?>';
    </script>
    <script src="js/admin.js?v=<?php echo time(); ?>"></script>
    <script src="js/email-templates.js?v=<?php echo time(); ?>"></script>
</body>
</html>
