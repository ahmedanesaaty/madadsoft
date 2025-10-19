<x-filament-panels::page>
    <div class="space-y-6" dir="rtl">
        <div class="bg-white dark:bg-gray-900 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">لوحة العيادات</h2>
            <p class="text-gray-600 dark:text-gray-300">كل الواجهات المتعلقة بالعيادات والحجوزات.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ \App\Filament\Clusters\Clinic_Sys\Resources\ClinicsResource::getUrl() }}" class="p-5 rounded-xl bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">المراكز</div>
                <div class="text-xs text-blue-600">إدارة المراكز</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Clinic_Sys\Resources\ClinicBookingResource::getUrl() }}" class="p-5 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">حجوزات العيادات</div>
                <div class="text-xs text-emerald-600">إدارة الحجوزات</div>
            </a>
            <a href="{{ \App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource::getUrl() }}" class="p-5 rounded-xl bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800 hover:bg-purple-100 dark:hover:bg-purple-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">حجوزات العملاء</div>
                <div class="text-xs text-purple-600">إدارة حجوزات العملاء</div>
            </a>
        </div>
    </div>
</x-filament-panels::page>


