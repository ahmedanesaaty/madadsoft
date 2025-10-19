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
    <div class="space-y-6">
        <!-- Header Dashboard -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold mb-2">لوحة تحكم شحن الرصيد</h1>
                    <p class="text-blue-100">إدارة محافظ الشركات وعمليات الشحن</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-blue-100">نوع الحساب</div>
                    <div class="text-xl font-bold">
                        <?php echo e(session('user_type', 'غير محدد')); ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 dark:bg-green-900 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">الرصيد المتاح</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">25,430 ريال</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">عمليات اليوم</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">156</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 dark:bg-yellow-900 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">عمليات معلقة</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">8</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 dark:bg-purple-900 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">الشركات النشطة</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">12</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Company Wallets -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- North Companies -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">شركات الشمال</h3>
                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">6 شركات</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">ي</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">يمن موبايل</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Yemen Mobile</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">8,450 ريال</p>
                            <p class="text-sm text-green-600">متصل</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">س</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">سبافون</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Sabafon</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">12,280 ريال</p>
                            <p class="text-sm text-green-600">متصل</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold">و</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">واي</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Y Telecom</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">4,700 ريال</p>
                            <p class="text-sm text-red-600">غير متصل</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- South Companies -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">شركات الجنوب</h3>
                    <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm">6 شركات</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">ي</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">يمن نت</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Yemen Net</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">15,200 ريال</p>
                            <p class="text-sm text-green-600">متصل</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center text-white font-bold">ع</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">عدن نت</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Aden Net</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">9,850 ريال</p>
                            <p class="text-sm text-green-600">متصل</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white font-bold">ت</div>
                            <div class="mr-3">
                                <p class="font-medium text-gray-900 dark:text-white">تيليمن</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">TeleYemen</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">6,320 ريال</p>
                            <p class="text-sm text-yellow-600">تحت الصيانة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recharge Packages -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">الباقات المتاحة</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <?php
                $packages = [
                    ['amount' => 500, 'color' => 'bg-blue-500'],
                    ['amount' => 1000, 'color' => 'bg-green-500'],
                    ['amount' => 2000, 'color' => 'bg-purple-500'],
                    ['amount' => 5000, 'color' => 'bg-orange-500'],
                    ['amount' => 10000, 'color' => 'bg-red-500'],
                    ['amount' => 20000, 'color' => 'bg-indigo-500'],
                ];
                ?>
                
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e($package['color']); ?> text-white rounded-lg p-4 text-center cursor-pointer hover:opacity-90 transition-opacity">
                    <div class="text-lg font-bold"><?php echo e(number_format($package['amount'])); ?></div>
                    <div class="text-sm opacity-90">ريال</div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Recent Operations -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">العمليات الأخيرة</h3>
                <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">عرض الكل</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="text-right py-3">المبلغ</th>
                            <th class="text-right py-3">الشركة</th>
                            <th class="text-right py-3">النوع</th>
                            <th class="text-right py-3">الحالة</th>
                            <th class="text-right py-3">الوقت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr>
                            <td class="py-3 font-medium text-gray-900 dark:text-white">1,000 ريال</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">يمن موبايل</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">شحن رصيد</td>
                            <td class="py-3">
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-xs">مكتملة</span>
                            </td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">منذ 5 دقائق</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-medium text-gray-900 dark:text-white">500 ريال</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">سبافون</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">شحن رصيد</td>
                            <td class="py-3">
                                <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-xs">معلقة</span>
                            </td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">منذ 12 دقيقة</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-medium text-gray-900 dark:text-white">2,000 ريال</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">يمن نت</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">شحن رصيد</td>
                            <td class="py-3">
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-xs">مكتملة</span>
                            </td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">منذ 18 دقيقة</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('recharge-ballance');

$__html = app('livewire')->mount($__name, $__params, 'lw-286675703-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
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
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\app\clusters\recharge-balance-cluster\pages\ballance-recharge-view.blade.php ENDPATH**/ ?>