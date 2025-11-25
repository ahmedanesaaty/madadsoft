<x-filament-panels::page>
    <div class="space-y-6">

        {{-- عنوان أعلى الصفحة --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-gray-50">
                    لوحة الإدارة الرئيسية
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    عرض سريع للشركات والأنظمة المرخَّصة لها في النظام.
                </p>
            </div>

            {{-- ملخص بسيط على اليمين --}}
            <div class="flex items-center gap-3 text-xs">
                <div class="rounded-2xl bg-primary-50 text-primary-800 dark:bg-primary-900/40 dark:text-primary-100 px-3 py-2">
                    <div class="text-[10px] opacity-70">
                        إجمالي الشركات
                    </div>
                    <div class="text-base font-semibold text-end">
                        {{ $this->companies?->count() ?? 0 }}
                    </div>
                </div>

                <div class="rounded-2xl bg-emerald-50 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-100 px-3 py-2">
                    <div class="text-[10px] opacity-70">
                        شركات لديها أنظمة مفعَّلة
                    </div>
                    <div class="text-base font-semibold text-end">
                        {{ $this->companies?->filter(fn ($e) => $e->moduleRequests->isNotEmpty())->count() ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

        {{-- شبكة الكروت --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

            @forelse(($this->companies ?? []) as $entity)
                @php
                    // نضمن عدم تكرار نفس النظام أكثر من مرّة لنفس الشركة
                    $modules = $entity->moduleRequests->unique('module');
                @endphp

                <div class="rounded-2xl border border-gray-200/70 dark:border-gray-700/70 bg-white/70 dark:bg-gray-900/60 shadow-sm p-4 flex flex-col gap-3">

                    {{-- رأس الكرت: اسم الشركة + عدد الأنظمة --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="space-y-0.5">
                            <h3 class="font-semibold text-base md:text-lg leading-snug text-gray-900 dark:text-gray-100">
                                {{ $entity->name ?? ('شركة #' . $entity->id) }}
                            </h3>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                معرف الكيان: {{ $entity->id }}
                            </p>
                        </div>

                        <div class="rounded-full bg-sky-50 dark:bg-sky-900/40 text-sky-700 dark:text-sky-100 px-2.5 py-1 text-[11px] leading-none">
                            @if($modules->count())
                                {{ $modules->count() }} نظام مفعَّل
                            @else
                                بدون أنظمة مفعَّلة
                            @endif
                        </div>
                    </div>

                    {{-- قائمة الأنظمة المرخَّصة كـ "بادجات" --}}
                    @if($modules->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5 mt-1">
                            @foreach($modules as $mr)
                                @php
                                    $state = $mr->module;

                                    if ($state instanceof \App\Enums\SystemModule) {
                                        // Enum جاهز
                                        $label = $state->getLabel();
                                    } elseif (is_string($state) || is_int($state)) {
                                        // قيمة نصية من القاعدة
                                        $label = \App\Enums\SystemModule::from($state)->getLabel();
                                    } else {
                                        // احتياط فقط لو القيمة غريبة
                                        $label = (string) $state;
                                    }
                                @endphp

                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-100 px-2.5 py-0.5 text-[11px]">
                                    <x-filament::icon icon="heroicon-o-check-circle" class="w-3 h-3" />
                                    {{ $label }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-1 text-[12px] text-gray-500 dark:text-gray-400">
                            لم يتم تفعيل أي نظام لهذه الشركة حتى الآن.
                        </p>
                    @endif

                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-16 text-sm text-gray-500 dark:text-gray-400">
                    <x-filament::icon icon="heroicon-o-building-office-2" class="w-10 h-10 mb-3 opacity-60" />
                    لا توجد شركات مسجَّلة حتى الآن.
                </div>
            @endforelse

        </div>
    </div>
</x-filament-panels::page>
