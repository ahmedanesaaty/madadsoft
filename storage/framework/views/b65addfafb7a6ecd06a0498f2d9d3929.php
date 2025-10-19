<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة حوالات واتساب</title>
    <style>
        @page {
            margin: 15mm;
            size: A4 landscape;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Tahoma', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            direction: rtl;
            text-align: right;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .header .subtitle {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .summary-section {
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 8px;
            border-right: 4px solid #ff9800;
        }
        
        .summary-section h3 {
            color: #e65100;
            margin-bottom: 12px;
            font-size: 14px;
            text-align: center;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        
        .summary-item {
            text-align: center;
            padding: 8px;
            background: rgba(255,255,255,0.7);
            border-radius: 5px;
        }
        
        .summary-item .label {
            font-size: 10px;
            color: #e65100;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .summary-item .value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        
        .table-container {
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            border: none;
            white-space: nowrap;
        }
        
        td {
            padding: 6px 4px;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-size: 8px;
            vertical-align: middle;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 70px;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .amount {
            font-weight: bold;
            color: #2e7d32;
        }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .type-badge {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 7px;
            font-weight: bold;
        }
        
        .type-receipt {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .type-deposit {
            background: #cce5ff;
            color: #004085;
        }
        
        .footer {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
            text-align: center;
            border-top: 3px solid #667eea;
        }
        
        .footer .generated-info {
            font-size: 10px;
            color: #666;
            margin-bottom: 8px;
        }
        
        .footer .copyright {
            font-size: 9px;
            color: #999;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>قائمة حوالات واتساب</h1>
        <div class="subtitle">نظام مدى سوفت - تقرير شامل للحوالات</div>
    </div>
    
    <!-- Summary Section -->
    <div class="summary-section">
        <h3>ملخص الحوالات</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">إجمالي المبلغ</div>
                <div class="value"><?php echo e(number_format($total_amount, 3)); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">عدد الحوالات</div>
                <div class="value"><?php echo e($total_count); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">المكتملة</div>
                <div class="value"><?php echo e($completed_count); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">في الانتظار</div>
                <div class="value"><?php echo e($pending_count); ?></div>
            </div>
        </div>
    </div>
    
    <!-- Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>حساب الواتس</th>
                    <th>رقم الواتس</th>
                    <th>المبلغ</th>
                    <th>العملة</th>
                    <th>المرسل</th>
                    <th>المستلم</th>
                    <th>الجهة</th>
                    <th>النوع</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $transfer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e(mb_substr($transfer->from_contact ?? '-', 0, 12)); ?></td>
                    <td><?php echo e(mb_substr($transfer->whats_account ?? '-', 0, 10)); ?></td>
                    <td class="amount"><?php echo e(number_format($transfer->amount, 3)); ?></td>
                    <td><?php echo e($transfer->currency ?? '-'); ?></td>
                    <td><?php echo e(mb_substr($transfer->sender_name ?? '-', 0, 10)); ?></td>
                    <td><?php echo e(mb_substr($transfer->rec_name ?? '-', 0, 10)); ?></td>
                    <td><?php echo e(mb_substr($transfer->target ?? '-', 0, 12)); ?></td>
                    <td>
                        <?php if($transfer->transfer_type == 1): ?>
                            <span class="type-badge type-receipt">قبض</span>
                        <?php elseif($transfer->transfer_type == 2): ?>
                            <span class="type-badge type-deposit">توريد</span>
                        <?php else: ?>
                            <span class="type-badge">غير محدد</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($transfer->status == 0): ?>
                            <span class="status-badge status-pending">انتظار</span>
                        <?php elseif($transfer->status == 1): ?>
                            <span class="status-badge status-completed">مكتمل</span>
                        <?php elseif($transfer->status == 2): ?>
                            <span class="status-badge status-cancelled">ملغي</span>
                        <?php else: ?>
                            <span class="status-badge">غير محدد</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($transfer->created_at->format('Y-m-d')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <div class="generated-info">
            تم إنشاء التقرير في: <?php echo e($generated_at); ?> | بواسطة: <?php echo e($generated_by); ?>

        </div>
        <div class="copyright">
            © <?php echo e(date('Y')); ?> نظام مدى سوفت - جميع الحقوق محفوظة
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\pdf\whats-transfer-list.blade.php ENDPATH**/ ?>