<?php

namespace App\Http\Controllers\RechargeApi;

use Illuminate\Http\Request;

class ApiController
{
    public function get_balance() { return response()->json(['ok' => true, 'action' => 'get_balance']); }
    public function query_balance() { return response()->json(['ok' => true, 'action' => 'query_balance']); }
    // أضف الدوال التي ذكرتها في routes/api.php حتى لو ترجع JSON بسيط مؤقتًا
}
