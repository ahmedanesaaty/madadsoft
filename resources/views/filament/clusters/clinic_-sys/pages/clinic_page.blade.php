<x-filament::page>
@livewireStyles

{{-- @livewire('RechargeBallance') --}}
 {{-- [
    'userid' => $userid,
]) --}}
{{-- clinic-filter-page --}}
{{-- @livewire('Clinicpagee') --}}
@livewire('ClinicFilterPage')
{{-- @livewire('Clinicpagee') --}}


{{-- @livewire('RechargeBallance', [
    'userid' => $userid,
]) --}}

@livewireScripts
    <!-- Search and Filter Section -->
    {{-- <div class="mb-6 bg-white p-4 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Search by Clinic Name -->
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input
                        type="search"
                        wire:model.debounce.500ms="search"
                        placeholder="Search by clinic name..."
                    />
                </x-filament::input.wrapper>
            </div>

            <!-- Filter by Specialization -->
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.select
                        wire:model="selectedSpecialization"
                        :options="$this->specializations"
                        placeholder="Filter by specialization"
                    />
                </x-filament::input.wrapper>
            </div>

            <!-- Filter by Address -->
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.select
                        wire:model="selectedAddress"
                        :options="$this->addresses"
                        placeholder="Filter by address"
                    />
                </x-filament::input.wrapper>
            </div>
        </div>
    </div>
    <!-- Rest of your existing clinics grid code remains the same -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($this->filteredClinics as $clinic)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                @if($clinic->image)
                    <img src="{{ asset('storage/' . $clinic->image) }}"
                         class="w-full h-48 object-cover">
                @endif

                <div class="p-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold">Cl. {{ $clinic->clinic_name }}</h3>
                        <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                            <!-- Available -->
                        </span>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold">Dr. {{ $clinic->doctor_name }}</h3>
                        <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                            Available
                        </span>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold">التخصص. </h3>
                        <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                        {{ $clinic->Specialization }}
                        </span>
                    </div>

                    <div class="space-y-2 text-sm">
                        <div class="flex items-center text-gray-600">
                            <x-heroicon-o-phone class="w-4 h-4 mr-2"/>
                            {{ $clinic->phone }}
                        </div>
                        <div class="flex items-center text-gray-600">
                            <x-heroicon-o-map-pin class="w-4 h-4 mr-2"/>
                            {{ $clinic->Address }}
                        </div>
                    </div>

                    @if($clinic->notes)
                        <div class="mt-4">
                            <h4 class="font-semibold mb-1">About</h4>
                            <p class="text-sm text-gray-600">{{ Str::limit($clinic->notes, 100) }}</p>
                        </div>
                    @endif

                    <!-- Latest Booking Times -->
                    <div class="mt-4">
                        <h4 class="font-semibold mb-2">أوقات الدوام</h4>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($clinic->clinic_booking()->latest()->take(3)->get() as $booking)
                                <div class="text-xs bg-gray-100 rounded p-2 text-center">
                                    {{ \Carbon\Carbon::parse($booking->fromtime)->format('h:i A') }}
                                    ألى
                                    {{ \Carbon\Carbon::parse($booking->to_time)->format('h:i A') }}
                                </div>
                                @if($booking->has_shift_2)
                                <div class="text-xs bg-gray-100 rounded p-2 text-center">
                                    {{ \Carbon\Carbon::parse($booking->shift2_frometime)->format('h:i A') }}
                                    ألى
                                    {{ \Carbon\Carbon::parse($booking->shift2_totime)->format('h:i A') }}
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 flex justify-center space-x-2">
                        <x-filament::button
                            tag="a"
                            href="{{ url('admin/clinic-sys/booking-users/create', ['clinic_id' => $clinic->id]) }}"
                            color="primary"
                            size="sm" >
                           حجز موعد
                        </x-filament::button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-8">
                <div class="text-gray-500">No clinics found matching your criteria</div>
            </div>
        @endforelse
    </div> --}}
</x-filament::page>
