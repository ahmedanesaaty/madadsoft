<?php

namespace App\Http\Controllers;

use App\Models\Whatsapp\WhatsTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class WhatsTransferPdfController extends Controller
{
    /**
     * طباعة قائمة الحوالات
     */
    public function export(Request $request)
    {
        try {
            $tenantId = optional(Auth::user())->current_team_id;
            
            $query = WhatsTransfer::query()
                ->select([
                    'id', 'entity_id', 'amount', 'currency', 'transfer_type', 'status',
                    'from_contact', 'whats_account', 'sender_name', 'sender_mobile',
                    'rec_name', 'rec_mobile', 'target', 'alt_target', 'city', 'note',
                    'org_msg', 'robot_result_message', 'message_type', 'reference_number',
                    'created_at', 'updated_at'
                ])
                ->latest('created_at');
            
            // التأكد من وجود البيانات
            if (!$query->exists()) {
                return response()->json(['error' => 'لا توجد بيانات للطباعة'], 404);
            }
            
            if ($tenantId) {
                $query->where('entity_id', $tenantId);
            }
            
            // تطبيق الفلاتر
            if ($request->filled('transfer_type')) {
                $query->where('transfer_type', $request->transfer_type);
            }
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->filled('message_type')) {
                $query->where('message_type', $request->message_type);
            }
            
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            
            $transfers = $query->get();
            
            $data = [
                'transfers' => $transfers,
                'total_amount' => $transfers->sum('amount'),
                'total_count' => $transfers->count(),
                'receipt_count' => $transfers->where('transfer_type', 1)->count(),
                'deposit_count' => $transfers->where('transfer_type', 2)->count(),
                'pending_count' => $transfers->where('status', 0)->count(),
                'completed_count' => $transfers->where('status', 1)->count(),
                'cancelled_count' => $transfers->where('status', 2)->count(),
                'filters' => $request->all(),
                'generated_at' => now()->format('Y-m-d H:i:s'),
                'generated_by' => Auth::user()->name ?? 'غير محدد',
            ];
            
            $pdf = Pdf::loadView('pdf.whats-transfer-list', $data)
                ->setPaper('A4', 'landscape')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans',
                    'isPhpEnabled' => true,
                    'isJavascriptEnabled' => false,
                    'isFontSubsettingEnabled' => true,
                    'defaultMediaType' => 'print',
                    'isFontCacheEnabled' => true,
                    'isFontSubsettingEnabled' => true,
                    'defaultPaperSize' => 'A4',
                    'defaultPaperOrientation' => 'landscape',
                    'enableFontSubsetting' => true,
                    'enableRemote' => true,
                    'enableHtml5Parser' => true,
                    'enablePhp' => true,
                    'disableJavascript' => true,
                    'enableFontCache' => true,
                ]);
            
            $filename = 'حوالات_واتساب_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ في طباعة البيانات: ' . $e->getMessage()
            ], 500);
        }
    }
    
   
    public function invoice(WhatsTransfer $transfer)
    {
        try {
            // التأكد من وجود البيانات
            if (!$transfer) {
                return response()->json(['error' => 'الحوالة غير موجودة'], 404);
            }
            
            $data = [
                'transfer' => $transfer,
                'generated_at' => now()->format('Y-m-d H:i:s'),
                'generated_by' => Auth::user()->name ?? 'غير محدد',
            ];
            
            $pdf = Pdf::loadView('pdf.whats-transfer-invoice', $data)
                ->setPaper('A4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans',
                    'isPhpEnabled' => true,
                    'isJavascriptEnabled' => false,
                    'isFontSubsettingEnabled' => true,
                    'defaultMediaType' => 'print',
                    'isFontCacheEnabled' => true,
                    'isFontSubsettingEnabled' => true,
                    'defaultPaperSize' => 'A4',
                    'defaultPaperOrientation' => 'portrait',
                    'enableFontSubsetting' => true,
                    'enableRemote' => true,
                    'enableHtml5Parser' => true,
                    'enablePhp' => true,
                    'disableJavascript' => true,
                    'enableFontCache' => true,
                ]);
            
            $filename = 'فاتورة_حوالة_' . $transfer->id . '_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ في طباعة الفاتورة: ' . $e->getMessage()
            ], 500);
        }
    }
}
