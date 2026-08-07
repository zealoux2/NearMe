<!-- ===== TOP BAR ===== -->
<header class="sticky top-0 z-10 h-16 bg-white/90 backdrop-blur-sm  flex items-center justify-between px-4 md:px-6 border-b border-gray-200/50">
    
    <div class="flex items-center gap-3 min-w-0">
        
        <button @click="mobileOpen = !mobileOpen"
            class="md:hidden p-2 -ml-2 rounded-lg hover:bg-gray-100 text-gray-600">
            <i class="fas fa-bars text-xl"></i>
        </button>
        
        <button @click="toggleSidebar"
            class="hidden md:flex p-2 -ml-2 rounded-lg hover:bg-gray-100 text-gray-600">
            <i class="fas fa-arrow-left text-lg" :class="expanded ? 'rotate-0' : 'rotate-180'"></i>
        </button>
        
        <!-- Title -->
        <div class="flex items-center gap-1.5">
            <img src="/images/icons/location_icon.png" alt="" class="size-9">

            <div>
                <h1 class="text-lg font-extrabold leading-tight">
                    Near <span class="text-emerald-500">Me</span>
                </h1>
                <p class="text-[11px] text-slate-400 -mt-0.5">Updates around you</p>
            </div>
        </div>
    </div>

    <!-- right: actions + avatar -->
    <div class="flex items-center gap-2 md:gap-4 flex-shrink-0">
        <!-- search (icon only) -->
        <button class="p-2 rounded-full hover:bg-gray-100 text-gray-500 transition">
            <i class="fas fa-search text-lg"></i>
        </button>
        <!-- notifications -->
        <button class="p-2 rounded-full hover:bg-gray-100 text-gray-500 transition relative">
            <i class="fas fa-bell text-lg"></i>
            <span
                class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
        </button>
        <!-- divider -->
        <span class="hidden md:inline-block w-px h-6 bg-gray-200"></span>
        <!-- user avatar (desktop) -->
        <div class="hidden md:flex items-center gap-2 cursor-default">
            <div
                class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold text-sm">
                JD
            </div>
            <span class="text-sm font-medium text-gray-700">Jane</span>
            <i class="fas fa-chevron-down text-xs text-gray-400 ml-0.5"></i>
        </div>
        <!-- mobile avatar (only icon) -->
        <div
            class="md:hidden w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold text-sm">
            JD
        </div>
    </div>
</header>


<!-- ===================== CURRENT AREA CARD ===================== -->
<section class="bg-brand-greenSoft border border-green-100 rounded-xl md:px-4 px-3 py-2 m-2">
    <div class="flex items-start justify-between">
        <div>
            <div class="flex items-center gap-1.5 text-emerald-600 text-xs font-semibold">
                <i class="fa-solid fa-location-dot"></i>
                <span>Current Area</span>
                <span class="flex items-center gap-1 ml-1 text-emerald-600 font-semibold">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Live
                </span>
            </div>
            <p class="text-base font-extrabold text-slate-600 mt-1">{{ auth()->user()->display_name }}</p>
        </div>

        
        <p class="text-xs pt-1 hidden md:block">
            Showing posts within <span class="font-bold text-sm text-green-600">{{ auth()->user()->feed_radius }}km</span> radius of your location
        </p>
        
        <livewire:feed.radius-selector />
    </div>

    
    <p class="text-xs pt-1 md:hidden">
        Showing posts within <span class="font-bold text-sm text-green-600">{{ auth()->user()->feed_radius }}km</span> radius of your location
    </p>
</section>