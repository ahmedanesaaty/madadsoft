<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Header -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900">مرحباً بك في {{ $entityName }}</h1>
            <p class="text-lg text-gray-600 mt-2">اختر النظام الذي تريد طلب ترخيص له</p>
        </div>

        @if($pendingRequests > 0)
        <!-- Pending Requests Notice -->
        <x-filament::section>
            <x-slot name="heading">طلبات معلقة</x-slot>
            <div class="flex items-center space-x-2 space-x-reverse">
                <x-heroicon-o-clock class="h-5 w-5 text-yellow-500" />
                <p class="text-sm text-gray-600">
                    لديك {{ $pendingRequests }} {{ $pendingRequests == 1 ? 'طلب معلق' : 'طلبات معلقة' }}.
                    سيتم إشعارك فور الموافقة عليها.
                </p>
            </div>
        </x-filament::section>
        @endif

        @if(count($availableModules) > 0)
        <!-- Available Systems -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableModules as $module)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold ml-3">
                            {{ substr($module['label'], 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $module['label'] }}</h3>
                        </div>
                    </div>
                    
                    <p class="text-sm text-gray-600 mb-4">{{ $module['description'] }}</p>
                    
                    <div class="text-center">
                        {{ ($this->getAction('request_' . $module['value'])) }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- No Available Systems -->
        <div class="text-center py-12">
            <x-heroicon-o-check-circle class="mx-auto h-16 w-16 text-green-500" />
            <h3 class="mt-4 text-lg font-medium text-gray-900">تم طلب جميع الأنظمة المتاحة</h3>
            <p class="mt-2 text-gray-500">
                لقد قمت بطلب جميع الأنظمة المتاحة. 
                @if($pendingRequests > 0)
                انتظر موافقة الإدارة على طلباتك.
                @else
                تواصل مع الإدارة للحصول على أنظمة إضافية.
                @endif
            </p>
        </div>
        @endif

        <!-- Instructions -->
        <x-filament::section>
            <x-slot name="heading">تعليمات</x-slot>
            <div class="space-y-2 text-sm text-gray-600">
                <p>• اختر النظام الذي تحتاجه لعملك</p>
                <p>• اكتب سبب واضح لطلب النظام</p>
                <p>• سيتم مراجعة طلبك من قبل الإدارة خلال 24 ساعة</p>
                <p>• ستحصل على إشعار فور الموافقة على الطلب</p>
            </div>
        </x-filament::section>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('toggle-theme', () => {
                const root = document.documentElement;
                root.classList.toggle('dark');
                localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
            });
        });

        // تطبيق الثيم المحفوظ
        (function() {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <x-filament-actions::modals />
</x-filament-panels::page>
