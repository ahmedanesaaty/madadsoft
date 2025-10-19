<?php use TomatoPHP\FilamentTypes\Models\Type; ?>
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
    <?php
        $type = Type::query()->create([
            'order' => 1,
            'for' => 'notes',
            'name' => 'TODO',
            'key' => 'todo',
            'type' => 'groups',
            'description' => 'TODO',
            'color' => '#1461e3',
            'icon' => 'heroicon-o-list-bullet',
        ])
    ?>

    <?php if (isset($component)) { $__componentOriginal886e8b52630ca53b6132eab18b8897fa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal886e8b52630ca53b6132eab18b8897fa = $attributes; } ?>
<?php $component = TomatoPHP\FilamentTypes\Components\Type::resolve(['type' => $type,'label' => 'Group'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tomato-type'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\TomatoPHP\FilamentTypes\Components\Type::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal886e8b52630ca53b6132eab18b8897fa)): ?>
<?php $attributes = $__attributesOriginal886e8b52630ca53b6132eab18b8897fa; ?>
<?php unset($__attributesOriginal886e8b52630ca53b6132eab18b8897fa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal886e8b52630ca53b6132eab18b8897fa)): ?>
<?php $component = $__componentOriginal886e8b52630ca53b6132eab18b8897fa; ?>
<?php unset($__componentOriginal886e8b52630ca53b6132eab18b8897fa); ?>
<?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\madadsoft\vendor\tomatophp\filament-types\resources\views\pages\type-view-component.blade.php ENDPATH**/ ?>