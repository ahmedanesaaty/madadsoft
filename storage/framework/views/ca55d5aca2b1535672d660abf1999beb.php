<?php use Carbon\Carbon;?>
<div>

 <div class=" min-w-full grid gap-8 columns-3  grid-flow-col ">
                   <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900"><?php echo e($this->info->Account); ?> :</strong><?php echo e($this->info->Currency); ?> </div>
                

                    <div class="py-3.5  "> <strong class="font-semibold px-2 text-gray-900"> من <?php echo e(Carbon::parse($this->from_date)->toFormattedDateString()); ?></strong><strong class="font-semibold px-2 text-gray-900">الى<?php echo e(Carbon::parse($this->to_date)->toFormattedDateString()); ?></strong> </div>
            
                

                    <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900"> رصيد افتتاحي :</strong><?php echo e($this->balance); ?> </div>

                
 </div>

<div>
<?php echo e($this->table); ?>

</div>
</div><?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\livewire\transaction-table.blade.php ENDPATH**/ ?>