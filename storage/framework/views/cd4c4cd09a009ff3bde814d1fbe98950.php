<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تقرير حوالات واتساب</title>
    <style>
        body { font-family: "tajawal","amiri",sans-serif; direction: rtl; unicode-bidi: embed; color:#111; }
        h1 { font-size: 18px; text-align: center; margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #b6babeff; padding: 6px 8px; font-size: 12px; }
        th { background: #f1f5f9; text-align: right; }
    </style>
</head>
<body>
<h1>تقرير حوالات واتساب</h1>
<table>
    <thead>
    <tr>
        <th>#</th>
        <th>تاريخ</th>
        <th>وقت</th>
        <th>نوع</th>
        <th>المبلغ</th>
        <th>العملة</th>
        <th>المرسل</th>
        <th>المستلم</th>
        <th>الجهة</th>
    </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isReceipt = (int)$r->transfer_type === \App\Models\Whatsapp\WhatsTransfer::TYPE_RECEIPT;
            $symbol = match (strtoupper($r->currency ?? '')) {
                'YER','SAR','QAR','OMR','KWD','BHD' => '﷼',
                'USD' => '$', 'EUR'=>'€', 'GBP'=>'£',
                default => strtoupper($r->currency ?? ''),
            };
        ?>
        <tr>
            <td><?php echo e($r->id); ?></td>
            <td><?php echo e(optional($r->created_at)->format('Y-m-d')); ?></td>
            <td><?php echo e(optional($r->created_at)->format('H:i')); ?></td>
            <td><?php echo e($r->transfer_type_name); ?></td>
            <td><?php echo e(number_format((float)($r->amount ?? 0), 3)); ?> <?php echo e($symbol); ?></td>
            <td><?php echo e($r->currency); ?></td>
            <td><?php echo e($r->sender_name); ?></td>
            <td><?php echo e($r->rec_name); ?> / <?php echo e($r->rec_mobile); ?></td>
            <td><?php echo e($r->target); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\pdf\whats_transfer_list.blade.php ENDPATH**/ ?>