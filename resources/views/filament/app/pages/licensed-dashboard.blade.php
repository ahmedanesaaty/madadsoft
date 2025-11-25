<x-filament-panels::page>
    <div class="space-y-6" x-data="{
        q: '',
        match(text) {
            if (!this.q) return true
            const t = (text || '').toString().toLowerCase()
            const k = this.q.toLowerCase()
            return t.includes(k)
        }
    }">

        <!-- ==========================
             Avatar + العنوان
             ========================== -->
        <div class="flex items-center gap-4 mb-6">

            <!-- زر قابل للنقر لفتح إعداد الشركة -->
            <button type="button"
                    wire:click="openCompanySettings"
                    class="flex-shrink-0 focus:outline-none"
                    title="تعديل بيانات الشركة (الشعار والاسم)">
                @if($avatarImage)
                    <!-- صورة الشعار داخل دائرة -->
                    <div style="
                        width:70px;
                        height:70px;
                        border-radius:50%;
                        overflow:hidden;
                        border:3px solid #eee;
                    ">
                        <img src="{{ $avatarImage }}"
                             style="width:100%; height:100%; object-fit:cover;">
                    </div>
                @else
                    <!-- أول حرفين داخل دائرة ملونة -->
                    <div style="
                        width:70px;
                        height:70px;
                        border-radius:50%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:28px;
                        font-weight:bold;
                        color:white;
                        background: {{ $avatarColor }};
                    ">
                        {{ $avatarInitials }}
                    </div>
                @endif
            </button>

            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $entityName }}
                </h1>
                <p class="text-gray-600 dark:text-gray-300">لوحة التحكم الرئيسية</p>
            </div>

        </div>

        <!-- شريط البحث -->
        <div class="flex items-center gap-3">
            <div class="relative w-full">
                <input
                    x-model="q"
                    type="search"
                    dir="rtl"
                    placeholder="ابحث عن نظام بالاسم أو الوصف..."
                    class="w-full rounded-2xl border border-gray-200 bg-white/80 px-4 py-3 text-sm
                           dark:border-white/10 dark:bg-white/5 focus:outline-none focus:ring-2
                           focus:ring-primary-500"
                />
                <div class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                    <x-filament::icon icon="heroicon-o-magnifying-glass" class="h-5 w-5 text-gray-400" />
                </div>
            </div>
        </div>

        <!-- الأنظمة المرخصة -->
        @if(count($modules) > 0)
            <x-filament::section>
                <x-slot name="heading">
                    الأنظمة المرخصة والمفعَّلة ({{ count($modules) }})
                </x-slot>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($modules as $i => $module)
                        @php
                            $modName   = (string)($module['name'] ?? '');
                            $modDesc   = (string)($module['description'] ?? '');
                            $remaining = $module['remaining_days'] ?? null;
                            $expires   = $module['expires_at'] ?? null;
                        @endphp

                        <div
                            x-show="match(`{{ $modName }} {{ $modDesc }}`)"
                            class="group relative overflow-hidden rounded-2xl border border-gray-200/70 dark:border-white/10
                                   bg-white/80 dark:bg-white/5 backdrop-blur transition
                                   hover:-translate-y-1 hover:shadow-2xl"
                            style="animation: cardFade .5s ease {{ 0.06 * $i }}s both;"
                        >
                            <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-30 transition"
                                 style="background:
                                        radial-gradient(140px 140px at 85% 10%, var(--fi-primary-500, #f97316), transparent 60%),
                                        radial-gradient(160px 160px at 10% 90%, rgba(16,185,129,.6), transparent 60%);">
                            </div>

                            <div class="relative p-6 space-y-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                            {{ $modName }}
                                        </h3>
                                        @if($modDesc)
                                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                                                {{ $modDesc }}
                                            </p>
                                        @endif
                                    </div>

                                    <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800
                                                 dark:bg-emerald-500/15 dark:text-emerald-200 px-3 py-1 text-xs font-medium">
                                        نظام مرخص
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs text-gray-800 dark:text-gray-100 mt-2">
                                    <div>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">
                                            تاريخ انتهاء الترخيص
                                        </span>
                                        <div class="font-semibold">
                                            {{ $expires ? \Carbon\Carbon::parse($expires)->format('Y-m-d') : 'غير محدد' }}
                                        </div>
                                    </div>

                                    <div>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">
                                            الأيام المتبقية
                                        </span>
                                        <div class="font-semibold">
                                            {{ $remaining !== null ? "$remaining يوم" : 'غير محدد' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 flex justify-end">
                                    <a href="#"
                                       class="text-xs font-medium text-primary-700 dark:text-primary-300 hover:underline">
                                        فتح النظام
                                    </a>
                                </div>
                            </div>

                            <div class="pointer-events-none absolute -inset-x-20 -top-1/2 rotate-12
                                        bg-gradient-to-r from-transparent via-white/30 to-transparent
                                        dark:via-white/10 h-56 translate-y-[-120%] group-hover:animate-shimmer">
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @endif

        <!-- الأنظمة المتاحة -->
        <x-filament::section>
            <x-slot name="heading">
                الأنظمة المتاحة (سيتم التوسع قريبًا)
            </x-slot>

            @php
                $allSystems = [
                    ['name' => 'النظام التجاري العام',     'desc' => 'المحاسبة العامة، المبيعات، المشتريات، المخزون'],
                    ['name' => 'حوالات الواتساب',          'desc' => 'إدارة حوالات ورسائل الواتساب المالية'],
                    ['name' => 'نظام محطات الوقود',        'desc' => 'إدارة محطات الوقود والوردّيات والخزانات'],
                    ['name' => 'نظام شركات الأدوية',       'desc' => 'توزيع الأدوية، الطلبيات، والشركات الطبية'],
                    ['name' => 'نظام المدارس والمعاهد',    'desc' => 'الطلاب، الرسوم، الحضور، والنتائج'],
                    ['name' => 'العيادات والمستوصفات',     'desc' => 'الحجوزات الطبية وملفات المرضى والمدفوعات'],
                    ['name' => 'نظام القاعات والمناسبات',  'desc' => 'حجوزات القاعات، المناسبات، والمواعيد'],
                ];

                $activeSystemNames = collect($modules)->pluck('name')->toArray();
            @endphp

            <div class="mb-3 text-xs text-gray-600 dark:text-gray-300">
                عدد الأنظمة المعرفة: <span class="font-semibold">{{ count($allSystems) }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($allSystems as $idx => $system)
                    @php
                        $isActive = in_array($system['name'], $activeSystemNames);
                        $sysName  = $system['name'];
                        $sysDesc  = $system['desc'];
                    @endphp

                    <div
                        x-show="match(`{{ $sysName }} {{ $sysDesc }}`)"
                        class="relative overflow-hidden rounded-2xl border
                               {{ $isActive ? 'border-emerald-400/50 ring-2 ring-emerald-500/40' : 'border-gray-200 dark:border-white/10' }}
                               bg-white/80 dark:bg-white/5 backdrop-blur p-5
                               transition hover:-translate-y-1 hover:shadow-2xl group"
                        style="animation: cardFade .5s.ease {{ 0.05 * $idx }}s both;"
                    >
                        <div class="relative flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold ml-2
                                        shadow-inner ring-1 ring-black/5 dark:ring-white/10"
                                 style="background:
                                        linear-gradient(135deg, rgba(0,0,0,.05), rgba(255,255,255,.05)),
                                        radial-gradient(circle at 30% 20%, rgba(255,255,255,.35), transparent 40%),
                                        linear-gradient(135deg, rgba(249,115,22,.85), rgba(16,185,129,.75));">
                                {{ $isActive ? '✓' : \Illuminate\Support\Str::substr($sysName, 0, 1) }}
                            </div>

                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 dark:text-white text-sm">
                                    {{ $sysName }}
                                </h4>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $sysDesc }}
                                </p>
                            </div>
                        </div>

                        <div class="relative mt-4 flex items-center justify-between">
                            @if($isActive)
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 text-emerald-800
                                              dark:bg-emerald-500/15 dark:text-emerald-200 px-3 py-1 text-xs">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-ping-slow"></span>
                                    مفعل لهذا الكيان
                                </span>
                            @else
                                <x-filament::button
                                    size="xs"
                                    color="gray"
                                    :href="\App\Filament\App\Resources\ModuleRequestResource::getUrl('create')"
                                    class="rounded-xl hover:-translate-y-0.5 transition"
                                >
                                    طلب ترخيص
                                </x-filament::button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-filament::section>

        @if($pendingRequests > 0)
            <x-filament::section>
                <x-slot name="heading">طلبات معلقة ({{ $pendingRequests }})</x-slot>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-2xl p-4">
                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                        لديك {{ $pendingRequests }} {{ $pendingRequests == 1 ? 'طلب معلق' : 'طلبات معلقة' }}.
                    </p>
                </div>
            </x-filament::section>
        @endif
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('toggle-theme', () => {
                const root = document.documentElement;
                root.classList.toggle('dark');
                const isDark = root.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');

                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: isDark ? 'تم تفعيل الثيم الداكن' : 'تم تفعيل الثيم الفاتح', type: 'success' }
                }));
            });
        });

        (function() {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>

    <style>
        @keyframes cardFade {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0%   { transform: translateY(-120%) rotate(12deg); }
            100% { transform: translateY(220%)  rotate(12deg); }
        }
        .animate-shimmer { animation: shimmer 1.4s ease-in-out forwards; }
        .animate-ping-slow { animation: ping 1.6s cubic-bezier(0, 0, 0.2, 1) infinite; }
        .animate-pulse-slow { animation: pulse 2.2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>

</x-filament-panels::page>
