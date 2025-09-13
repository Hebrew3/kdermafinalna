<!-- Client Sidebar -->
<div class="fixed inset-y-0 left-0 z-50 w-64 bg-white/95 backdrop-blur-sm shadow-pink-lg border-r border-pink-100 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" id="client-sidebar">
    <div class="flex flex-col h-full">
        <!-- Logo Section -->
        <div class="flex items-center justify-center h-16 px-4 bg-gradient-to-r from-pink-500 to-rose-500">
            <div class="flex items-center space-x-3">
                <div class="h-8 w-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <span class="text-white font-bold text-lg">K-Derma</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                </svg>
                Dashboard
            </a>

            <!-- My Appointments -->
            <a href="{{ route('client.appointments') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                My Appointments
            </a>

            <!-- Services -->
            <a href="{{ route('client.services') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
                Services
            </a>

            <!-- Payments -->
            <a href="{{ route('client.payments') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                Payments
            </a>

            <!-- Profile -->
            <a href="{{ route('client.profile') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profile
            </a>

            <!-- Messages -->
            <a href="{{ route('client.messages') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Messages
                <span class="ml-auto inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-pink-100 text-pink-800">2</span>
            </a>

            <!-- Help -->
            <a href="{{ route('client.help') }}" class="flex items-center px-4 py-3 text-sm font-medium text-neutral-700 rounded-xl hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-3 text-neutral-500 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Help
            </a>
        </nav>

        <!-- Loyalty Points Section -->
        <div class="px-4 py-4">
            <div class="bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl p-4 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium">Loyalty Points</h3>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <p class="text-2xl font-bold">1,250</p>
                <p class="text-xs opacity-90">250 to next reward</p>
            </div>
        </div>

        <!-- User Profile Section -->
        <div class="p-4 border-t border-pink-100">
            <div class="flex items-center space-x-3 p-3 bg-pink-50 rounded-xl">
                <div class="h-10 w-10 bg-gradient-to-br from-pink-400 to-rose-400 rounded-full flex items-center justify-center">
                    <span class="text-white font-medium text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-neutral-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-neutral-600">Client</p>
                </div>
                <div class="relative">
                    <button class="p-1 text-neutral-500 hover:text-neutral-700" onclick="toggleUserMenu()">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                        </svg>
                    </button>
                    <!-- User Menu Dropdown -->
                    <div id="user-menu" class="hidden absolute bottom-full right-0 mb-2 w-48 bg-white rounded-xl shadow-pink-lg border border-pink-100 py-2">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-pink-50 hover:text-pink-700">Profile Settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-neutral-700 hover:bg-pink-50 hover:text-pink-700">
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
