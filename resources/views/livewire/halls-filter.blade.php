<div>
    @php
    
    @endphp
    <div class="mb-6">
        <div class="max-w-xl flex items-center space-x-2">
            <input type="text" wire:model="searchTerm"
                   class="border-gray-300 focus:border-indigo-500 block
                   w-full pl-3 pr-3 py-2 rounded-md shadow-sm focus:ring-indigo-500
                   focus:outline-none sm:text-sm"
                   placeholder="ابحث عن أي قاعة بالأسم والعنوان" />

            <x-filament::button wire:click="gethallsProperty" color="primary">
                بحث
            </x-filament::button>
        </div>
        <br>
        <br>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
        @foreach($this->halls as $hall)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                @if($hall->getFirstMediaUrl('photo'))
                    <img src="{{ $hall->getFirstMediaUrl('photo') }}"
                         alt="{{ $hall->name }}"
                         class="w-full h-48 object-cover">
                @endif

                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">{{ $hall->name }}</h3>

                    <div class="space-y-2 text-sm">
                        <p><strong>العنوان:</strong> {{ $hall->address }}, {{ $hall->city }}</p>
                        <p><strong>رقم التواصل:</strong> {{ $hall->mobile }}</p>
                        <p><strong>الشخص المسؤول:</strong> {{ $hall->contact_person }}</p>
                    </div>

                    <div class="mt-4">
                        <h4 class="font-semibold mb-1">تفاصيل</h4>
                        <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($hall->about_halls, 150) }}</p>
                    </div>

                    <div class="mt-4 flex justify-between">
                        <x-filament::button
                            tag="a"
                            href="{{ url('app/org/'.$hall->entity_id.'/hallsys/hall-media', $hall->id) }}"
                            color="primary">
                              الصور والفيديوهات
                        </x-filament::button>

                        <x-filament::button
                            tag="a"
                            href="{{ url('app/org/'.$hall->entity_id.'/hallsys/hall-bookings/create', ['hall_id' => $hall->id]) }}"
                            color="primary">
                            احجز الأن
                        </x-filament::button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
