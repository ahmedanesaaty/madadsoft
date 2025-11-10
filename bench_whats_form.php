<?php
declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Filament\Forms\Form;

function ms($t){ return (int)round((microtime(true)-$t)*1000); }
function oneline(string $s, int $max=220): string {
    $s = preg_replace('/\s+/', ' ', $s);
    return (strlen($s) > $max) ? (substr($s,0,$max).'...') : $s;
}

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

/* شغل التقاط الاستعلامات */
$queries = [];
DB::listen(function (Illuminate\Database\Events\QueryExecuted $q) use (&$queries) {
    // time بالملي ثانية من لارفيل
    $queries[] = ['ms' => (float)$q->time, 'sql' => $q->sql];
});

/* قياس بناء النموذج (فورم مورد الحوالات) */
$t = microtime(true);
$form = \App\Filament\App\Resources\WhatsTransferResource::form(Form::make());
$total_ms = ms($t);

/* فرز الاستعلامات وطباعة ملخص */
usort($queries, fn($a,$b) => $b['ms'] <=> $a['ms']);

echo "form_build_ms={$total_ms}\n";
echo "queries_count=".count($queries)."\n";

$limit = 12; // اطبع أهم 12 استعلام بطيء
for ($i=0; $i < min($limit, count($queries)); $i++){
    $q = $queries[$i];
    echo sprintf("Q#%02d  %6.1f ms  %s\n", $i+1, $q['ms'], oneline($q['sql']));
}
