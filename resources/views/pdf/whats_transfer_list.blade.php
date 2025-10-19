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
    @foreach($rows as $r)
        @php
            $isReceipt = (int)$r->transfer_type === \App\Models\Whatsapp\WhatsTransfer::TYPE_RECEIPT;
            $symbol = match (strtoupper($r->currency ?? '')) {
                'YER','SAR','QAR','OMR','KWD','BHD' => '﷼',
                'USD' => '$', 'EUR'=>'€', 'GBP'=>'£',
                default => strtoupper($r->currency ?? ''),
            };
        @endphp
        <tr>
            <td>{{ $r->id }}</td>
            <td>{{ optional($r->created_at)->format('Y-m-d') }}</td>
            <td>{{ optional($r->created_at)->format('H:i') }}</td>
            <td>{{ $r->transfer_type_name }}</td>
            <td>{{ number_format((float)($r->amount ?? 0), 3) }} {{ $symbol }}</td>
            <td>{{ $r->currency }}</td>
            <td>{{ $r->sender_name }}</td>
            <td>{{ $r->rec_name }} / {{ $r->rec_mobile }}</td>
            <td>{{ $r->target }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
