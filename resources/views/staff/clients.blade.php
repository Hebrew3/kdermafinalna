<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'K-Derma') }} - Clients</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Include Mobile Header -->
    <x-mobile-header />

    <!-- Include Staff Sidebar -->
    <x-staff-sidebar />

    <!-- Main Content -->
    <div class="lg:ml-64">
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Client Management</h1>
                <p class="text-gray-600 mt-2">Manage your client relationships</p>
            </div>

            <!-- Clients Content -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">My Clients</h2>
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Add New Client
                    </button>
                </div>

                <!-- Clients Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Client Card 1 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                JW
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-800">Jessica Williams</h3>
                                <p class="text-sm text-gray-600">Regular Client</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Visit:</span>
                                <span class="text-gray-800">Sep 10, 2024</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Visits:</span>
                                <span class="text-gray-800">12</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Next Appointment:</span>
                                <span class="text-blue-600">Sep 15, 2024</span>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                View Profile
                            </button>
                            <button class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                Message
                            </button>
                        </div>
                    </div>

                    <!-- Client Card 2 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">
                                DB
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-800">David Brown</h3>
                                <p class="text-sm text-gray-600">New Client</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Visit:</span>
                                <span class="text-gray-800">Sep 8, 2024</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Visits:</span>
                                <span class="text-gray-800">3</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Next Appointment:</span>
                                <span class="text-blue-600">Sep 16, 2024</span>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                View Profile
                            </button>
                            <button class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                Message
                            </button>
                        </div>
                    </div>

                    <!-- Client Card 3 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 bg-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                LD
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-800">Lisa Davis</h3>
                                <p class="text-sm text-gray-600">VIP Client</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Visit:</span>
                                <span class="text-gray-800">Sep 12, 2024</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Visits:</span>
                                <span class="text-gray-800">25</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Next Appointment:</span>
                                <span class="text-blue-600">Sep 17, 2024</span>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                View Profile
                            </button>
                            <button class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-lg text-sm transition-colors duration-200">
                                Message
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
