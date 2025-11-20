<!-- Client Sidebar -->
<div class="fixed inset-y-0 left-0 z-50 w-64 bg-white/95 backdrop-blur-sm shadow-pink-lg border-r border-pink-100 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" id="client-sidebar">
    <div class="flex flex-col h-full">
        <!-- Enhanced Logo Section -->
        <div class="flex items-center justify-center h-20 px-4 bg-gradient-to-br from-pink-500 via-rose-500 to-pink-600 shadow-lg">
            <div class="flex items-center space-x-3">
                <div class="h-12 w-12 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20 shadow-lg">
                    <img src="{{ asset('images/logo1.jpg') }}" alt="K-Derma Logo" class="h-10 w-10 rounded-lg object-cover">
                </div>
                <div class="flex flex-col">
                    <span class="text-white font-bold text-xl tracking-wide">K-Derma</span>
                    <span class="text-pink-100 text-xs font-medium">Client Portal</span>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-2">
            <!-- Dashboard -->
            <x-sidebar-link 
                href="{{ route('dashboard') }}" 
                :active="request()->routeIs('dashboard')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                </x-slot>
                Dashboard
            </x-sidebar-link>

            <!-- My Appointments -->
            <x-sidebar-link 
                href="{{ route('client.appointments.index') }}" 
                :active="request()->routeIs('client.appointments*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </x-slot>
                My Appointments
            </x-sidebar-link>

            <!-- Services -->
            <x-sidebar-link 
                href="{{ route('client.services') }}" 
                :active="request()->routeIs('client.services*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </x-slot>
                Services
            </x-sidebar-link>

            <!-- Chatbot -->
            <x-sidebar-link 
                href="{{ route('client.chatbot.index') }}" 
                :active="request()->routeIs('client.chatbot*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </x-slot>
                Chat Assistant
                <span class="ml-auto inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-pink-100 to-purple-100 text-pink-700">
                    <span class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></span>
                    AI
                </span>
            </x-sidebar-link>

            <!-- Payments -->
            <x-sidebar-link 
                href="{{ route('client.payments') }}" 
                :active="request()->routeIs('client.payments*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </x-slot>
                Payments
            </x-sidebar-link>

            <!-- Profile -->
            <x-sidebar-link 
                href="{{ route('client.profile') }}" 
                :active="request()->routeIs('client.profile*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </x-slot>
                Profile
            </x-sidebar-link>

            <!-- Messages -->
            <x-sidebar-link 
                href="{{ route('chat.index') }}" 
                :active="request()->routeIs('chat*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </x-slot>
                Messages
            </x-sidebar-link>

            <!-- Help -->
            <x-sidebar-link 
                href="{{ route('client.help') }}" 
                :active="request()->routeIs('client.help*')"
            >
                <x-slot name="icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </x-slot>
                Help
            </x-sidebar-link>
        </nav>

        <!-- Enhanced User Profile Section -->
        <div class="p-4 border-t border-pink-100 bg-gradient-to-r from-pink-50 to-rose-50">
            <div class="flex items-center space-x-3 p-4 bg-white/70 backdrop-blur-sm rounded-2xl shadow-sm border border-pink-100/50 hover:shadow-md transition-all duration-200">
                <div class="h-12 w-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-full flex items-center justify-center shadow-lg ring-2 ring-white/50">
                    <span class="text-white font-bold text-lg">{{ substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->first_name ?? Auth::user()->name }} {{ Auth::user()->last_name ?? '' }}</p>
                    <p class="text-xs text-pink-600 font-medium">Client</p>
                    <div class="flex items-center mt-1">
                        <div class="h-2 w-2 bg-green-400 rounded-full mr-2"></div>
                        <span class="text-xs text-gray-500">Online</span>
                    </div>
                </div>
                <div class="relative">
                    <button class="p-2 text-gray-400 hover:text-pink-600 hover:bg-pink-50 rounded-lg transition-colors duration-200" onclick="toggleUserMenu()">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                        </svg>
                    </button>
                    <!-- Enhanced User Menu Dropdown -->
                    <div id="user-menu" class="hidden absolute bottom-full right-0 mb-2 w-52 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl border border-pink-100 py-2 z-50">
                        <div class="px-4 py-3 border-b border-pink-100">
                            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->first_name ?? Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('client.profile') }}" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200">
                            <svg class="h-4 w-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="button" onclick="confirmLogout()" class="flex items-center w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200">
                                <svg class="h-4 w-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('client-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebar && overlay) {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
}

function toggleUserMenu() {
    const menu = document.getElementById('user-menu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
}

// Close user menu when clicking outside
document.addEventListener('click', function(event) {
    const userMenu = document.getElementById('user-menu');
    const userButton = event.target.closest('button');

    if (userMenu && (!userButton || !userButton.onclick || userButton.onclick.toString().indexOf('toggleUserMenu') === -1)) {
        userMenu.classList.add('hidden');
    }
});
</script>
