<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'K-Derma') }} - Services</title>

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
                <h1 class="text-3xl font-bold text-gray-900">Available Services</h1>
                <p class="text-gray-600 mt-2">View all services you can provide</p>
            </div>

            <!-- Services Content -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Service Card 1 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Facial Treatment</h3>
                            <span class="text-2xl font-bold text-blue-600">$120</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Deep cleansing facial with hydrating mask and massage</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Duration: 60 min</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                        </div>
                    </div>

                    <!-- Service Card 2 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Skin Consultation</h3>
                            <span class="text-2xl font-bold text-blue-600">$80</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Professional skin analysis and personalized treatment plan</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Duration: 30 min</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                        </div>
                    </div>

                    <!-- Service Card 3 -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Microdermabrasion</h3>
                            <span class="text-2xl font-bold text-blue-600">$150</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Gentle exfoliation for smoother skin</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Duration: 40 min</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
