<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>فاتورة تحويل</title>
    <style>
        html, body { margin: 0; padding: 0; }
        body {
            font-family: "tajawal", "amiri", sans-serif;
            direction: rtl; unicode-bidi: embed; color: #111;
        }
        .wrap { padding: 22px 26px; }
        .banner {
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            color: #fff; border-radius: 14px; padding: 16px 18px; margin-bottom: 16px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .banner .account { font-size: 20px; font-weight: 700; letter-spacing: .3px; }
        .banner .brand { font-size: 14px; opacity: .95; background: rgba(255,255,255,.18); padding: 6px 10px; border-radius: 10px; }

        .meta { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 14px; }
        .meta .card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px 12px; background: #fafafa; }
        .label { font-size: 11px; color: #6b7280; margin-bottom: 2px; }
        .value { font-size: 13px; font-weight: 600; }

        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge.receipt { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .badge.deposit { background: #dbeafe; color: #1e3a8a; border: 1px solid #93c5fd; }

        .amount-box { text-align: center; padding: 14px; margin: 8px 0 16px; border-radius: 12px; border: 1px dashed #cbd5e1; background: #f8fafc; }
        .amount-big { font-size: 28px; font-weight: 800; letter-spacing: .2px; }
        .currency { font-size: 20px; font-weight: 700; margin-right: 6px; }

        table.details { width: 100%; border-collapse: collapse; }
        table.details th, table.details td { border: 1px solid #e5e7eb; padding: 8px 10px; font-size: 12px; }
        table.details th { background: #f1f5f9; text-align: right; font-weight: 700; }

        .footer { margin-top: 16px; font-size: 10px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
<?php
    // Fallbacks لو ما تم تمرير المتغيرات من الكنترولر
    $t = $t ?? null;

    $displayName = $displayName ?? (function($t) {
        if (!$t) return 'عميل';
        $name = $t->customer->name ?? $t->sender_name ?? $t->rec_name ?? 'عميل';
        $name = trim((string) $name);
        if ($name === '') return 'عميل';
        $parts = preg_split('/\s+/u', $name);
        return $parts[0] ?? $name;
    })($t);

    $brand = $brand ?? (function($t) {
        return optional($t?->entity)->name ?? config('app.name', 'Mada Soft');
    })($t);

    $currencySymbol = $currencySymbol ?? (function($code) {
        $c = strtoupper((string) $code);
        return match ($c) {
            'YER','SAR','QAR','OMR','KWD','BHD' => '﷼',
            'USD' => '$', 'EUR' => '€', 'GBP' => '£',
            default => $c ?: '﷼',
        };
    })($t?->currency);

    $transferTypeName = (string) ($t?->transfer_type_name ?? 'قبض');
    $isReceipt = (int) ($t?->transfer_type ?? 1) === \App\Models\Whatsapp\WhatsTransfer::TYPE_RECEIPT;
?>

<div class="wrap">
    <!-- بانر الاسم الأول + اسم الجهة -->
    <div class="banner">
        <div class="account">حساب: <?php echo e($displayName); ?></div>
        <div class="brand"><?php echo e($brand); ?></div>
    </div>

    <!-- معلومات سريعة -->
    <div class="meta">
        <div class="card">
            <div class="label">رقم العملية</div>
            <div class="value">#<?php echo e($t?->id); ?></div>
        </div>
        <div class="card">
            <div class="label">التاريخ</div>
            <div class="value"><?php echo e(optional($t?->created_at)->format('Y-m-d')); ?></div>
        </div>
        <div class="card">
            <div class="label">الوقت</div>
            <div class="value"><?php echo e(optional($t?->created_at)->format('H:i')); ?></div>
        </div>
        <div class="card">
            <div class="label">نوع المستند</div>
            <div class="value">
                <span class="badge <?php echo e($isReceipt ? 'receipt' : 'deposit'); ?>"><?php echo e($transferTypeName); ?></span>
            </div>
        </div>
    </div>

    <!-- المبلغ برمز العملة -->
    <div class="amount-box">
        <span class="amount-big"><?php echo e(number_format((float) ($t?->amount ?? 0), 3)); ?></span>
        <span class="currency"><?php echo e($currencySymbol); ?></span>
    </div>

    <!-- تفاصيل -->
    <table class="details">
        <tbody>
        <tr>
            <th style="width: 18%;">العملة</th>
            <td style="width: 32%;"><?php echo e($t?->currency); ?></td>
            <th style="width: 18%;">رقم واتساب</th>
            <td style="width: 32%;"><?php echo e($t?->whats_account); ?></td>
        </tr>
        <tr>
            <th>المرسل</th>
            <td><?php echo e($t?->sender_name); ?></td>
            <th>المستلم</th>
            <td><?php echo e($t?->rec_name); ?> / <?php echo e($t?->rec_mobile); ?></td>
        </tr>
        <tr>
            <th>الجهة</th>
            <td><?php echo e($t?->target); ?></td>
            <th>ملاحظات</th>
            <td><?php echo e($t?->note); ?></td>
        </tr>
        <tr>
            <th>النص الأصلي</th>
            <td colspan="3"><?php echo e($t?->org_msg); ?></td>
        </tr>
        </tbody>
    </table>

    <div class="footer">
        تم توليد هذه الفاتورة إلكترونيًا — لا تحتاج إلى توقيع.
    </div>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\pdf\whats_transfer_invoice.blade.php ENDPATH**/ ?>