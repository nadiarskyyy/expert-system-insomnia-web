<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Pakar Insomnia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* === VARIABLES === */
        :root {
            --primary-gradient: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            --nav-bg: rgba(30, 58, 138, 0.95);
            --nav-text: rgba(255, 255, 255, 0.9);
            --nav-hover: rgba(255, 255, 255, 0.1);
            --nav-active: rgba(255, 255, 255, 0.2);
        }
        
        /* === CUSTOM CSS NAVBAR ELEGAN === */
        .navbar-elegant {
            background: var(--primary-gradient);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 3px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        /* Logo styling */
        .logo-brand {
            background: linear-gradient(90deg, #ffffff, #e0e7ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        /* ===== NAV ITEM STYLING ===== */
        .nav-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .nav-item:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .nav-item.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .nav-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }
        
        /* Logout button */
        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            font: inherit;
            color: inherit;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* ===== ADMIN DROPDOWN ===== */
        .admin-dropdown {
            position: relative;
        }
        
        .admin-trigger {
            cursor: pointer;
        }
        
        .admin-menu {
            position: absolute;
            top: 100%;
            right: 0;
            width: 280px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 16px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        
        .admin-dropdown:hover .admin-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .admin-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #374151;
            transition: background 0.2s ease;
        }
        
        .admin-item:hover {
            background: #f3f4f6;
        }
        
        .admin-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .admin-icon.gejala {
            background: #dbeafe;
            color: #1d4ed8;
        }
        
        .admin-icon.penyakit {
            background: #dcfce7;
            color: #166534;
        }
        
        .admin-icon.rules {
            background: #fef3c7;
            color: #92400e;
        }
        
        /* ===== ANIMATIONS ===== */
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid #ffffff;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .nav-item span {
                display: none;
            }
            
            .nav-item {
                padding: 10px;
            }
            
            .nav-icon {
                font-size: 18px;
                width: 24px;
            }
            
            .admin-menu {
                right: -50px;
            }
        }
        
        @media (max-width: 768px) {
            .navbar-elegant .container {
                padding: 0 1rem;
            }
            
            .nav-item span {
                display: inline;
            }
            
            /* Mobile menu container */
            .mobile-menu-container {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: var(--primary-gradient);
                padding: 1rem;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                display: none;
            }
            
            .mobile-menu-container.active {
                display: block;
            }
            
            .mobile-nav-items {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
            
            .menu-toggle {
                display: block;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
            
            .admin-menu {
                position: static;
                width: 100%;
                opacity: 1;
                visibility: visible;
                transform: none;
                margin-top: 8px;
                box-shadow: none;
                background: rgba(255, 255, 255, 0.1);
            }
            
            .admin-item {
                color: white;
            }
            
            .admin-item:hover {
                background: rgba(255, 255, 255, 0.2);
            }
        }
        
        /* ===== BODY & MAIN ===== */
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        main {
            min-height: calc(100vh - 200px);
        }
        
        /* ===== FOOTER ===== */
        footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- NAVBAR ELEGAN -->
    <nav class="navbar-elegant">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="text-2xl font-bold flex items-center">
                    <div class="bg-white p-2 rounded-xl mr-3 shadow-lg">
                        <i class="fas fa-brain text-blue-600 text-2xl"></i>
                    </div>
                    <span class="logo-brand">Sistem Pakar Insomnia</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    @auth
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="nav-item hover:text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <span>Dashboard</span>
                        </a>
                        
                        <!-- Diagnosa -->
                        <a href="{{ route('diagnosa.index') }}" class="nav-item hover:text-white {{ request()->routeIs('diagnosa.index') ? 'active' : '' }}">
                            <i class="fas fa-stethoscope nav-icon"></i>
                            <span>Diagnosa</span>
                        </a>
                        
                        <!-- Riwayat -->
                        <a href="{{ route('diagnosa.riwayat') }}" class="nav-item hover:text-white {{ request()->routeIs('diagnosa.riwayat') ? 'active' : '' }}">
                            <i class="fas fa-history nav-icon"></i>
                            <span>Riwayat</span>
                        </a>

                        
                        <!-- Admin Menu -->
                        @if(Auth::check() && Auth::user()->is_admin)
                            <div class="admin-dropdown">
                                <div class="admin-trigger nav-item cursor-pointer {{ request()->routeIs(['gejala.*', 'penyakit.*', 'rules.*']) ? 'active' : '' }}">
                                    <i class="fas fa-crown nav-icon"></i>
                                    <span>Admin</span>
                                    <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                </div>
                                
                                <!-- Dropdown Menu -->
                                <div class="admin-menu">
                                    <a href="{{ route('gejala.index') }}" class="admin-item {{ request()->routeIs('gejala.*') ? 'bg-blue-50' : '' }}">
                                        <div class="admin-icon gejala">
                                            <i class="fas fa-list"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Gejala</div>
                                            <div class="text-xs text-gray-500">Kelola gejala insomnia</div>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('penyakit.index') }}" class="admin-item {{ request()->routeIs('penyakit.*') ? 'bg-blue-50' : '' }}">
                                        <div class="admin-icon penyakit">
                                            <i class="fas fa-disease"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Penyakit</div>
                                            <div class="text-xs text-gray-500">Kelola jenis insomnia</div>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('rules.index') }}" class="admin-item {{ request()->routeIs('rules.*') ? 'bg-blue-50' : '' }}">
                                        <div class="admin-icon rules">
                                            <i class="fas fa-ruler-combined"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Rules</div>
                                            <div class="text-xs text-gray-500">Kelola aturan diagnosis</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="logout-btn nav-item focus:outline-none">
                                <i class="fas fa-sign-out-alt nav-icon"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                        
                    @else
                        <!-- Login -->
                        <a href="{{ route('login') }}" class="nav-item hover:text-white">
                            <i class="fas fa-sign-in-alt nav-icon"></i>
                            <span>Login</span>
                        </a>
                        
                        <!-- Register -->
                        <a href="{{ route('register') }}" class="nav-item hover:text-white">
                            <i class="fas fa-user-plus nav-icon"></i>
                            <span>Register</span>
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile Menu Toggle -->
                <button class="md:hidden menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <!-- Mobile Menu (Hidden by default) -->
            <div class="md:hidden mobile-menu-container" id="mobileMenu">
                <div class="mobile-nav-items">
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <span>Dashboard</span>
                        </a>
                        
                        <a href="{{ route('diagnosa.index') }}" class="nav-item {{ request()->routeIs('diagnosa.index') ? 'active' : '' }}">
                            <i class="fas fa-stethoscope nav-icon"></i>
                            <span>Diagnosa</span>
                        </a>
                        
                        <a href="{{ route('diagnosa.riwayat') }}" class="nav-item {{ request()->routeIs('diagnosa.riwayat') ? 'active' : '' }}">
                            <i class="fas fa-history nav-icon"></i>
                            <span>Riwayat</span>
                        </a>
                        
                        <a href="{{ route('diagnosa.checklist') }}" class="nav-item {{ request()->routeIs('diagnosa.checklist') ? 'active' : '' }}">
                            <i class="fas fa-list-check nav-icon"></i>
                            <span>Checklist</span>
                        </a>
                        
                        @if(Auth::check() && Auth::user()->is_admin)
                            <div class="admin-dropdown mt-2">
                                <div class="admin-trigger nav-item cursor-pointer">
                                    <i class="fas fa-crown nav-icon"></i>
                                    <span>Admin Menu</span>
                                    <i class="fas fa-chevron-down ml-auto"></i>
                                </div>
                                
                                <div class="admin-menu">
                                    <a href="{{ route('gejala.index') }}" class="admin-item">
                                        <div class="admin-icon gejala">
                                            <i class="fas fa-list"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Gejala</div>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('penyakit.index') }}" class="admin-item">
                                        <div class="admin-icon penyakit">
                                            <i class="fas fa-disease"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Penyakit</div>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('rules.index') }}" class="admin-item">
                                        <div class="admin-icon rules">
                                            <i class="fas fa-ruler-combined"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold">Data Rules</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="logout-btn nav-item w-full text-left">
                                <i class="fas fa-sign-out-alt nav-icon"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                        
                    @else
                        <a href="{{ route('login') }}" class="nav-item">
                            <i class="fas fa-sign-in-alt nav-icon"></i>
                            <span>Login</span>
                        </a>
                        
                        <a href="{{ route('register') }}" class="nav-item">
                            <i class="fas fa-user-plus nav-icon"></i>
                            <span>Register</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <div class="fade-in">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-6 mt-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <div class="flex justify-center mb-4">
                    <div class="bg-white p-3 rounded-full shadow-lg">
                        <i class="fas fa-brain text-blue-600 text-2xl"></i>
                    </div>
                </div>
                <p class="font-semibold text-lg mb-2">Sistem Pakar Diagnosa Insomnia</p>
                <p class="text-gray-400 text-sm">
                    Menggunakan metode Forward Chaining untuk diagnosa gangguan tidur
                </p>
                <p class="text-gray-500 text-xs mt-4">
                    &copy; {{ date('Y') }} - All rights reserved
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile Menu Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function() {
                    mobileMenu.classList.toggle('active');
                    const icon = mobileToggle.querySelector('i');
                    if (mobileMenu.classList.contains('active')) {
                        icon.className = 'fas fa-times';
                    } else {
                        icon.className = 'fas fa-bars';
                    }
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                        mobileMenu.classList.remove('active');
                        mobileToggle.querySelector('i').className = 'fas fa-bars';
                    }
                });
            }
            
            // Active nav highlighting
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-item');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
            
            console.log('Navbar loaded successfully!');
        });
        
        // Functions untuk diagnosa (tetap sama)
        function prosesStep(step, data) {
            // ... kode Anda tetap sama ...
        }
        
        // ... fungsi lainnya tetap sama ...
    </script>

    <!-- Scripts tambahan dari halaman child -->
    @stack('scripts')
</body>
</html>