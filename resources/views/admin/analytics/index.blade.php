<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'K-Derma') }} - Analytics</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Include Mobile Header -->
    <x-mobile-header />

    <!-- Include Admin Sidebar -->
    <x-admin-sidebar />

    <!-- Main Content -->
    <div class="lg:ml-64">
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Analytics Dashboard</h1>
                <p class="text-gray-600 mt-2">Business insights and performance metrics</p>
            </div>

            <!-- Analytics Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Revenue Chart -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Monthly Revenue</h2>
                    <div class="h-64 bg-gradient-to-br from-pink-50 to-rose-50 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-pink-600 mb-2">$24,580</div>
                            <div class="text-gray-600">This Month</div>
                            <div class="text-green-600 text-sm mt-2">↑ 12% from last month</div>
                        </div>
                    </div>
                </div>

                <!-- Appointments Chart -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Appointments</h2>
                    <div class="h-64 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">156</div>
                            <div class="text-gray-600">This Month</div>
                            <div class="text-green-600 text-sm mt-2">↑ 8% from last month</div>
                        </div>
                    </div>
                </div>

                <!-- Top Services -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Top Services</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-pink-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Facial Treatment</div>
                                <div class="text-sm text-gray-600">45 bookings</div>
                            </div>
                            <div class="text-lg font-bold text-pink-600">$5,400</div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Skin Consultation</div>
                                <div class="text-sm text-gray-600">38 bookings</div>
                            </div>
                            <div class="text-lg font-bold text-blue-600">$3,040</div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Laser Treatment</div>
                                <div class="text-sm text-gray-600">22 bookings</div>
                            </div>
                            <div class="text-lg font-bold text-green-600">$6,600</div>
                        </div>
                    </div>
                </div>

                <!-- Staff Performance -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Staff Performance</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-pink-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Emily Chen</div>
                                <div class="text-sm text-gray-600">Senior Aesthetician</div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-pink-600">42</div>
                                <div class="text-sm text-gray-600">appointments</div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Michael Rodriguez</div>
                                <div class="text-sm text-gray-600">Aesthetician</div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-blue-600">38</div>
                                <div class="text-sm text-gray-600">appointments</div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-800">Sarah Johnson</div>
                                <div class="text-sm text-gray-600">Laser Specialist</div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-green-600">28</div>
                                <div class="text-sm text-gray-600">appointments</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
