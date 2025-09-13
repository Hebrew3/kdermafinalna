<x-app-layout>
    <div class="min-h-screen bg-gradient-pink">
        <!-- Staff Header -->
        <div class="bg-white/90 backdrop-blur-sm shadow-pink-sm border-b border-pink-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <div class="h-10 w-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-neutral-800">Staff Dashboard</h1>
                            <p class="text-sm text-neutral-600">Welcome back, {{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm text-neutral-600">Today's Schedule</p>
                            <p class="text-sm font-medium text-neutral-800">{{ date('M d, Y') }}</p>
                        </div>
                        <div class="h-10 w-10 bg-gradient-to-br from-blue-400 to-indigo-400 rounded-full flex items-center justify-center">
                            <span class="text-white font-medium text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Today's Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Today's Appointments -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg hover:shadow-pink-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-neutral-600">Today's Appointments</p>
                            <p class="text-3xl font-bold text-neutral-800">8</p>
                            <p class="text-sm text-blue-600 flex items-center mt-1">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Next: 2:00 PM
                            </p>
                        </div>
                        <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Completed Today -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg hover:shadow-pink-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-neutral-600">Completed Today</p>
                            <p class="text-3xl font-bold text-neutral-800">5</p>
                            <p class="text-sm text-green-600 flex items-center mt-1">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                62% completion rate
                            </p>
                        </div>
                        <div class="h-12 w-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending Tasks -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg hover:shadow-pink-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-neutral-600">Pending Tasks</p>
                            <p class="text-3xl font-bold text-neutral-800">3</p>
                            <p class="text-sm text-yellow-600 flex items-center mt-1">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                2 follow-ups needed
                            </p>
                        </div>
                        <div class="h-12 w-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Client Satisfaction -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg hover:shadow-pink-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-neutral-600">Client Rating</p>
                            <p class="text-3xl font-bold text-neutral-800">4.8</p>
                            <p class="text-sm text-pink-600 flex items-center mt-1">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                                Excellent feedback
                            </p>
                        </div>
                        <div class="h-12 w-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Today's Schedule -->
                <div class="lg:col-span-2">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-neutral-800">Today's Schedule</h3>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1 text-xs font-medium text-pink-600 bg-pink-100 rounded-full">All</button>
                                <button class="px-3 py-1 text-xs font-medium text-neutral-600 hover:text-pink-600">Upcoming</button>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-pink-50 rounded-xl border border-pink-100">
                                <div class="flex items-center space-x-4">
                                    <div class="h-10 w-10 bg-gradient-to-br from-pink-400 to-rose-400 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">JD</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-neutral-800">Jane Doe</p>
                                        <p class="text-sm text-neutral-600">Facial Treatment - 60 min</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-neutral-800">2:00 PM</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Confirmed
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div class="flex items-center space-x-4">
                                    <div class="h-10 w-10 bg-gradient-to-br from-blue-400 to-indigo-400 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">JS</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-neutral-800">John Smith</p>
                                        <p class="text-sm text-neutral-600">Massage Therapy - 90 min</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-neutral-800">3:30 PM</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-purple-50 rounded-xl border border-purple-100">
                                <div class="flex items-center space-x-4">
                                    <div class="h-10 w-10 bg-gradient-to-br from-purple-400 to-violet-400 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">MJ</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-neutral-800">Mary Johnson</p>
                                        <p class="text-sm text-neutral-600">Skin Consultation - 30 min</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-neutral-800">5:00 PM</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Confirmed
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions & Messages -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg">
                        <h3 class="text-lg font-semibold text-neutral-800 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="#" class="flex items-center p-3 bg-pink-50 hover:bg-pink-100 rounded-xl transition-colors duration-200">
                                <div class="h-8 w-8 bg-gradient-to-br from-pink-500 to-rose-500 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-neutral-700">Check Schedule</span>
                            </a>
                            <a href="#" class="flex items-center p-3 bg-pink-50 hover:bg-pink-100 rounded-xl transition-colors duration-200">
                                <div class="h-8 w-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-neutral-700">View Clients</span>
                            </a>
                            <a href="#" class="flex items-center p-3 bg-pink-50 hover:bg-pink-100 rounded-xl transition-colors duration-200">
                                <div class="h-8 w-8 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-neutral-700">Services</span>
                            </a>
                            <a href="#" class="flex items-center p-3 bg-pink-50 hover:bg-pink-100 rounded-xl transition-colors duration-200">
                                <div class="h-8 w-8 bg-gradient-to-br from-purple-500 to-violet-500 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-neutral-700">Messages</span>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Messages -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-pink-lg">
                        <h3 class="text-lg font-semibold text-neutral-800 mb-4">Recent Messages</h3>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3 p-3 bg-pink-50 rounded-xl">
                                <div class="h-8 w-8 bg-gradient-to-br from-pink-400 to-rose-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-white font-medium text-xs">JD</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-neutral-800">Jane Doe</p>
                                    <p class="text-xs text-neutral-600 truncate">Thank you for the amazing facial treatment!</p>
                                    <p class="text-xs text-neutral-500">2 hours ago</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-xl">
                                <div class="h-8 w-8 bg-gradient-to-br from-blue-400 to-indigo-400 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-white font-medium text-xs">JS</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-neutral-800">John Smith</p>
                                    <p class="text-xs text-neutral-600 truncate">Can we reschedule tomorrow's appointment?</p>
                                    <p class="text-xs text-neutral-500">4 hours ago</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="#" class="text-sm text-pink-600 hover:text-pink-700 font-medium">View all messages</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
