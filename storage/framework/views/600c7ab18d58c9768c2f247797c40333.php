<?php
    $status = $status ?? '';
    $png    = $png ?? null;
    $n = strtoupper(str_replace(['-',' '], '', $status));
    $badge = 'secondary'; $txt = 'LAUNCHING';
    if ($n === 'READY' || $n === 'LINKED' || str_contains($n,'SUCCESS') || $n === 'SYNCED') { $badge='success'; $txt='LINKED'; }
    elseif (str_contains($n,'QR')) { $badge='warning'; $txt='QR_READY'; }
?>
<div class="space-y-3">
    <div class="inline-flex items-center gap-2">
        <span class="fi-badge fi-badge-<?php echo e($badge); ?>"><?php echo e($txt); ?></span>
        <span class="text-xs text-gray-500"><?php echo e($status); ?></span>
    </div>
    <?php if($png): ?>
        <div class="rounded-md border p-2 inline-block bg-white">
            <img src="data:image/png;base64,<?php echo e($png); ?>" alt="QR" class="w-40 h-40 object-contain" />
        </div>
    <?php else: ?>
        <div class="text-sm text-gray-500">لا يوجد QR حالياً.</div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\actions\wa-qr.blade.php ENDPATH**/ ?>