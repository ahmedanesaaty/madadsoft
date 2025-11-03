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

        <!-- Header -->
        <div class="text-center md:text-start">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($entityName); ?></h1>
            <p class="text-gray-600 dark:text-gray-300 mt-2">لوحة التحكم الرئيسية</p>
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

        <!-- الأنظمة المفعلة -->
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
                 <?php $__env->slot('heading', null, []); ?> الأنظمة المفعلة (<?php echo e(count($modules)); ?>) <?php $__env->endSlot(); ?>

                <!-- شبكة كروت متحركة -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $modName = (string)($module['name'] ?? '');
                            $modDesc = (string)($module['description'] ?? '');
                        ?>

                        <div
                            x-show="match(`<?php echo e($modName); ?> <?php echo e($modDesc); ?>`)"
                            class="group relative overflow-hidden rounded-2xl border border-gray-200/70 dark:border-white/10
                                   bg-white/80 dark:bg-white/5 backdrop-blur
                                   transition will-change-transform hover:-translate-y-1 hover:shadow-2xl"
                            style="animation: cardFade .5s ease <?php echo e(0.06 * $i); ?>s both;"
                        >
                            <!-- هالة لونية على الهوفر -->
                            <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-40 transition"
                                 style="background:
                                        radial-gradient(120px 120px at 85% 15%, var(--fi-primary-500, #6366f1), transparent 60%),
                                        radial-gradient(140px 140px at 10% 90%, rgba(16,185,129,.7), transparent 60%);">
                            </div>

                            <div class="relative p-6">
                                <div class="flex items-start gap-3">
                                    <div class="rounded-xl p-3 ring-1 ring-black/5 dark:ring-white/10
                                                bg-white dark:bg-white/10
                                                transition-transform group-hover:scale-110">
                                        <!--[if BLOCK]><![endif]--><?php if(($module['icon'] ?? false)): ?>
                                            <?php echo $module['icon']; ?>

                                        <?php else: ?>
                                            <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-o-cube','class' => 'h-6 w-6 text-gray-700 dark:text-gray-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-o-cube','class' => 'h-6 w-6 text-gray-700 dark:text-gray-200']); ?>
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
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                            <?php echo e($modName); ?>

                                        </h3>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                                            <?php echo e($modDesc ?: '—'); ?>

                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between text-sm">
                                    <div class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
                                        <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-o-clock','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-o-clock','class' => 'h-5 w-5']); ?>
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
                                        <!--[if BLOCK]><![endif]--><?php if(($module['remaining_days'] ?? null) !== null): ?>
                                            <span>المتبقي: <?php echo e($module['remaining_days']); ?> يوم</span>
                                        <?php else: ?>
                                            <span>غير محدد</span>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>

                                    <!--[if BLOCK]><![endif]--><?php if(!empty($module['expires_at'])): ?>
                                        <span class="rounded-full bg-gray-100 dark:bg-white/10 px-3 py-1 text-xs text-gray-700 dark:text-gray-200">
                                            ينتهي في: <?php echo e(\Carbon\Carbon::parse($module['expires_at'])->format('Y-m-d')); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-200 px-3 py-1 text-xs">
                                            غير محدود
                                        </span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>

                                <div class="mt-5">
                                    <a href="#"
                                       class="inline-flex items-center gap-2 rounded-xl border border-gray-200 dark:border-white/10
                                              bg-white/70 dark:bg-white/5 backdrop-blur px-4 py-2 text-sm
                                              hover:-translate-y-0.5 hover:shadow transition">
                                        <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-o-arrow-left','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-o-arrow-left','class' => 'h-4 w-4']); ?>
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
                                        فتح
                                    </a>
                                </div>
                            </div>

                            <!-- لمعة تمر على الكرت -->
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

        <!-- الأنظمة المتاحة للطلب -->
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
             <?php $__env->slot('heading', null, []); ?> الأنظمة المتاحة <?php $__env->endSlot(); ?>

            <?php
                $allSystems = [
                    ['name' => 'النظام التجاري',   'desc' => 'المحاسبة والمبيعات',     'color' => 'blue'],
                    ['name' => 'حوالات الواتساب',  'desc' => 'إدارة الحوالات',         'color' => 'green'],
                    ['name' => 'العيادات',         'desc' => 'الحجوزات الطبية',        'color' => 'red'],
                    ['name' => 'القاعات',          'desc' => 'إدارة المناسبات',        'color' => 'purple'],
                    ['name' => 'المخازن',          'desc' => 'إدارة المنتجات',         'color' => 'orange'],
                    ['name' => 'السفريات',         'desc' => 'الرحلات والحجوزات',      'color' => 'cyan'],
                    ['name' => 'الشحن والرصيد',    'desc' => 'خدمات الشحن',            'color' => 'yellow'],
                    ['name' => 'المحافظ',          'desc' => 'المحافظ الإلكترونية',    'color' => 'indigo'],
                ];
                $activeSystemNames = collect($modules)->pluck('name')->toArray();
            ?>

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
                        style="animation: cardFade .5s ease <?php echo e(0.05 * $idx); ?>s both;"
                    >
                        <!-- تلوين ديناميكي خفيف -->
                        <div class="pointer-events-none absolute -top-24 -right-24 h-48 w-48 rounded-full opacity-0
                                    group-hover:opacity-30 blur-3xl transition"
                             style="background-image: radial-gradient(circle at center, var(--fi-primary-500, #6366f1), transparent 60%);">
                        </div>

                        <div class="relative flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold ml-2
                                        shadow-inner ring-1 ring-black/5 dark:ring-white/10 animate-pulse-slow"
                                 style="background:
                                        linear-gradient(135deg, rgba(0,0,0,.05), rgba(255,255,255,.05)),
                                        radial-gradient(circle at 30% 20%, rgba(255,255,255,.35), transparent 40%),
                                        linear-gradient(135deg, rgba(99,102,241,.8), rgba(16,185,129,.7));">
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
                                    مفعل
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

                        <!-- شريط لمّاع يتحرك على الهوفر -->
                        <div class="pointer-events-none absolute -inset-x-1/3 -top-1/2 rotate-12
                                    bg-gradient-to-r from-transparent via-white/25 to-transparent
                                    dark:via-white/10 h-40 translate-y-[-120%] group-hover:animate-shimmer">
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
                        سيتم إشعارك فور الموافقة عليها.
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