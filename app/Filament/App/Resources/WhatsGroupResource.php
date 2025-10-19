<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\WhatsGroupResource\Pages;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\Whatsapp\WhatsGroupMember;
use App\Models\Whatsapp\WhatsSession;
use App\Models\Currency;
use App\Services\WhatsProvider;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;

class WhatsGroupResource extends Resource
{
    protected static ?string $model = WhatsGroupLink::class;
    protected static ?string $navigationGroup = 'حوالات العملاء واتس اب';
    protected static ?string $navigationIcon  = 'heroicon-o-chat-bubble-left-right';
    protected static ?int    $navigationSort  = 2;

    /** كاش بسيط لحالة الجلسة لتقليل الاتصالات */
    private static array $_stateCache = [
        'value' => ['raw' => '', 'norm' => '', 'ok' => false],
        'ts'    => 0,
    ];
    private const STATE_TTL = 3; // ثوانٍ

    public static function shouldRegisterNavigation(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function canViewAny(): bool
    {
        $tenant = filament()->getTenant();
        return (bool) $tenant?->hasModuleAccess(\App\Enums\SystemModule::WHATSAPP_TRANSFERS);
    }

    public static function getNavigationLabel(): string { return 'ربط واتساب'; }
    public static function getPluralLabel(): string      { return 'ربط  واتساب'; }
    public static function getLabel(): string            { return 'ربط واتساب'; }
    public static function canCreate(): bool             { return false; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function canGloballySearch(): bool { return true; }
    public static function getGloballySearchableAttributes(): array
    {
        return ['display_name','group_name','group_jid','account_name','account_msisdn','entity_name','currency'];
    }
    public static function getGlobalSearchResultTitle(Model $record): string
    {
        $dn = (string)($record->display_name ?? '');
        if ($dn !== '') return $dn;
        $gn = (string)($record->group_name ?? '');
        return $gn !== '' ? $gn : (string)$record->group_jid;
    }
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $prefix = ($record->country_dial ? ('+' . $record->country_dial . ' ') : '');
        $msisdn = (string)($record->account_msisdn ?? '');
        $num    = trim($prefix . $msisdn);
        return ['JID' => (string)$record->group_jid, 'الرقم' => ($num !== '' ? $num : '—')];
    }

    /* ================== Helpers ================== */

    protected static function currentUserName(): string
    {
        try {
            $u = Filament::auth()->user();
            $name = trim((string)($u->name ?? ''));
            if ($name === '') $name = trim((string)($u->email ?? ''));
            return $name !== '' ? $name : 'مستخدم';
        } catch (\Throwable) {
            return 'مستخدم';
        }
    }

    protected static function purgeEntitySessions(int $entityId): void
    {
        try { WhatsSession::where('entity_id', $entityId)->delete(); } catch (\Throwable $e) {
            Log::error('purgeEntitySessions failed', ['error' => $e->getMessage()]);
        }
    }

    protected static function upsertSessionRow(int $entityId, string $sessionName, bool $isConnected): void
    {
        try {
            $person = static::currentUserName();
            $row = WhatsSession::firstOrNew(['session_name' => $sessionName]);
            $row->entity_id    = $entityId;
            $row->person_name  = $person;
            $row->is_connected = $isConnected;
            $row->save();
        } catch (\Throwable $e) {
            Log::error('upsertSessionRow failed', ['error' => $e->getMessage()]);
        }
    }

    protected static function deleteSessionRow(string $sessionName): void
    {
        try { WhatsSession::where('session_name', $sessionName)->delete(); } catch (\Throwable $e) {
            Log::error('deleteSessionRow failed', ['error' => $e->getMessage()]);
        }
    }

    /* ===== Provider ===== */

    protected static function providerTriple(): ?array
    {
        try {
            if (!class_exists(WhatsProvider::class)) return null;
            $u = Filament::auth()->user();
            if (!$u) return null;

            $entityNum = (int) ($u->current_team_id ?? $u->id ?? 0);
            $waNum     = (int) ($u->id ?? 0);
            if ($entityNum <= 0 || $waNum <= 0) return null;

            $prov = new WhatsProvider();
            if (($prov->base ?? '') === '' || ($prov->secret ?? '') === '') return null;

            $session = $prov->sessionName($entityNum, $waNum);
            $token   = $prov->token($waNum, $entityNum, $session);
            return [$prov, $session, $token, $entityNum, $waNum];
        } catch (\Throwable $e) {
            Log::error('providerTriple failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    private static function normalizeRaw(string $raw): string
    {
        $u = strtoupper(str_replace(['-', ' ', '_'], '', $raw));
        if ($u === '') return '';
        if (str_contains($u, 'QR') || str_contains($u, 'SCAN')) return 'QR_READY';
        if ($u === 'SUCCESSCHAT') return 'LINKED';
        if ($u === 'READY' || $u === 'LINKED' || $u === 'SYNCED'
            || str_contains($u, 'SUCCESS') || str_contains($u, 'CONNECTED')) return 'LINKED';
        if (str_contains($u, 'ERROR') || str_contains($u, 'FAILED') || str_contains($u, 'FAIL')) return 'ERROR';
        if (str_contains($u, 'DELETED') || str_contains($u, 'REMOVED') || str_contains($u, 'NOTFOUND')) return 'DELETED';
        return 'LAUNCHING';
    }

    private static function sessionStates(): array
    {
        try {
            $t = static::providerTriple();
            if (!$t) return ['raw' => '', 'norm' => '', 'ok' => false];
            [$prov, $session, $token] = $t;

            $raw = (string) ($prov->status($session, $token) ?? '');
            Log::info('WA status snapshot', ['raw' => $raw, 'session' => $session]);
            return ['raw' => $raw, 'norm' => static::normalizeRaw($raw), 'ok' => true];
        } catch (\Throwable $e) {
            Log::error('sessionStates failed', ['error' => $e->getMessage()]);
            return ['raw' => '', 'norm' => '', 'ok' => false];
        }
    }

    /** كاش للحد من اتصالات الحالة داخل نفس الرسم */
    private static function sessionStatesCached(): array
    {
        $now = time();
        if (($now - static::$_stateCache['ts']) <= self::STATE_TTL) {
            return static::$_stateCache['value'];
        }
        $val = static::sessionStates();
        static::$_stateCache = ['value' => $val, 'ts' => $now];
        return $val;
    }

    /* ===== أسماء/أرقام الأعضاء ===== */

    private static function cleanJid(string $jid): string
    {
        $clean = (string)preg_replace('/@.+$/', '', $jid);
        return $clean !== '' ? $clean : $jid;
    }

    private static function chooseMemberLabel(array $row): string
    {
        $cands = [
            $row['name'] ?? null, $row['displayName'] ?? null, $row['display_name'] ?? null,
            $row['pushName'] ?? null, $row['push_name'] ?? null, $row['verifiedName'] ?? null,
            $row['notify'] ?? null, $row['shortName'] ?? null, $row['label'] ?? null, $row['title'] ?? null,
            $row['contactName'] ?? null, $row['user']['name'] ?? null,
        ];
        foreach ($cands as $c) {
            $c = trim((string)$c);
            if ($c !== '' && $c !== '—') return $c;
        }
        $num = trim((string)($row['phoneNumber'] ?? $row['phone_number'] ?? $row['number'] ?? ''));
        if ($num !== '') return $num;
        $pj = trim((string)($row['phoneJid'] ?? $row['phone_jid'] ?? ''));
        if ($pj !== '') {
            $n = preg_replace('/\D+/', '', $pj);
            if ($n !== '') return $n;
        }
        $jid = (string)($row['jid'] ?? $row['id'] ?? '');
        $idc = static::cleanJid($jid);
        if ($idc !== '') return $idc;
        return 'عضو';
    }

    private static function normalizeMembers(array $rows): array
    {
        $out = []; $seen = [];
        foreach ($rows as $row) {
            $jid = (string)($row['jid'] ?? $row['id'] ?? ($row['user']['jid'] ?? '') ?? ($row['participant'] ?? ''));
            $jid = trim($jid);
            if ($jid === '' || isset($seen[$jid])) continue;
            $seen[$jid] = true;

            $label = static::chooseMemberLabel($row);
            $out[] = [
                'jid'          => $jid,
                'label'        => $label,
                'phone_number' => (string)($row['phoneNumber'] ?? $row['phone_number'] ?? $row['number'] ?? ''),
                'is_admin'     => (bool)($row['is_admin'] ?? $row['isAdmin'] ?? $row['admin'] ?? false),
            ];
        }
        return $out;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->persistSearchInSession()
            ->persistColumnSearchesInSession()
            ->persistFiltersInSession()
            ->defaultSort('created_at', 'desc')
            ->paginationPageOptions([10, 25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->striped()
            ->recordUrl(fn() => null)
            ->columns([
                Tables\Columns\TextColumn::make('group_name')->label('الاسم (مزود)')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('display_name')->label('الاسم (معروض)')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('group_jid')->label('JID')->copyable()->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('account_name')->label('اسم الحساب')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('account_msisdn')->label('رقم الحساب')
                    ->formatStateUsing(fn ($state, $record) => ($record->country_dial ? '+'.$record->country_dial.' ' : '').($state ?? '—'))
                    ->copyable()->searchable()->toggleable(),
                Tables\Columns\BadgeColumn::make('transfer_type')->label('نوع المستند')
                    ->formatStateUsing(fn ($state) => match ((int)$state) {1=>'قبض',2=>'توريد',default=>'غير محدد'})
                    ->color(fn ($state) => match ((int)$state) {1=>'success',2=>'info',default=>'gray'})
                    ->icon(fn ($state)  => match ((int)$state) {1=>'heroicon-o-arrow-down-circle',2=>'heroicon-o-arrow-up-circle',default=>null})
                    ->sortable(),
                Tables\Columns\TextColumn::make('entity_name')->label('الجهة')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('currency')->label('العملة')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('Y-m-d H:i')->label('أُنشئ')->toggleable(isToggledHiddenByDefault: true),
            ])

            ->headerActions([
                Tables\Actions\Action::make('session_status')
                    ->label(fn () => 'الحالة: ' . ((static::sessionStatesCached()['norm'] ?? '') ?: '—'))
                    ->icon(fn () => match (static::sessionStatesCached()['norm'] ?? '') {
                        'LINKED'   => 'heroicon-o-signal',
                        'QR_READY' => 'heroicon-o-qr-code',
                        'ERROR'    => 'heroicon-o-exclamation-triangle',
                        default    => 'heroicon-o-clock',
                    })
                    ->color(fn () => match (static::sessionStatesCached()['norm'] ?? '') {
                        'LINKED'   => 'success',
                        'QR_READY' => 'info',
                        'ERROR'    => 'danger',
                        default    => 'gray',
                    })
                    ->disabled()
                    ->extraAttributes(['wire:poll.6s' => ''])
                    ->button(),

                Tables\Actions\Action::make('sync_session')
                    ->label('اتصال / تحديث')
                    ->icon('heroicon-o-sparkles')
                    ->visible(fn () => (static::sessionStatesCached()['norm'] ?? '') !== 'LINKED')
                    ->action(function () {
                        try {
                            $t = static::providerTriple();
                            if (!$t) { Notification::make()->title('الضبط ناقص')->warning()->send(); return; }
                            [$prov, $session, $token, $entityNum, $waNum] = $t;

                            static::purgeEntitySessions($entityNum);
                            $prov->createSession('e_'.$entityNum, 'wa_'.$waNum, $session, $token);
                            static::upsertSessionRow($entityNum, $session, false);

                            $raw  = (string) ($prov->status($session, $token) ?? '');
                            $norm = static::normalizeRaw($raw);

                            if ($norm === 'LINKED' || stripos($raw, 'successChat') !== false) {
                                static::upsertSessionRow($entityNum, $session, true);
                                Notification::make()->title('تم الاتصال وحُفظت الجلسة')->success()->body($raw !== '' ? $raw : 'SUCCESS')->send();
                                static::$_stateCache = ['value' => ['raw'=>$raw,'norm'=>'LINKED','ok'=>true], 'ts' => time()];
                                return;
                            }

                            if ($norm === 'ERROR') {
                                static::deleteSessionRow($session);
                                Notification::make()->title('حالة خطأ — حُذفت الجلسة من القاعدة')->danger()->body($raw !== '' ? $raw : 'ERROR')->send();
                                static::$_stateCache = ['value' => ['raw'=>$raw,'norm'=>'ERROR','ok'=>true], 'ts' => time()];
                                return;
                            }

                            if ($norm === 'DELETED') {
                                $prov->deleteSession($session, $token);
                                static::deleteSessionRow($session);
                                Notification::make()->title('حُذفت الجلسة')->success()->send();
                                static::$_stateCache = ['value' => ['raw'=>$raw,'norm'=>'DELETED','ok'=>true], 'ts' => time()];
                                return;
                            }

                            Notification::make()->title('قيد الإطلاق')->info()->body($raw !== '' ? $raw : 'LAUNCHING')->send();
                            static::$_stateCache = ['value' => ['raw'=>$raw,'norm'=>'LAUNCHING','ok'=>true], 'ts' => time()];
                        } catch (\Throwable $e) {
                            Log::error('WA connect/update failed', ['error' => $e->getMessage()]);
                            Notification::make()->title('فشل الاتصال')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\Action::make('show_qr')
                    ->label('عرض الباركود (QR)')
                    ->icon('heroicon-o-qr-code')
                    ->modalHeading('امسح الباركود من تطبيق واتساب')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->form([
                        Placeholder::make('qr_view')
                            ->label('')
                            ->extraAttributes(['style' => 'min-height:320px', 'wire:poll.6s' => ''])
                            ->content(function () {
                                try {
                                    $t = static::providerTriple();
                                    if (!$t) return new HtmlString('<div style="padding:16px;text-align:center">غير متصل بالمزود.</div>');
                                    [$prov,$session,$token] = $t;

                                    $qr = $prov->qr($session, $token);
                                    $statusText = (string)($qr['status'] ?? '—');

                                    $wrap  = 'display:flex;align-items:center;justify-content:center;max-height:75vh;overflow:auto;padding:16px;';
                                    $box   = 'background:#fff;padding:24px;border-radius:16px;box-shadow:0 0 0 1px #e5e7eb;';
                                    $img   = 'display:block;width:min(520px,88vw);height:auto;image-rendering:pixelated;object-fit:contain;';
                                    $pill  = 'display:inline-flex;align-items:center;gap:8px;background:#0ea5e9;color:#fff;border-radius:9999px;padding:6px 12px;font-size:12px;margin-bottom:12px;';

                                    if (is_array($qr) && isset($qr['png']) && is_string($qr['png']) && $qr['png'] !== '') {
                                        $src = 'data:image/png;base64,' . $qr['png'];
                                        return new HtmlString('<div style="'.$wrap.'"><div style="'.$box.'"><div style="'.$pill.'">الحالة: ' . $statusText . '</div><img alt="QR" src="'.$src.'" style="'.$img.'"><div style="text-align:center;margin-top:12px;font-size:12px;color:#64748b">وجّه كاميرا واتساب لهذا الكود.</div></div></div>');
                                    }

                                    if (is_array($qr) && isset($qr['raw']) && is_string($qr['raw']) && $qr['raw'] !== '') {
                                        $encoded = rawurlencode($qr['raw']);
                                        $remote = "https://api.qrserver.com/v1/create-qr-code/?size=440x440&margin=1&data={$encoded}&_t=" . time();
                                        return new HtmlString('<div style="'.$wrap.'"><div style="'.$box.'"><div style="'.$pill.'">الحالة: ' . $statusText . '</div><img alt="QR" src="'.$remote.'" style="'.$img.'"><div style="text-align:center;margin-top:12px;font-size:12px;color:#64748b">وجّه كاميرا واتساب لهذا الكود.</div></div></div>');
                                    }

                                    return new HtmlString('<div style="padding:16px;text-align:center">لا يوجد باركود متاح الآن.</div>');
                                } catch (\Throwable $e) {
                                    Log::error('WA QR failed', ['error' => $e->getMessage()]);
                                    return new HtmlString('<div style="padding:16px;color:#b91c1c;text-align:center">فشل تحميل الباركود.</div>');
                                }
                            }),
                    ]),

                /** === زر حذف الجلسة (يظهر بعد الاتصال) === */
                Tables\Actions\Action::make('delete_session')
                    ->label('حذف الجلسة')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn () => (static::sessionStatesCached()['norm'] ?? '') === 'LINKED')
                    ->action(function () {
                        try {
                            $t = static::providerTriple();
                            if (!$t) { Notification::make()->title('الضبط ناقص')->warning()->send(); return; }
                            [$prov,$session,$token,$entityNum] = $t;

                            // حذف من السيرفر
                            $prov->deleteSession($session, $token);

                            // حذف من القاعدة
                            static::deleteSessionRow($session);
                            static::purgeEntitySessions($entityNum);

                            // تحديث الحالة في الكاش لإخفاء الزر مباشرة
                            static::$_stateCache = ['value' => ['raw'=>'DELETED','norm'=>'DELETED','ok'=>true], 'ts' => time()];

                            Notification::make()->title('حُذفت الجلسة')->success()->send();
                        } catch (\Throwable $e) {
                            Log::error('WA delete failed', ['error' => $e->getMessage()]);
                            Notification::make()->title('فشل حذف الجلسة')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\Action::make('fetch_groups')
                    ->label('جلب المجموعات')
                    ->icon('heroicon-o-arrow-down-on-square-stack')
                    ->modalHeading('جلب المجموعات من الواتساب')
                    ->modalWidth('4xl')
                    ->modalSubmitActionLabel('حفظ')
                    ->modalCancelActionLabel('إغلاق')
                    ->closeModalByClickingAway(false)
                    ->form([
                        Forms\Components\Section::make('اختيار المجموعة')
                            ->schema([
                                Forms\Components\Select::make('group_jid')
                                    ->label('المجموعة (من المزود)')
                                    ->searchable()->preload()->required()
                                    ->options(function () {
                                        try {
                                            $t = static::providerTriple(); if (!$t) return [];
                                            [$prov,$session,$token] = $t;
                                            $opts = [];
                                            foreach ($prov->groups($session,$token) as $g) $opts[$g['jid']] = $g['label'];
                                            return $opts;
                                        } catch (\Throwable) { return []; }
                                    }),
                            ])->columns(1),

                        Forms\Components\Section::make('إعدادات الحفظ')
                            ->schema([
                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\TextInput::make('account_name')->label('اسم الحساب')->maxLength(191)->columnSpan(6),
                                    Forms\Components\TextInput::make('entity_name')->label('اسم الجهة')->maxLength(191)->columnSpan(6),
                                ]),
                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\Select::make('country_dial')->label('مفتاح الدولة')->options([
                                        '967'=>'🇾🇪 اليمن (+967)','966'=>'🇸🇦 السعودية (+966)','971'=>'🇦🇪 الإمارات (+971)',
                                        '965'=>'🇰🇼 الكويت (+965)','974'=>'🇶🇦 قطر (+974)','968'=>'🇴🇲 عمان (+968)','973'=>'🇧🇭 البحرين (+973)',
                                    ])->native(false)->columnSpan(4),
                                    Forms\Components\TextInput::make('account_msisdn')->label('رقم الحساب')->maxLength(32)->columnSpan(4),
                                    Forms\Components\Select::make('transfer_type')->label('نوع المستند الافتراضي')->options([1=>'قبض',2=>'توريد'])->native(false)->columnSpan(4),
                                ]),

                                Forms\Components\Select::make('currency')
                                    ->label('العملة')
                                    ->placeholder('— اختر العملة —')
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->options(function () {
                                        $tenantId = optional(filament()->getTenant())->id;
                                        return Currency::query()
                                            ->when($tenantId, fn($q)=>$q->where('entity_id',$tenantId))
                                            ->orderBy('currencie_name')
                                            ->pluck('currencie_name','currencie_name')
                                            ->toArray();
                                    })
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('currencie_name')
                                            ->label('اسم العملة (عربي)')
                                            ->placeholder('مثال: ريال يمني')
                                            ->autofocus()
                                            ->maxLength(100)
                                            ->required()
                                            ->extraAttributes(['class' => 'text-lg py-3'])
                                            ->columnSpanFull(),
                                    ])
                                    ->createOptionAction(fn (Forms\Components\Actions\Action $action) =>
                                        $action->label('إضافة عملة')->modalHeading('إضافة عملة')->modalSubmitActionLabel('حفظ')->modalWidth('md')
                                    )
                                    ->createOptionUsing(function (array $data) {
                                        $tenantId = optional(filament()->getTenant())->id;
                                        $name = trim((string)($data['currencie_name'] ?? ''));
                                        if ($name === '') {
                                            throw \Illuminate\Validation\ValidationException::withMessages([
                                                'currencie_name' => 'الاسم بالعربي مطلوب.',
                                            ]);
                                        }
                                        $exists = Currency::where('entity_id',$tenantId)->where('currencie_name',$name)->first();
                                        if ($exists) return $exists->currencie_name;

                                        $cur = Currency::create(['entity_id'=>$tenantId,'currencie_name'=>$name]);
                                        return $cur->currencie_name;
                                    })
                                    ->columnSpanFull(),

                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\Toggle::make('allow_in_group')->label('السماح بالحوالات')->columnSpan(6),
                                    Forms\Components\Toggle::make('active')->label('تفعيل المجموعة')->columnSpan(6),
                                ]),
                            ])->columns(12),
                    ])
                    ->action(function (array $data) {
                        try {
                            $t = static::providerTriple();
                            if (!$t) { Notification::make()->title('الضبط ناقص')->warning()->body('لا يمكن الحفظ.')->send(); return; }
                            [$prov,$session,$token,$entityNum] = $t;

                            $jid = (string)($data['group_jid'] ?? '');
                            if ($jid === '') { Notification::make()->title('اختر المجموعة')->warning()->send(); return; }

                            $found = collect($prov->groups($session,$token))->firstWhere('jid',$jid);
                            $groupLabel = (string)($found['label'] ?? '');

                            WhatsGroupLink::updateOrCreate(
                                ['entity_id'=>$entityNum,'group_jid'=>$jid],
                                [
                                    'session_name'   => $session,
                                    'group_name'     => $groupLabel,
                                    'display_name'   => $groupLabel,
                                    'account_name'   => $data['account_name'] ?? null,
                                    'country_dial'   => $data['country_dial'] ?? null,
                                    'account_msisdn' => $data['account_msisdn'] ?? null,
                                    'transfer_type'  => $data['transfer_type'] ?? null,
                                    'entity_name'    => $data['entity_name'] ?? null,
                                    'currency'       => $data['currency'] ?? null,
                                    'allow_in_group' => array_key_exists('allow_in_group',$data) ? (bool)$data['allow_in_group'] : null,
                                    'active'         => array_key_exists('active',$data) ? (bool)$data['active'] : null,
                                ]
                            );

                            Notification::make()->title('تم حفظ بيانات المجموعة')->success()->send();
                        } catch (\Throwable $e) {
                            Log::error('fetch_groups failed', ['error' => $e->getMessage()]);
                            Notification::make()->title('فشل الحفظ')->danger()->body($e->getMessage())->send();
                        }
                    }),
            ])

            ->actions([
                Tables\Actions\Action::make('edit_group')
                    ->label('تعديل المجموعة')
                    ->icon('heroicon-o-pencil-square')
                    ->modalHeading('تعديل بيانات المجموعة')
                    ->modalWidth('4xl')
                    ->modalSubmitActionLabel('حفظ التعديلات')
                    ->closeModalByClickingAway(false)
                    ->form(function (WhatsGroupLink $record) {
                        return [
                            Forms\Components\Section::make('اختيار المجموعة')
                                ->schema([
                                    Forms\Components\Select::make('group_jid')
                                        ->label('المجموعة (من المزود)')
                                        ->searchable()->preload()->required()
                                        ->default($record->group_jid)
                                        ->options(function () {
                                            try {
                                                $t = static::providerTriple(); if (!$t) return [];
                                                [$prov,$session,$token] = $t;
                                                $opts = [];
                                                foreach ($prov->groups($session,$token) as $g) $opts[$g['jid']] = $g['label'];
                                                return $opts;
                                            } catch (\Throwable) { return []; }
                                        }),
                                ])->columns(1),

                            Forms\Components\Section::make('حقول المجموعة')
                                ->schema([
                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\TextInput::make('account_name')->label('اسم الحساب')->maxLength(191)->default($record->account_name)->columnSpan(6),
                                        Forms\Components\TextInput::make('entity_name')->label('اسم الجهة')->maxLength(191)->default($record->entity_name)->columnSpan(6),
                                    ]),
                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\Select::make('country_dial')->label('مفتاح الدولة')->options([
                                            '967'=>'🇾🇪 اليمن (+967)','966'=>'🇸🇦 السعودية (+966)','971'=>'🇦🇪 الإمارات (+971)',
                                            '965'=>'🇰🇼 الكويت (+965)','974'=>'🇶🇦 قطر (+974)','968'=>'🇴🇲 عمان (+968)','973'=>'🇧🇭 البحرين (+973)',
                                        ])->native(false)->default($record->country_dial)->columnSpan(4),
                                        Forms\Components\TextInput::make('account_msisdn')->label('رقم الحساب')->maxLength(32)->default($record->account_msisdن)->columnSpan(4),
                                        Forms\Components\Select::make('transfer_type')->label('نوع المستند الافتراضي')->options([1=>'قبض',2=>'توريد'])->native(false)->default($record->transfer_type)->columnSpan(4),
                                    ]),

                                    Forms\Components\Select::make('currency')
                                        ->label('العملة')
                                        ->placeholder('— اختر العملة —')
                                        ->native(false)
                                        ->searchable()
                                        ->preload()
                                        ->default($record->currency)
                                        ->options(function () {
                                            $tenantId = optional(filament()->getTenant())->id;
                                            return Currency::query()
                                                ->when($tenantId, fn($q)=>$q->where('entity_id',$tenantId))
                                                ->orderBy('currencie_name')
                                                ->pluck('currencie_name','currencie_name')
                                                ->toArray();
                                        })
                                        ->createOptionForm([
                                            Forms\Components\TextInput::make('currencie_name')
                                                ->label('اسم العملة (عربي)')
                                                ->placeholder('مثال: ريال يمني')
                                                ->autofocus()
                                                ->maxLength(100)
                                                ->required()
                                                ->extraAttributes(['class' => 'text-lg py-3'])
                                                ->columnSpanFull(),
                                        ])
                                        ->createOptionAction(fn (Forms\Components\Actions\Action $action) =>
                                            $action->label('إضافة عملة')->modalHeading('إضافة عملة')->modalSubmitActionLabel('حفظ')->modalWidth('md')
                                        )
                                        ->createOptionUsing(function (array $data) {
                                            $tenantId = optional(filament()->getTenant())->id;
                                            $name = trim((string)($data['currencie_name'] ?? ''));
                                            if ($name === '') {
                                                throw \Illuminate\Validation\ValidationException::withMessages([
                                                    'currencie_name' => 'الاسم بالعربي مطلوب.',
                                                ]);
                                            }
                                            $exists = Currency::where('entity_id',$tenantId)->where('currencie_name',$name)->first();
                                            if ($exists) return $exists->currencie_name;
                                            $cur = Currency::create(['entity_id'=>$tenantId,'currencie_name'=>$name]);
                                            return $cur->currencie_name;
                                        })
                                        ->columnSpanFull(),

                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\Toggle::make('allow_in_group')->label('السماح بالحوالات')->default((bool)$record->allow_in_group)->columnSpan(6),
                                        Forms\Components\Toggle::make('active')->label('تفعيل المجموعة')->default((bool)$record->active)->columnSpan(6),
                                    ]),
                                ])->columns(12),
                        ];
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        try {
                            $t = static::providerTriple();
                            if (!$t) { Notification::make()->title('الضبط ناقص')->warning()->send(); return; }
                            [$prov,$session,$token] = $t;

                            $newJid = (string)($data['group_jid'] ?? $record->group_jid);
                            $found  = collect($prov->groups($session,$token))->firstWhere('jid',$newJid);
                            $groupLabel = (string)($found['label'] ?? $record->group_name);

                            $record->update([
                                'session_name'   => $session,
                                'group_jid'      => $newJid,
                                'group_name'     => $groupLabel,
                                'display_name'   => $groupLabel,
                                'account_name'   => $data['account_name'] ?? null,
                                'country_dial'   => $data['country_dial'] ?? null,
                                'account_msisdn' => $data['account_msisdn'] ?? null,
                                'transfer_type'  => $data['transfer_type'] ?? null,
                                'entity_name'    => $data['entity_name'] ?? null,
                                'currency'       => $data['currency'] ?? null,
                                'allow_in_group' => array_key_exists('allow_in_group',$data) ? (bool)$data['allow_in_group'] : null,
                                'active'         => array_key_exists('active',$data) ? (bool)$data['active'] : null,
                            ]);

                            Notification::make()->title('تم تحديث المجموعة')->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('فشل التحديث')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\Action::make('view_members_live')
                    ->label('عرض الأعضاء (لايف)')
                    ->icon('heroicon-o-user-circle')
                    ->modalHeading('أعضاء المجموعة من المزود')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->form(function (WhatsGroupLink $record) {
                        try {
                            $t = static::providerTriple();
                            if (!$t) return [ Placeholder::make('msg')->content('الضبط ناقص: غير متصل بالمزود.') ];
                            [$prov,$session,$token] = $t;

                            $rows = $prov->groupMembers($session, $token, $record->group_jid);
                            $normalized = static::normalizeMembers(is_array($rows) ? $rows : []);

                            $items = array_map(function ($m) {
                                $lbl = (string)$m['label'];
                                $jid = (string)$m['jid'];
                                return '<li data-q="'.htmlspecialchars($lbl.' '.$jid, ENT_QUOTES, 'UTF-8').'" style="padding:6px 10px;border-bottom:1px solid #eee;display:flex;justify-content:space-between;gap:12px;">
                                    <span style="font-weight:600">'.$lbl.'</span>
                                    <code style="opacity:.7">'.htmlspecialchars($jid, ENT_QUOTES, 'UTF-8').'</code>
                                </li>';
                            }, $normalized);

                            $html =
                                '<div style="padding:10px 10px 0">
                                    <input id="liveSearch" type="text" placeholder="بحث سريع..." style="width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:10px;margin-bottom:10px">
                                </div>
                                <ul id="liveList" style="list-style:none;margin:0;padding:0;max-height:60vh;overflow:auto;border:1px solid #eee;border-radius:10px">'
                                . implode('', $items) .
                                '</ul>
                                <script>
                                    (function(){
                                        var i=document.getElementById("liveSearch");
                                        var ul=document.getElementById("liveList");
                                        if(!i||!ul) return;
                                        i.addEventListener("input",function(){
                                            var q=(this.value||"").toLowerCase();
                                            Array.prototype.forEach.call(ul.children,function(li){
                                                var t=(li.getAttribute("data-q")||"").toLowerCase();
                                                li.style.display = t.indexOf(q)>=0 ? "" : "none";
                                            });
                                        });
                                    })();
                                </script>';

                            return [ Placeholder::make('live')->content(new HtmlString($html)) ];
                        } catch (\Throwable $e) {
                            return [ Placeholder::make('err')->content('تعذّر جلب الأعضاء: '.$e->getMessage()) ];
                        }
                    }),

                Tables\Actions\Action::make('add_members')
                    ->label('إضافة أعضاء')
                    ->icon('heroicon-o-user-plus')
                    ->modalHeading('إضافة أعضاء من الواتساب')
                    ->modalWidth('3xl')
                    ->modalSubmitActionLabel('إضافة المحدّدين')
                    ->form(function (WhatsGroupLink $record) {
                        try {
                            $t = static::providerTriple();
                            if (!$t) {
                                return [ Placeholder::make('msg')->content('الضبط ناقص: غير متصل بالمزوّد.') ];
                            }
                            [$prov,$session,$token] = $t;

                            $rows = $prov->groupMembers($session, $token, $record->group_jid);
                            $normalized = static::normalizeMembers(is_array($rows) ? $rows : []);

                            $existing = WhatsGroupMember::where('entity_id',$record->entity_id)
                                ->where('group_id',$record->id)
                                ->pluck('member_jid')->all();

                            $opts = [];
                            foreach ($normalized as $m) {
                                $jid = (string)($m['jid'] ?? '');
                                if ($jid === '' || in_array($jid, $existing, true)) continue;
                                $label = (string)$m['label'];
                                $opts[$jid] = $label;
                            }

                            if (!$opts) {
                                return [ Placeholder::make('msg')->content('لا يوجد أعضاء جدد لإضافتهم.') ];
                            }

                            return [
                                CheckboxList::make('selected_members')
                                    ->label('اختر الأعضاء لإضافتهم')
                                    ->searchable()
                                    ->bulkToggleable()
                                    ->columns(2)
                                    ->options($opts),
                            ];
                        } catch (\Throwable $e) {
                            return [ Placeholder::make('err')->content('تعذّر جلب الأعضاء: '.$e->getMessage()) ];
                        }
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        try {
                            $sel = (array)($data['selected_members'] ?? []);
                            if (!$sel) { Notification::make()->title('لم تُحدِّد أعضاء')->warning()->send(); return; }

                            if (!Schema::hasTable((new WhatsGroupMember)->getTable())) {
                                Notification::make()->title('جدول الأعضاء غير موجود')->danger()->send();
                                return;
                            }

                            $t = static::providerTriple();
                            if (!$t) { Notification::make()->title('الضبط ناقص')->warning()->send(); return; }
                            [$prov,$session,$token] = $t;

                            $rows = $prov->groupMembers($session, $token, $record->group_jid);
                            $normalized = static::normalizeMembers(is_array($rows) ? $rows : []);
                            $labels = [];
                            foreach ($normalized as $m) {
                                $j = (string)($m['jid'] ?? '');
                                if ($j === '') continue;
                                $labels[$j] = (string)$m['label'];
                            }

                            $added = 0;
                            foreach ($sel as $mjid) {
                                $mjid = (string)$mjid;
                                if ($mjid === '') continue;

                                $idc  = static::cleanJid($mjid);
                                $label = trim((string)($labels[$mjid] ?? ''));

                                $member = WhatsGroupMember::firstOrNew([
                                    'entity_id' => $record->entity_id,
                                    'group_id'  => $record->id,
                                    'member_jid'=> $mjid,
                                ]);

                                $member->member_id_clean = $idc;
                                $member->member_name = $label !== '' ? $label : $idc;
                                $member->active = true;
                                $member->save();
                                $added++;
                            }

                            Notification::make()->title('تمت الإضافة')->success()->body("تمت إضافة {$added} عضو.")->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('فشل الإضافة')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\Action::make('manage_members')
                    ->label('إدارة الأعضاء')
                    ->icon('heroicon-o-user-group')
                    ->modalHeading('أعضاء المجموعة (محفوظون)')
                    ->modalWidth('3xl')
                    ->form(function (WhatsGroupLink $record) {
                        $rows = WhatsGroupMember::query()
                            ->where('entity_id',$record->entity_id)
                            ->where('group_id',$record->id)
                            ->orderByRaw("COALESCE(NULLIF(member_name,''), NULLIF(member_id_clean,''), member_jid) ASC")
                            ->get(['id','member_jid','member_name','member_id_clean']);

                        if ($rows->isEmpty()) {
                            return [ Placeholder::make('none')->content('لا يوجد أعضاء محفوظون لهذه المجموعة.') ];
                        }

                        $options = [];
                        foreach ($rows as $m) {
                            $label = trim((string)$m->member_name);
                            if ($label === '') {
                                $label = trim((string)$m->member_id_clean);
                                if ($label === '') $label = static::cleanJid((string)$m->member_jid);
                                if ($label === '') $label = 'عضو #' . (string)$m->id;
                            }
                            $options[(string)$m->id] = $label;
                        }

                        return [
                            CheckboxList::make('member_ids')
                                ->label('الأعضاء')
                                ->searchable()
                                ->columns(2)
                                ->options($options),
                            Forms\Components\Radio::make('operation')
                                ->label('العملية')
                                ->options(['activate'=>'تفعيل','deactivate'=>'تعطيل','delete'=>'حذف'])
                                ->inline()
                                ->required(),
                        ];
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        try {
                            $ids = (array)($data['member_ids'] ?? []);
                            if (!$ids) { Notification::make()->title('اختر أعضاء')->warning()->send(); return; }

                            $q = WhatsGroupMember::query()
                                ->where('entity_id',$record->entity_id)
                                ->where('group_id',$record->id)
                                ->whereIn('id',$ids);

                            $op = (string)($data['operation'] ?? '');
                            $count = 0;
                            if ($op === 'delete') {
                                $count = (clone $q)->count();
                                (clone $q)->delete();
                            } elseif ($op === 'activate') {
                                $count = (clone $q)->update(['active'=>true]);
                            } elseif ($op === 'deactivate') {
                                $count = (clone $q)->update(['active'=>false]);
                            } else {
                                Notification::make()->title('عملية غير معروفة')->warning()->send(); return;
                            }

                            Notification::make()->title('تم التنفيذ')->success()->body("تم تنفيذ العملية على {$count} عضو.")->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('خطأ')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\DeleteAction::make()
                    ->label('حذف')->icon('heroicon-o-trash')->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحذف')
                    ->modalSubheading('سيتم حذف السجل من النظام فقط.')
                    ->successNotificationTitle('تم الحذف'),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد')->color('danger')->requiresConfirmation(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWhatsGroups::route('/'),
        ];
    }
}
