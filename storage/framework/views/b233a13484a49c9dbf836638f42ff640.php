<?php
    $account = config('filament-accounts.model')::find($team->owner->id);
?>
<!-- Team Owner Information -->
<div class="col-span-6">
    <label>
        <?php echo e(trans('filament-accounts::messages.teams.edit.owner')); ?>

    </label>

    <div class="flex justify-start gap-2 py-4">
        <div class="flex flex-col items-center justify-center">
            <?php if (isset($component)) { $__componentOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.avatar','data' => ['src' => $account->getFilamentAvatarUrl()?: 'https://ui-avatars.com/api/?name='.$account->name.'&color=FFFFFF&background=020617','alt' => $account->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($account->getFilamentAvatarUrl()?: 'https://ui-avatars.com/api/?name='.$account->name.'&color=FFFFFF&background=020617'),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($account->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb)): ?>
<?php $attributes = $__attributesOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb; ?>
<?php unset($__attributesOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb)): ?>
<?php $component = $__componentOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb; ?>
<?php unset($__componentOriginal7aa0b6b1aa4a6b63824d7be5e541d1cb); ?>
<?php endif; ?>
        </div>
        <div class="flex flex-col">
            <div class="font-meduim text-md">
                <?php echo e($account->name); ?>

            </div>
            <div class="text-xs text-gray-400">
                <?php echo e($account->loginBy === 'email' ? $account->email : $account->phone); ?>

            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\madadsoft\vendor\tomatophp\filament-saas-panel\resources\views\forms\components\team-owner.blade.php ENDPATH**/ ?>