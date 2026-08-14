<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            green: '#16A34A',
                            greenDark: '#15803D',
                            greenSoft: '#e9fbf04c',
                            amber: '#F59E0B',
                            amberSoft: '#fef6e786',
                        }
                    }
                }
            }
        }
    </script>


    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .feed-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(2px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.2s ease;
        }

        .feed-card:hover {
            transform: translateY(-3px);
        }

        .icon-btn {
            transition: all 0.15s ease;
            cursor: pointer;
            color: #4b5563;
        }

        .icon-btn:hover {
            color: #1f2937;
            transform: scale(1.08);
        }

        .icon-btn.liked {
            color: #ef4444;
        }

        .icon-btn.bookmarked {
            color: #f59e0b;
        }

        .avatar-gradient {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }

        .post-image {
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease;
        }

        .post-image:hover {
            transform: scale(1.005);
        }

        .glass-tag {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        /* custom scroll */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 16px;
        }

        ::-webkit-scrollbar-thumb {
            background: #9ca3af;
            border-radius: 16px;
        }

        /*******SIDEBAR CSS********/
        .sidebar-transition {
            transition: width 0.25s ease, transform 0.2s ease;
        }

        .top-shadow {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .nav-link-active {
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 500;
        }

        .nav-link-active i {
            color: #4f46e5;
        }

        .sidebar-scroll {
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 20px;
        }

        .sidebar-overlay {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
        }
    </style>
</head>

<body >

    <div x-data="sidebarApp()" x-init="init()" x-cloak class="flex h-screen bg-white text-slate-900 antialiased">
        <!-- Mobile overlay -->
        <div x-show="mobileOpen" x-transition:enter.duration.200ms x-transition:leave.duration.200ms @click="mobileOpen = false" class="fixed inset-0 z-20 sidebar-overlay md:hidden"></div>

        <!-- ========== SIDEBAR ========== -->
        <aside :class="{'w-[72px]': !expanded && !mobileOpen,'w-[260px]': expanded || mobileOpen}" class="sidebar-transition fixed md:relative z-30 h-full bg-white border-r border-gray-200/80 flex flex-col shadow-sm" 
        :style="mobileOpen ? 'transform: translateX(0);' : (window.innerWidth < 768 ? 'transform: translateX(-100%);' : 'transform: translateX(0);')">

            <!-- brand / logo -->
            <div class="flex items-center h-16 px-4 border-b border-gray-200/70 shrink-0">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div
                        class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white text-xl font-bold shadow-sm shrink-0">
                        <i class="fas fa-cube"></i>
                    </div>
                    <span x-show="expanded || mobileOpen" x-transition:enter.duration.200ms
                        class="text-lg font-semibold text-gray-800 whitespace-nowrap">Dashboard</span>
                </div>
            </div>

            <!-- navigation links -->
            <nav class="flex-1 px-3 py-5 sidebar-scroll">
                <ul class="space-y-1.5">
                    <!-- link items -->
                    <template x-for="(item, idx) in navItems" :key="idx">
                        <li>
                            <a href="#" @click.prevent="active = idx; if(window.innerWidth < 768) mobileOpen = false"
                                class="flex items-center gap-4 px-3 py-2.5 rounded-xl text-sm text-gray-600 hover:bg-indigo-50/70 transition-all duration-150 group"
                                :class="active === idx ? 'nav-link-active' : ''">
                                <i :class="item.icon + ' w-5 text-center text-lg shrink-0'"></i>
                                <span x-show="expanded || mobileOpen" x-transition:enter.duration.200ms
                                    class="whitespace-nowrap" x-text="item.label"></span>
                                <!-- optional badge -->
                                <span x-show="(expanded || mobileOpen) && item.badge"
                                    class="ml-auto text-[11px] font-medium bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full"
                                    x-text="item.badge"></span>
                            </a>
                        </li>
                    </template>
                </ul>

                <!-- bottom spacer / secondary section -->
                <div class="mt-8 pt-4 border-t border-gray-200/60">
                    <ul class="space-y-1.5">
                        <li>
                            <a href="#"
                                class="flex items-center gap-4 px-3 py-2.5 rounded-xl text-sm text-gray-600 hover:bg-indigo-50/70 transition">
                                <i class="fas fa-cog w-5 text-center text-lg"></i>
                                <span x-show="expanded || mobileOpen" x-transition:enter.duration.200ms>Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center gap-4 px-3 py-2.5 rounded-xl text-sm text-gray-600 hover:bg-indigo-50/70 transition">
                                <i class="fas fa-question-circle w-5 text-center text-lg"></i>
                                <span x-show="expanded || mobileOpen" x-transition:enter.duration.200ms>Help</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- user profile (bottom) -->
            <div class="border-t border-gray-200/70 p-3 shrink-0">
                <div class="flex items-center gap-3 rounded-xl p-2 hover:bg-gray-50/80 transition cursor-default">
                    <div
                        class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-semibold text-sm shadow-sm shrink-0">
                        JD
                    </div>
                    <div x-show="expanded || mobileOpen" x-transition:enter.duration.200ms class="overflow-hidden">
                        <p class="text-sm font-medium text-gray-800 leading-tight">Jane Doe</p>
                        <p class="text-xs text-gray-500">jane@example.com</p>
                    </div>
                </div>
            </div>
        </aside>

        
        <!-- ========== MAIN CONTENT ========== -->
        <div class="flex-1 flex flex-col w-full min-w-0 transition-all duration-200" :class="{'md:ml-[0px]': !expanded,'md:ml-[0px]': expanded,'ml-0': mobileOpen}">

            
            <div class="flex-1 overflow-y-auto">
                @include('layouts.Navbar.topbar')
                @include('layouts.Navbar.locationbar')
                <div class="p-2 sm:p-3 md:p-6">
                    {{ $slot }}
                </div>
                
            </div>
        </div>

    </div>



    
    <!-- ==========SIDEBAR ALPINE APP ========== -->
    <script>
        function sidebarApp() {
            return {
                expanded: true,
                mobileOpen: false,
                active: 0,
                navItems: [
                    { label: 'Dashboard', icon: 'fas fa-th-large', badge: '' },
                    { label: 'Analytics', icon: 'fas fa-chart-pie', badge: 'Pro' },
                    { label: 'Orders', icon: 'fas fa-shopping-bag', badge: '12' },
                    { label: 'Messages', icon: 'fas fa-envelope', badge: '3' },
                    { label: 'Calendar', icon: 'fas fa-calendar-alt', badge: '' },
                    { label: 'Projects', icon: 'fas fa-folder', badge: '' },
                ],
                init() {
                    // close mobile sidebar on resize to desktop
                    window.addEventListener('resize', () => {
                        if (window.innerWidth >= 768) {
                            this.mobileOpen = false;
                        }
                    });
                    this.active = 0;
                },
                toggleSidebar() {
                    this.expanded = !this.expanded;
                }
            }
        }
    </script>

    <!-- ==========MODAL ALPINE APP ========== -->
    <script>
        document.addEventListener('alpine:init', () => {

            Alpine.store('modal', {

                active: null,

                open(name) {
                    this.active = name;
                },

                close() {
                    this.active = null;
                },

                isOpen(name) {
                    return this.active === name;
                }

            });

        });
    </script>

    <script>
        window.addEventListener('close-modal', () => {
            Alpine.store('modal').close();
        });
    </script>

    <x-toast />

    <x-status-toast />

    @fluxScripts
</body>

</html>
