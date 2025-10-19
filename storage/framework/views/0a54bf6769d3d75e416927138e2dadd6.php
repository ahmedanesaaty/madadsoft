<div>

<?php if(session()->has('message')): ?>
        <div class="alert alert-success">
            <?php echo e(session('message')); ?>

        </div>
<?php endif; ?>
<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('in-transfers',['isExport'=>$isExport]);

$__html = app('livewire')->mount($__name, $__params, 'lw-369003338-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>

<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\transfer_table.blade.php ENDPATH**/ ?>