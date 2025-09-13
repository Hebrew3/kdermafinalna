<x-app-layout>
<x-mobile-header />

    <!-- Include Admin Sidebar -->
    <x-admin-sidebar />

    <!-- Main Content -->
    <div class="lg:ml-64">
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Appointments Management</h1>
                <p class="text-gray-600 mt-2">View and manage all appointments</p>
            </div>

            <!-- Appointments Content -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">All Appointments</h2>
                    <button class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Schedule New Appointment
                    </button>
                </div>

                <!-- Appointments Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Staff</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Jessica Williams</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Facial Treatment</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 15, 2024 - 10:00 AM</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Emily Chen</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Confirmed</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-pink-600 hover:text-pink-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Cancel</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">David Brown</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Skin Consultation</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 16, 2024 - 2:00 PM</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Michael Rodriguez</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-pink-600 hover:text-pink-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Cancel</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Lisa Davis</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Laser Treatment</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 17, 2024 - 11:30 AM</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Emily Chen</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Completed</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-pink-600 hover:text-pink-900 mr-3">View</button>
                                    <button class="text-gray-600 hover:text-gray-900">Invoice</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
