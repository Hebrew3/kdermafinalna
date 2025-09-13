<x-app-layout>
    <x-mobile-header />

    <!-- Include Admin Sidebar -->
    <x-admin-sidebar />

    <!-- Main Content -->
    <div class="lg:ml-64">
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Services Management</h1>
                <p class="text-gray-600 mt-2">Manage all available services and treatments</p>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Services Content -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">All Services</h2>
                        <p class="text-sm text-gray-600 mt-1">Total: {{ $services->total() }} services</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('admin.services.export', request()->query()) }}"
                           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 text-center">
                            Export CSV
                        </a>
                        <a href="{{ route('admin.services.create') }}"
                           class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 text-center">
                            Add New Service
                        </a>
                    </div>
                </div>

                <!-- Search and Filter Form -->
                <form method="GET" action="{{ route('admin.services.index') }}" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text"
                                   id="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search services..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select id="category"
                                    name="category"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                                        {{ ucfirst($category) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select id="status"
                                    name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <!-- Featured Filter -->
                        <div>
                            <label for="featured" class="block text-sm font-medium text-gray-700 mb-1">Featured</label>
                            <select id="featured"
                                    name="featured"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                                <option value="">All Services</option>
                                <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>Featured Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mt-4">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.services.index') }}"
                           class="text-gray-500 hover:text-gray-700 text-sm">
                            Clear Filters
                        </a>
                    </div>
                </form>

                <!-- Services Grid -->
                @if($services->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($services as $service)
                            <div class="bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl p-6 border border-pink-100 hover:shadow-lg transition-shadow duration-200">
                                <!-- Service Image -->
                                @if($service->image)
                                    <div class="mb-4">
                                        <img src="{{ $service->image_url }}"
                                             alt="{{ $service->name }}"
                                             class="w-full h-48 object-cover rounded-lg">
                                    </div>
                                @endif

                                <!-- Service Info -->
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $service->name }}</h3>
                                    <span class="text-2xl font-bold text-pink-600">{{ $service->formatted_price }}</span>
                                </div>

                                <p class="text-gray-600 text-sm mb-4">
                                    {{ $service->short_description ?: Str::limit($service->description, 100) }}
                                </p>

                                <!-- Service Details -->
                                <div class="space-y-2 mb-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Duration:</span>
                                        <span class="text-gray-700">{{ $service->formatted_duration }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Category:</span>
                                        <span class="text-gray-700">{{ ucfirst($service->category) }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Status:</span>
                                        <span class="px-2 py-1 rounded-full text-xs {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    @if($service->is_featured)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-500">Featured:</span>
                                            <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">⭐ Featured</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-between items-center">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.services.show', $service) }}"
                                           class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                                        <a href="{{ route('admin.services.edit', $service) }}"
                                           class="text-pink-600 hover:text-pink-800 text-sm">Edit</a>
                                    </div>

                                    <div class="flex space-x-1">
                                        <!-- Toggle Status -->
                                        <form method="POST" action="{{ route('admin.services.toggle-status', $service) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-sm {{ $service->is_active ? 'text-orange-600 hover:text-orange-800' : 'text-green-600 hover:text-green-800' }}">
                                                {{ $service->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <!-- Toggle Featured -->
                                        <form method="POST" action="{{ route('admin.services.toggle-featured', $service) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-sm {{ $service->is_featured ? 'text-gray-600 hover:text-gray-800' : 'text-yellow-600 hover:text-yellow-800' }}">
                                                {{ $service->is_featured ? 'Unfeature' : 'Feature' }}
                                            </button>
                                        </form>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                              class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this service?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $services->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="text-gray-400 text-6xl mb-4">🔍</div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No services found</h3>
                        <p class="text-gray-500 mb-6">Try adjusting your search criteria or add a new service.</p>
                        <a href="{{ route('admin.services.create') }}"
                           class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                            Add First Service
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
