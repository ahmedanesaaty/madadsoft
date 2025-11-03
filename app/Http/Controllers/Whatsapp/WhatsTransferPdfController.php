<?php

namespace App\Http\Controllers\Whatsapp;

use App\Http\Controllers\Controller;
use App\Models\Whatsapp\WhatsTransfer;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class WhatsTransferPdfController extends Controller
{
    public function invoice(WhatsTransfer $transfer)
    {
        $displayName    = $this->firstName(
            $transfer->customer->name
            ?? $transfer->sender_name
            ?? $transfer->rec_name
            ?? 'عميل'
        );

        $brand = optional($transfer->entity)->name ?: config('app.name', 'Mada Soft');

        $currencySymbol = $this->currencySymbol($transfer->currency);

        $pdf = Pdf::loadView('pdf.whats_transfer_invoice', [
            't'              => $transfer,
            'displayName'    => $displayName,
            'brand'          => $brand,
            'currencySymbol' => $currencySymbol,
        ])->setPaper('A4', 'portrait');

        return $pdf->download('invoice-'.$transfer->id.'.pdf');
    }

    public function export(Request $request)
    {
        $query = WhatsTransfer::query()->latest();

        if ($request->filled('tableFilters')) {
            $filters = $request->input('tableFilters', []);
            if (is_string($filters)) $filters = json_decode($filters, true) ?: [];
            $type = data_get($filters, 'transfer_type.value');
            if ($type) $query->where('transfer_type', (int) $type);
        }

        $rows = $query->limit(500)->get();

        $pdf = Pdf::loadView('pdf.whats_transfer_list', [
            'rows' => $rows,
        ])->setPaper('A4', 'portrait');

        return $pdf->download('whats-transfers-report.pdf');
    }

    private function firstName(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') return 'عميل';
        $parts = preg_split('/\s+/u', $name);
        return $parts[0] ?? $name;
    }

    private function currencySymbol(?string $code): string
    {
        $c = strtoupper((string) $code);
        return match ($c) {
            'YER','SAR','QAR','OMR','KWD','BHD' => '﷼',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => $c ?: '﷼',
        };
    }
}
