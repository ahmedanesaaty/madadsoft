
    <div>
        <div class="mb-6">
            <div class="max-w-xl flex items-center space-x-2">
                <input type="text" wire:model="searchTerm"
                       class="border-gray-300 focus:border-indigo-500 block w-full pl-3 pr-3 py-2
                       rounded-md shadow-sm focus:ring-indigo-500 focus:outline-none sm:text-sm"
                       placeholder="  ابحث عن أي عيادة حسب الاسم والتخصص والعنوان"/>
                <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['wire:click' => 'getClinicsProperty','color' => 'primary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'getClinicsProperty','color' => 'primary']); ?>
                    بحث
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
            <br>
            <br>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $this->clinics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clinic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <?php if($clinic->image): ?>
                        <img src="<?php echo e(asset('storage/' . $clinic->image)); ?>" class="w-full h-48 object-cover">
                    <?php endif; ?>

                    <div class="p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold">Cl. <?php echo e($clinic->clinic_name); ?></h3>
                            <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                                <!-- Available -->
                            </span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold">Dr. <?php echo e($clinic->doctor_name); ?></h3>
                            <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                                Available
                            </span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold">التخصص. </h3>
                            <span class="px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                                <?php echo e($clinic->Specialization); ?>

                            </span>
                        </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex items-center text-gray-600">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-phone'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 mr-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                                <?php echo e($clinic->phone); ?>

                            </div>
                            <div class="flex items-center text-gray-600">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-map-pin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 mr-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                                <?php echo e($clinic->Address); ?>

                            </div>
                        </div>

                        <?php if($clinic->notes): ?>
                            <div class="mt-4">
                                <h4 class="font-semibold mb-1">About</h4>
                                <p class="text-sm text-gray-600"><?php echo e(\Illuminate\Support\Str::limit($clinic->notes, 100)); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="mt-4">
                            <h4 class="font-semibold mb-2">أوقات الدوام</h4>
                            <div class="grid grid-cols-3 gap-2">
                                <?php $__currentLoopData = $clinic->clinic_booking()->latest()->take(3)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="text-xs bg-gray-100 rounded p-2 text-center">
                                        <?php echo e(\Carbon\Carbon::parse($booking->fromtime)->format('h:i A')); ?>

                                        ألى
                                        <?php echo e(\Carbon\Carbon::parse($booking->to_time)->format('h:i A')); ?>

                                    </div>
                                    <?php if($booking->has_shift_2): ?>
                                        <div class="text-xs bg-gray-100 rounded p-2 text-center">
                                            <?php echo e(\Carbon\Carbon::parse($booking->shift2_frometime)->format('h:i A')); ?>

                                            ألى
                                            <?php echo e(\Carbon\Carbon::parse($booking->shift2_totime)->format('h:i A')); ?>

                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-center space-x-2">
                            <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['tag' => 'a','href' => ''.e(url('app/org/'.$clinic->entity_id.'/clinic-sys/booking-users/create', ['clinic_id' => $clinic->id])).'','color' => 'primary','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tag' => 'a','href' => ''.e(url('app/org/'.$clinic->entity_id.'/clinic-sys/booking-users/create', ['clinic_id' => $clinic->id])).'','color' => 'primary','size' => 'sm']); ?>
                                حجز موعد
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
    
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\livewire\clinic-filter-page.blade.php ENDPATH**/ ?>