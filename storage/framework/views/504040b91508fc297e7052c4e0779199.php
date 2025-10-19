<div>

<div class="min-h-screen bg-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
            
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white">
                <h2 class="text-3xl font-bold text-center"><?php echo e($hall->name); ?></h2>
                <p class="text-center text-blue-100 mt-2">الوسائط والتفاصيل</p>
            </div>

            <div class="p-6 lg:p-8">
                
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">مقاطع الفيديو</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $hall->getMedia('videos'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-white rounded-lg shadow-md overflow-hidden
                             transform transition duration-300 hover:scale-105">
                                <div class="relative aspect-video">
                                    <video
                                        class="w-full h-full object-cover"
                                        controls
                                        preload="metadata">
                                        <source src="<?php echo e($video->getUrl()); ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <div class="p-4 bg-gray-50">
                                    <p class="text-sm font-semibold text-gray-700"><?php echo e($video->name); ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($video->human_readable_size); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if(!$hall->getMedia('videos')->count()): ?>
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                 stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-gray-500">لا توجد مقاطع فيديو متاحة</p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">الصور</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <?php $__currentLoopData = $hall->getMedia('gallery'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-white rounded-lg shadow-md overflow-hidden
                            transform transition duration-300 hover:scale-105">
                                <img
                                    src="<?php echo e($photo->getUrl()); ?>"
                                    alt="<?php echo e($photo->name); ?>"
                                    class="w-full h-48 object-cover"
                                >
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if(!$hall->getMedia('gallery')->count()): ?>
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                 d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-gray-500">لا توجد صور متاحة</p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">التفاصيل</h3>
                        <div class="flex-grow border-t border-gray-200 mx-4"></div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-8 shadow-inner">
                        <p class="text-gray-700 whitespace-pre-line leading-relaxed"><?php echo e($hall->about_halls); ?></p>
                    </div>
                </div>

                
                <div class="mt-8 flex justify-center space-x-4">
                    <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['tag' => 'a','href' => ''.e(url('app/org/'.$hall->entity_id.'/hallsys/hall-bookings/create', ['hall_id' => $hall->id])).'','color' => 'primary','class' => 'px-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tag' => 'a','href' => ''.e(url('app/org/'.$hall->entity_id.'/hallsys/hall-bookings/create', ['hall_id' => $hall->id])).'','color' => 'primary','class' => 'px-6']); ?>
                        احجز الأن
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

                    <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['tag' => 'a','href' => ''.e(url()->previous()).'','color' => 'primary','class' => 'px-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tag' => 'a','href' => ''.e(url()->previous()).'','color' => 'primary','class' => 'px-6']); ?>
                        رجوع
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
                </div>

            </div>
        </div>
    </div>
</div>
</div>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\livewire\halldetiles.blade.php ENDPATH**/ ?>