<x-app-layout>
    <x-mobile-header />

    <!-- Include Admin Sidebar -->
    <x-admin-sidebar />

    <!-- Main Content -->
    <div class="lg:ml-64">
        <div class="p-8">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $service->name }}</h1>
                        <p class="text-gray-600 mt-2">Service Details and Information</p>
                    </div>

                    <div class="flex space-x-3">
                        <a href="{{ route('admin.services.edit', $service) }}"
                           class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Edit Service
                        </a>
                        <a href="{{ route('admin.services.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Back to Services
                        </a>
                    </div>
                </div>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Service Images -->
                    @if($service->image || ($service->gallery_images && count($service->gallery_images) > 0))
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Service Images</h2>

                            @if($service->image)
                                <div class="mb-6">
                                    <h3 class="text-lg font-medium text-gray-700 mb-3">Main Image</h3>
                                    <img src="{{ $service->image_url }}"
                                         alt="{{ $service->name }}"
                                         class="w-full h-64 object-cover rounded-lg">
                                </div>
                            @endif

                            @if($service->gallery_images && count($service->gallery_images) > 0)
                                <div>
                                    <h3 class="text-lg font-medium text-gray-700 mb-3">Gallery Images</h3>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        @foreach($service->gallery_image_urls as $index => $imageUrl)
                                            <div class="relative group">
                                                <img src="{{ $imageUrl }}"
                                                     alt="Gallery image {{ $index + 1 }}"
                                                     class="w-full h-32 object-cover rounded-lg">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-200 rounded-lg flex items-center justify-center">
                                                    <span class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 text-sm">
                                                        Image {{ $index + 1 }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Service Description -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Description</h2>
                        <div class="prose max-w-none">
                            <p class="text-gray-700 leading-relaxed">{{ $service->description }}</p>
                        </div>
                    </div>

                    <!-- Service Details -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Service Details</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Category</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ ucfirst($service->category) }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Duration</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $service->formatted_duration }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Price</h3>
                                <p class="mt-1 text-2xl font-bold text-pink-600">{{ $service->formatted_price }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Sort Order</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $service->sort_order }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tags -->
                    @if($service->tags && count($service->tags) > 0)
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Tags</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($service->tags as $tag)
                                    <span class="px-3 py-1 bg-pink-100 text-pink-800 rounded-full text-sm">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- SEO Information -->
                    @if($service->meta_title || $service->meta_description)
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">SEO Information</h2>

                            @if($service->meta_title)
                                <div class="mb-4">
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Meta Title</h3>
                                    <p class="mt-1 text-gray-900">{{ $service->meta_title }}</p>
                                </div>
                            @endif

                            @if($service->meta_description)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Meta Description</h3>
                                    <p class="mt-1 text-gray-900">{{ $service->meta_description }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Service Status -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Service Status</h2>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Status</span>
                                <span class="px-3 py-1 rounded-full text-sm {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Featured</span>
                                <span class="px-3 py-1 rounded-full text-sm {{ $service->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $service->is_featured ? 'Yes' : 'No' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-2">
                            <!-- Toggle Status -->
                            <form method="POST" action="{{ route('admin.services.toggle-status', $service) }}" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-2 {{ $service->is_active ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} text-white rounded-lg transition-colors duration-200">
                                    {{ $service->is_active ? 'Deactivate Service' : 'Activate Service' }}
                                </button>
                            </form>

                            <!-- Toggle Featured -->
                            <form method="POST" action="{{ route('admin.services.toggle-featured', $service) }}" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-2 {{ $service->is_featured ? 'bg-gray-500 hover:bg-gray-600' : 'bg-yellow-500 hover:bg-yellow-600' }} text-white rounded-lg transition-colors duration-200">
                                    {{ $service->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Service Information -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Service Information</h2>

                        <div class="space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Created</span>
                                <p class="text-sm text-gray-900">{{ $service->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>

                            <div>
                                <span class="text-sm font-medium text-gray-500">Last Updated</span>
                                <p class="text-sm text-gray-900">{{ $service->updated_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>

                            <div>
                                <span class="text-sm font-medium text-gray-500">Service ID</span>
                                <p class="text-sm text-gray-900">#{{ $service->id }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>

                        <div class="space-y-3">
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="block w-full px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white text-center rounded-lg transition-colors duration-200">
                                Edit Service
                            </a>

                            <a href="{{ route('admin.services.index') }}"
                               class="block w-full px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-center rounded-lg transition-colors duration-200">
                                View All Services
                            </a>

                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this service? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="block w-full px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors duration-200">
                                    Delete Service
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
