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
    <div class="space-y-6" dir="rtl">
        <div class="bg-white dark:bg-gray-900 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">لوحة المخازن</h2>
            <p class="text-gray-600 dark:text-gray-300">كل عمليات المخزون والفواتير في مكان واحد.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\ItemResource::getUrl()); ?>" class="p-5 rounded-xl bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">الأصناف</div>
                <div class="text-xs text-blue-600">إدارة الأصناف والجرد</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\ItemCategoryResource::getUrl()); ?>" class="p-5 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">تصنيفات الأصناف</div>
                <div class="text-xs text-indigo-600">هيكلة المخزون</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\LocationResource::getUrl()); ?>" class="p-5 rounded-xl bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800 hover:bg-purple-100 dark:hover:bg-purple-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">المواقع</div>
                <div class="text-xs text-purple-600">مناطق التخزين</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\OpeningStockResource::getUrl()); ?>" class="p-5 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">أرصدة افتتاحية</div>
                <div class="text-xs text-emerald-600">إعداد الرصيد الأولي</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\PurchaseInvoiceResource::getUrl()); ?>" class="p-5 rounded-xl bg-orange-50 dark:bg-orange-900/30 border border-orange-200 dark:border-orange-800 hover:bg-orange-100 dark:hover:bg-orange-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">فواتير المشتريات</div>
                <div class="text-xs text-orange-600">إضافة وتحرير وعرض</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\SalesInvoiceResource::getUrl()); ?>" class="p-5 rounded-xl bg-pink-50 dark:bg-pink-900/30 border border-pink-200 dark:border-pink-800 hover:bg-pink-100 dark:hover:bg-pink-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">فواتير المبيعات</div>
                <div class="text-xs text-pink-600">إضافة وتحرير وعرض</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\ReceiptStockResource::getUrl()); ?>" class="p-5 rounded-xl bg-teal-50 dark:bg-teal-900/30 border border-teal-200 dark:border-teal-800 hover:bg-teal-100 dark:hover:bg-teal-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">استلام مخزون</div>
                <div class="text-xs text-teal-600">إدارة الاستلام</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\DeliveryStockResource::getUrl()); ?>" class="p-5 rounded-xl bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 hover:bg-amber-100 dark:hover:bg-amber-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">تسليم مخزون</div>
                <div class="text-xs text-amber-600">إدارة التسليم</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\AdjustmentStockResource::getUrl()); ?>" class="p-5 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">تسويات المخزون</div>
                <div class="text-xs text-gray-600">فروقات الجرد</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\MetricResource::getUrl()); ?>" class="p-5 rounded-xl bg-lime-50 dark:bg-lime-900/30 border border-lime-200 dark:border-lime-800 hover:bg-lime-100 dark:hover:bg-lime-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">وحدات القياس</div>
                <div class="text-xs text-lime-600">إدارة المقاييس</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\SupplierResource::getUrl()); ?>" class="p-5 rounded-xl bg-cyan-50 dark:bg-cyan-900/30 border border-cyan-200 dark:border-cyan-800 hover:bg-cyan-100 dark:hover:bg-cyan-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">الموردون</div>
                <div class="text-xs text-cyan-600">إدارة الموردين</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\CustomerResource::getUrl()); ?>" class="p-5 rounded-xl bg-fuchsia-50 dark:bg-fuchsia-900/30 border border-fuchsia-200 dark:border-fuchsia-800 hover:bg-fuchsia-100 dark:hover:bg-fuchsia-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">العملاء</div>
                <div class="text-xs text-fuchsia-600">إدارة العملاء</div>
            </a>
            <a href="<?php echo e(\App\Filament\Clusters\StockCluster\Resources\TaxResource::getUrl()); ?>" class="p-5 rounded-xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition">
                <div class="font-bold text-gray-900 dark:text-white">الضرائب</div>
                <div class="text-xs text-rose-600">إعداد الضرائب</div>
            </a>
        </div>
    </div>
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


<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\clusters\stock-cluster\pages\overview.blade.php ENDPATH**/ ?>