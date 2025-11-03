<div>

<div class="min-h-screen bg-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
            {{-- Header Section with Gradient --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white">
                <h2 class="text-3xl font-bold text-center">{{ $hall->name }}</h2>
                <p class="text-center text-blue-100 mt-2">الوسائط والتفاصيل</p>
            </div>

            <div class="p-6 lg:p-8">
                {{-- Videos Section --}}
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">مقاطع الفيديو</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($hall->getMedia('videos') as $video)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden
                             transform transition duration-300 hover:scale-105">
                                <div class="relative aspect-video">
                                    <video
                                        class="w-full h-full object-cover"
                                        controls
                                        preload="metadata">
                                        <source src="{{ $video->getUrl() }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <div class="p-4 bg-gray-50">
                                    <p class="text-sm font-semibold text-gray-700">{{ $video->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $video->human_readable_size }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(!$hall->getMedia('videos')->count())
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                 stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-gray-500">لا توجد مقاطع فيديو متاحة</p>
                        </div>
                    @endif
                </div>

                {{-- Images Section --}}
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">الصور</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($hall->getMedia('gallery') as $photo)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden
                            transform transition duration-300 hover:scale-105">
                                <img
                                    src="{{ $photo->getUrl() }}"
                                    alt="{{ $photo->name }}"
                                    class="w-full h-48 object-cover"
                                >
                            </div>
                        @endforeach
                    </div>
                    @if(!$hall->getMedia('gallery')->count())
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                 d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-gray-500">لا توجد صور متاحة</p>
                        </div>
                    @endif
                </div>

                {{-- Notes Section --}}
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">التفاصيل</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-8 shadow-inner">
                        <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $hall->about_halls }}</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-8 flex justify-center space-x-4">
                    <x-filament::button
                        tag="a"
                        href="{{ url('app/org/'.$hall->entity_id.'/hallsys/hall-bookings/create', ['hall_id' => $hall->id]) }}"
                        color="primary"
                        class="px-6">
                        احجز الأن
                    </x-filament::button>

                    <x-filament::button
                        tag="a"
                        href="{{ url()->previous() }}"
                        color="primary"
                        class="px-6">
                        رجوع
                    </x-filament::button>
                </div>

            </div>
        </div>
    </div>
</div>
</div>
