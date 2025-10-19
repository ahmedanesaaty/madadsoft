<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة حوالة واتساب</title>
    <style>
        @page {
            margin: 20mm;
            size: A4 portrait;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Tahoma', 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
            direction: rtl;
            text-align: right;
            background: white;
        }
        
        .invoice-container {
            background: white;
            max-width: 100%;
            margin: 0 auto;
            border: 2px solid #667eea;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .header .subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 12px;
        }
        
        .invoice-number {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
        }
        
        .content {
            padding: 25px;
            background: white;
        }
        
        .amount-section {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
            border: 2px solid #ff9800;
        }
        
        .amount-section h2 {
            color: #e65100;
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: bold;
        }
        
        .amount-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        
        .amount-currency {
            font-size: 16px;
            color: #e65100;
            font-weight: bold;
        }
        
        .status-section {
            text-align: center;
            margin: 20px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin: 5px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 2px solid #ffeaa7;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
            border: 2px solid #a8e6cf;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #ff7675;
        }
        
        .type-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: bold;
            margin: 5px;
        }
        
        .type-receipt {
            background: #d1ecf1;
            color: #0c5460;
            border: 2px solid #bee5eb;
        }
        
        .type-deposit {
            background: #cce5ff;
            color: #004085;
            border: 2px solid #b3d7ff;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .data-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            border: none;
        }
        
        .data-table td {
            padding: 10px 8px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            font-size: 11px;
            vertical-align: middle;
        }
        
        .data-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .data-table .label-cell {
            background: #f8f9fa;
            font-weight: bold;
            color: #495057;
            text-align: right;
            padding-right: 15px;
            width: 40%;
        }
        
        .data-table .value-cell {
            text-align: right;
            padding-left: 15px;
            color: #333;
            width: 60%;
        }
        
        .summary-section {
            background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-right: 4px solid #28a745;
        }
        
        .summary-section h3 {
            color: #155724;
            font-size: 16px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            background: white;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }
        
        .summary-item .label {
            font-size: 11px;
            color: #155724;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .summary-item .value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        
        .notes-section {
            background: #fff3cd;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border-right: 4px solid #ffc107;
        }
        
        .notes-section h3 {
            color: #856404;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: center;
        }
        
        .notes-content {
            background: white;
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #ffeaa7;
            font-size: 12px;
            line-height: 1.5;
            text-align: right;
        }
        
        .footer {
            background: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .footer .generated-info {
            font-size: 11px;
            margin-bottom: 8px;
            opacity: 0.8;
        }
        
        .footer .copyright {
            font-size: 10px;
            opacity: 0.6;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(102, 126, 234, 0.1);
            font-weight: bold;
            pointer-events: none;
            z-index: -1;
        }
        
        @media print {
            body {
                background: white;
            }
            
            .invoice-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="watermark">مدى سوفت</div>
    
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <h1>فاتورة حوالة واتساب</h1>
            <div class="subtitle">نظام مدى سوفت - خدمة الحوالات المالية</div>
            <div class="invoice-number">رقم الحوالة: <?php echo e($transfer->id); ?></div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <!-- Amount Section -->
            <div class="amount-section">
                <h2>مبلغ الحوالة</h2>
                <div class="amount-value"><?php echo e(number_format($transfer->amount, 3)); ?></div>
                <div class="amount-currency"><?php echo e($transfer->currency ?? 'غير محدد'); ?></div>
            </div>
            
            <!-- Status Section -->
            <div class="status-section">
                <?php if($transfer->status == 0): ?>
                    <div class="status-badge status-pending">في الانتظار</div>
                <?php elseif($transfer->status == 1): ?>
                    <div class="status-badge status-completed">مكتملة</div>
                <?php elseif($transfer->status == 2): ?>
                    <div class="status-badge status-cancelled">ملغية</div>
                <?php endif; ?>
                
                <?php if($transfer->transfer_type == 1): ?>
                    <div class="type-badge type-receipt">حوالة قبض</div>
                <?php elseif($transfer->transfer_type == 2): ?>
                    <div class="type-badge type-deposit">حوالة توريد</div>
                <?php endif; ?>
            </div>
            
            <!-- Data Table -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th colspan="2">تفاصيل الحوالة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="label-cell">اسم حساب الواتس:</td>
                        <td class="value-cell"><?php echo e($transfer->from_contact ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">رقم الواتس:</td>
                        <td class="value-cell"><?php echo e($transfer->whats_account ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">اسم المرسل:</td>
                        <td class="value-cell"><?php echo e($transfer->sender_name ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">رقم المرسل:</td>
                        <td class="value-cell"><?php echo e($transfer->sender_mobile ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">اسم المستلم:</td>
                        <td class="value-cell"><?php echo e($transfer->rec_name ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">رقم المستلم:</td>
                        <td class="value-cell"><?php echo e($transfer->rec_mobile ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">الجهة:</td>
                        <td class="value-cell"><?php echo e($transfer->target ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">الجهة البديلة:</td>
                        <td class="value-cell"><?php echo e($transfer->alt_target ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">المدينة:</td>
                        <td class="value-cell"><?php echo e($transfer->city ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">مصدر الإرسال:</td>
                        <td class="value-cell">
                            <?php if($transfer->message_type == 1): ?> واتساب
                            <?php elseif($transfer->message_type == 2): ?> الهاتف SMS
                            <?php elseif($transfer->message_type == 3): ?> ويندوز
                            <?php else: ?> غير محدد
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">الرقم المرجعي:</td>
                        <td class="value-cell"><?php echo e($transfer->reference_number ?? 'غير محدد'); ?></td>
                    </tr>
                    <tr>
                        <td class="label-cell">تاريخ الإنشاء:</td>
                        <td class="value-cell"><?php echo e($transfer->created_at->format('Y-m-d H:i:s')); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Summary Section -->
            <div class="summary-section">
                <h3>ملخص الحوالة</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="label">المبلغ الإجمالي</div>
                        <div class="value"><?php echo e(number_format($transfer->amount, 3)); ?> <?php echo e($transfer->currency ?? ''); ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="label">نوع الحوالة</div>
                        <div class="value">
                            <?php if($transfer->transfer_type == 1): ?> قبض
                            <?php elseif($transfer->transfer_type == 2): ?> توريد
                            <?php else: ?> غير محدد
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="label">الحالة</div>
                        <div class="value">
                            <?php if($transfer->status == 0): ?> في الانتظار
                            <?php elseif($transfer->status == 1): ?> مكتملة
                            <?php elseif($transfer->status == 2): ?> ملغية
                            <?php else: ?> غير محدد
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="label">تاريخ الإنشاء</div>
                        <div class="value"><?php echo e($transfer->created_at->format('Y-m-d')); ?></div>
                    </div>
                </div>
            </div>
            
            <?php if($transfer->note): ?>
            <div class="notes-section">
                <h3>ملاحظات</h3>
                <div class="notes-content"><?php echo e($transfer->note); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if($transfer->robot_result_message): ?>
            <div class="notes-section">
                <h3>نتيجة المعالجة</h3>
                <div class="notes-content"><?php echo e($transfer->robot_result_message); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if($transfer->org_msg): ?>
            <div class="notes-section">
                <h3>الرسالة الأصلية</h3>
                <div class="notes-content" style="max-height: 120px; overflow-y: auto;"><?php echo e($transfer->org_msg); ?></div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="generated-info">
                تم إنشاء الفاتورة في: <?php echo e($generated_at); ?> | بواسطة: <?php echo e($generated_by); ?>

            </div>
            <div class="copyright">
                © <?php echo e(date('Y')); ?> نظام مدى سوفت - جميع الحقوق محفوظة
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\pdf\whats-transfer-invoice.blade.php ENDPATH**/ ?>