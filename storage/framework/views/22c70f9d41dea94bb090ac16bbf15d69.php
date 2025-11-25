<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
                <!--[if BLOCK]><![endif]--><?php if($avatarImage): ?>
                    <!-- صورة الشعار داخل دائرة -->
                    <div style="
                        width:70px;
                        height:70px;
                        border-radius:50%;
                        overflow:hidden;
                        border:3px solid #eee;
                    ">
                        <img src="<?php echo e($avatarImage); ?>"
                             style="width:100%; height:100%; object-fit:cover;">
                    </div>
                <?php else: ?>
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
                        background: <?php echo e($avatarColor); ?>;
                    ">
                        <?php echo e($avatarInitials); ?>

                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </button>

            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    <?php echo e($entityName); ?>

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
                    <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-o-magnifying-glass','class' => 'h-5 w-5 text-gray-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-o-magnifying-glass','class' => 'h-5 w-5 text-gray-400']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $attributes = $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $component = $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
                </div>
            </div>
        </div>

        <!-- الأنظمة المرخصة -->
        <!--[if BLOCK]><![endif]--><?php if(count($modules) > 0): ?>
            <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                 <?php $__env->slot('heading', null, []); ?> 
                    الأنظمة المرخصة والمفعَّلة (<?php echo e(count($modules)); ?>)
                 <?php $__env->endSlot(); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $modName   = (string)($module['name'] ?? '');
                            $modDesc   = (string)($module['description'] ?? '');
                            $remaining = $module['remaining_days'] ?? null;
                            $expires   = $module['expires_at'] ?? null;
                        ?>

                        <div
                            x-show="match(`<?php echo e($modName); ?> <?php echo e($modDesc); ?>`)"
                            class="group relative overflow-hidden rounded-2xl border border-gray-200/70 dark:border-white/10
                                   bg-white/80 dark:bg-white/5 backdrop-blur transition
                                   hover:-translate-y-1 hover:shadow-2xl"
                            style="animation: cardFade .5s ease <?php echo e(0.06 * $i); ?>s both;"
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
                                            <?php echo e($modName); ?>

                                        </h3>
                                        <!--[if BLOCK]><![endif]--><?php if($modDesc): ?>
                                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                                                <?php echo e($modDesc); ?>

                                            </p>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
                                            <?php echo e($expires ? \Carbon\Carbon::parse($expires)->format('Y-m-d') : 'غير محدد'); ?>

                                        </div>
                                    </div>

                                    <div>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">
                                            الأيام المتبقية
                                        </span>
                                        <div class="font-semibold">
                                            <?php echo e($remaining !== null ? "$remaining يوم" : 'غير محدد'); ?>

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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- الأنظمة المتاحة -->
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
             <?php $__env->slot('heading', null, []); ?> 
                الأنظمة المتاحة (سيتم التوسع قريبًا)
             <?php $__env->endSlot(); ?>

            <?php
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
            ?>

            <div class="mb-3 text-xs text-gray-600 dark:text-gray-300">
                عدد الأنظمة المعرفة: <span class="font-semibold"><?php echo e(count($allSystems)); ?></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $allSystems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $system): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isActive = in_array($system['name'], $activeSystemNames);
                        $sysName  = $system['name'];
                        $sysDesc  = $system['desc'];
                    ?>

                    <div
                        x-show="match(`<?php echo e($sysName); ?> <?php echo e($sysDesc); ?>`)"
                        class="relative overflow-hidden rounded-2xl border
                               <?php echo e($isActive ? 'border-emerald-400/50 ring-2 ring-emerald-500/40' : 'border-gray-200 dark:border-white/10'); ?>

                               bg-white/80 dark:bg-white/5 backdrop-blur p-5
                               transition hover:-translate-y-1 hover:shadow-2xl group"
                        style="animation: cardFade .5s.ease <?php echo e(0.05 * $idx); ?>s both;"
                    >
                        <div class="relative flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold ml-2
                                        shadow-inner ring-1 ring-black/5 dark:ring-white/10"
                                 style="background:
                                        linear-gradient(135deg, rgba(0,0,0,.05), rgba(255,255,255,.05)),
                                        radial-gradient(circle at 30% 20%, rgba(255,255,255,.35), transparent 40%),
                                        linear-gradient(135deg, rgba(249,115,22,.85), rgba(16,185,129,.75));">
                                <?php echo e($isActive ? '✓' : \Illuminate\Support\Str::substr($sysName, 0, 1)); ?>

                            </div>

                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 dark:text-white text-sm">
                                    <?php echo e($sysName); ?>

                                </h4>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    <?php echo e($sysDesc); ?>

                                </p>
                            </div>
                        </div>

                        <div class="relative mt-4 flex items-center justify-between">
                            <!--[if BLOCK]><![endif]--><?php if($isActive): ?>
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 text-emerald-800
                                              dark:bg-emerald-500/15 dark:text-emerald-200 px-3 py-1 text-xs">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-ping-slow"></span>
                                    مفعل لهذا الكيان
                                </span>
                            <?php else: ?>
                                <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['size' => 'xs','color' => 'gray','href' => \App\Filament\App\Resources\ModuleRequestResource::getUrl('create'),'class' => 'rounded-xl hover:-translate-y-0.5 transition']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => 'xs','color' => 'gray','href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\App\Filament\App\Resources\ModuleRequestResource::getUrl('create')),'class' => 'rounded-xl hover:-translate-y-0.5 transition']); ?>
                                    طلب ترخيص
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $attributes = $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $component = $__componentOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>

        <!--[if BLOCK]><![endif]--><?php if($pendingRequests > 0): ?>
            <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                 <?php $__env->slot('heading', null, []); ?> طلبات معلقة (<?php echo e($pendingRequests); ?>) <?php $__env->endSlot(); ?>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-2xl p-4">
                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                        لديك <?php echo e($pendingRequests); ?> <?php echo e($pendingRequests == 1 ? 'طلب معلق' : 'طلبات معلقة'); ?>.
                    </p>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views/filament/app/pages/licensed-dashboard.blade.php ENDPATH**/ ?>