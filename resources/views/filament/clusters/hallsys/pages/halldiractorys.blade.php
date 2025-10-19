<x-filament::page>
    <div class="space-y-6" dir="rtl">
        <div class="bg-white dark:bg-gray-900 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">لوحة إدارة القاعات</h2>
            <p class="text-gray-600 dark:text-gray-300">الوصول السريع لكل ما يخص القاعات والحجوزات.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ \App\Filament\Clusters\Hallsys\Resources\HallsResource::getUrl() }}" class="p-5 rounded-xl bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800 hover:bg-purple-100 dark:hover:bg-purple-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">القاعات</div>
                <div class="text-xs text-purple-600">إدارة القاعات</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Hallsys\Resources\HallBookingResource::getUrl() }}" class="p-5 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">حجوزات القاعات</div>
                <div class="text-xs text-emerald-600">إدارة الحجوزات</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Hallsys\Resources\BookingPriceResource::getUrl() }}" class="p-5 rounded-xl bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 hover:bg-amber-100 dark:hover:bg-amber-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">أسعار الحجز</div>
                <div class="text-xs text-amber-600">التسعير</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Hallsys\Resources\BookingCondationResource::getUrl() }}" class="p-5 rounded-xl bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-200 dark:border-cyan-800 hover:bg-cyan-100 dark:hover:bg-cyan-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">شروط الحجز</div>
                <div class="text-xs text-cyan-600">السياسات</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Hallsys\Resources\InsuranceResource::getUrl() }}" class="p-5 rounded-xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">التأمين</div>
                <div class="text-xs text-rose-600">حماية الحجز</div>
            </a>
            <a href="{{ route('hall.media', [ 'entity_id' => auth('accounts')->user()?->current_team_id, 'hall' => 1 ]) }}" class="p-5 rounded-xl bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">وسائط القاعات</div>
                <div class="text-xs text-blue-600">صور وفيديو</div>
            </a>
        </div>
    </div>
</x-filament::page>
