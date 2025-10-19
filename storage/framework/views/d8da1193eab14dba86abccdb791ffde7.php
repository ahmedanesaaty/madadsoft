<?php
    $n = strtoupper(str_replace(['-',' '], '', $status ?? ''));
    $badge = 'secondary'; $txt = 'LAUNCHING';
    if ($n === 'READY' || $n === 'LINKED' || str_contains($n,'SUCCESS') || $n === 'SYNCED') { $badge='success'; $txt='LINKED'; }
    elseif (str_contains($n,'QR')) { $badge='warning'; $txt='QR_READY'; }
?>
<div class="fi-section p-3 flex items-center justify-between">
    <div class="flex items-center gap-2">
        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M8 9h3v6H8zM13 9h3v3h-3zM13 13h3v2h-3z" stroke-width="1.5"/>
        </svg>
        <div class="text-sm">
            <div class="font-semibold">صاحب الجلسة:</div>
            <div class="text-gray-600"><?php echo e($owner); ?></div>
        </div>
    </div>
    <span class="fi-badge fi-badge-<?php echo e($badge); ?>"><?php echo e($txt); ?></span>
</div>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\actions\session-info.blade.php ENDPATH**/ ?>