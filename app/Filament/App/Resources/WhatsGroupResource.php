<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\WhatsGroupResource\Pages;
use App\Models\Whatsapp\WhatsGroupLink;
use App\Models\Whatsapp\WhatsGroupMember;
use App\Models\Whatsapp\WhatsSession;
use App\Models\Currency;
use App\Models\TblTargat;
use App\Models\EntityEmployee;
use App\Models\TblAccount;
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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use Filament\Forms\Get;
use App\Models\Accounts\Entity;
use App\Models\Provider;

class WhatsGroupResource extends Resource
{
    protected static ?string $model = WhatsGroupLink::class;
    protected static ?string $navigationGroup = '💬 تهيئة رسائل العامة';
    protected static ?string $navigationIcon  = 'heroicon-o-chat-bubble-left-right';
    protected static ?int    $navigationSort  = 2;

    /** كاش بسيط داخل الطلب لتقليل الاتصالات المتكررة اثناء نفس الرندر */
    private static array $_stateCache = [
        'value' => ['raw' => '', 'norm' => '', 'ok' => false],
        'ts'    => 0,
    ];
    private const STATE_TTL = 3; // ثوانٍ

    /** لوق آمن لا يكسر الرندر حتى لو قناة اللوق غير مضبوطة */
    private static function safeLog(string $level, string $message, array $context = []): void
    {
        try {
            if (method_exists(Log::class, $level)) {
                Log::{$level}($message, $context);
                return;
            }
            Log::log($level, $message, $context);
        } catch (\Throwable) {
            try {
                error_log('[WA] '.$level.': '.$message.' '.json_encode($context, JSON_UNESCAPED_UNICODE));
            } catch (\Throwable) {}
        }
    }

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

    public static function getNavigationLabel(): string
    {
        return 'ربط مجموعات واتس اب';
    }

    public static function getPluralLabel(): string
    {
        return 'ربط مجموعات واتس اب';
    }

    public static function getLabel(): string
    {
        return 'ربط مجموعات واتس اب';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $tenantId = optional(filament()->getTenant())->id;

        return parent::getEloquentQuery()
            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId));
    }

    public static function canGloballySearch(): bool
    {
        return true;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['display_name', 'group_name', 'group_jid', 'account_name', 'account_msisdn', 'entity_name', 'currency'];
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
        $msisdn = (string)($record->account_msisdn ?? '');
        $num    = trim($msisdn);
        return ['JID' => (string)$record->group_jid, 'الرقم' => ($num !== '' ? $num : '—')];
    }

    /* ================== Helpers ================== */

    protected static function currentUserName(): string
    {
        try {
            $u = Filament::auth()->user();
            $name = trim((string)($u->name ?? ''));
            if ($name === '') {
                $name = trim((string)($u->email ?? ''));
            }
            return $name !== '' ? $name : 'مستخدم';
        } catch (\Throwable) {
            return 'مستخدم';
        }
    }

    protected static function purgeEntitySessions(int $entityId): void
    {
        try {
            WhatsSession::where('entity_id', $entityId)->delete();
        } catch (\Throwable $e) {
            static::safeLog('error', 'purgeEntitySessions failed', ['error' => $e->getMessage()]);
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
            static::safeLog('error', 'upsertSessionRow failed', ['error' => $e->getMessage()]);
        }
    }

    protected static function deleteSessionRow(string $sessionName): void
    {
        try {
            WhatsSession::where('session_name', $sessionName)->delete();
        } catch (\Throwable $e) {
            static::safeLog('error', 'deleteSessionRow failed', ['error' => $e->getMessage()]);
        }
    }

    /* ===== Provider ===== */

    protected static function providerTriple(): ?array
    {
        try {
            if (!class_exists(WhatsProvider::class)) {
                return null;
            }

            $user = Filament::auth()->user();
            if (!$user) {
                return null;
            }

            // ✅ نحاول نحدد رقم الكيان (Entity ID) بثلاث طرق:
            $tenant = filament()->getTenant();
            $entityId = null;

            if ($tenant && isset($tenant->id)) {
                $entityId = (int) $tenant->id;
            }

            // في حال بعض الأنظمة تستخدم current_team_id كـ entity_id
            if (!$entityId && isset($user->current_team_id)) {
                $entityId = (int) $user->current_team_id;
            }

            if ($entityId <= 0) {
                static::safeLog('warning', 'providerTriple: no entity id', [
                    'user_id' => $user->id ?? null,
                ]);
                return null;
            }

            // ✅ نجيب الكيان الحقيقي من موديل App\Models\Accounts\Entity
            $entity = Entity::find($entityId);
            if (!$entity) {
                static::safeLog('warning', 'providerTriple: entity not found', [
                    'entity_id' => $entityId,
                ]);
                return null;
            }

            // ✅ نقرأ provider_id من الكيان نفسه
            $providerId = (int) ($entity->provider_id ?? 0);
            if ($providerId <= 0) {
                static::safeLog('warning', 'providerTriple: entity has no provider_id', [
                    'entity_id' => $entityId,
                ]);
                return null;
            }

            // ✅ نجيب المزود من جدول providers، لازم يكون مفعل
            $provider = Provider::query()
                ->where('id', $providerId)
                ->where('is_active', true)
                ->first();

            if (!$provider) {
                static::safeLog('warning', 'providerTriple: provider inactive or missing', [
                    'entity_id'   => $entityId,
                    'provider_id' => $providerId,
                ]);
                return null;
            }

            // ✅ نمرر دومين هذا المزود مباشرة لـ WhatsProvider
            $baseDomain = (string) $provider->domain;
            $prov       = new WhatsProvider($baseDomain);

            if (($prov->base ?? '') === '' || ($prov->secret ?? '') === '') {
                static::safeLog('warning', 'providerTriple: base or secret empty', [
                    'entity_id'   => $entityId,
                    'provider_id' => $providerId,
                    'base'        => $prov->base ?? null,
                    'has_secret'  => ($prov->secret ?? '') !== '',
                ]);
                return null;
            }

            // ✅ نستخدم رقم الكيان و رقم المستخدم كما كان
            $entityNum = $entityId;
            $waNum     = (int) ($user->id ?? 0);

            if ($waNum <= 0) {
                static::safeLog('warning', 'providerTriple: invalid user id', [
                    'entity_id' => $entityId,
                    'user_id'   => $user->id ?? null,
                ]);
                return null;
            }

            $session = $prov->sessionName($entityNum, $waNum);
            $token   = $prov->token($waNum, $entityNum, $session);

            return [$prov, $session, $token, $entityNum, $waNum];
        } catch (\Throwable $e) {
            static::safeLog('error', 'providerTriple failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    private static function isUnreachable(mixed $raw): bool
    {
        // لا يوجد رد إطلاقًا
        if ($raw === null) return true;

        // نص فارغ = فشل وصول
        if (is_string($raw) && trim($raw) === '') return true;

        // مصفوفة بها رسالة خطأ "شبكيّة" مألوفة
        if (is_array($raw)) {
            $err = '';
            if (isset($raw['error'])) {
                $err = (string) $raw['error'];
            } elseif (isset($raw['message'])) {
                $err = (string) $raw['message'];
            }

            if ($err !== '' && preg_match(
                '/(ECONNREFUSED|ENOTFOUND|EAI_AGAIN|ETIMEDOUT|TIMEDOUT|TIMEOUT|NETWORK|CONNECTION\s*REFUSED|COULD\s*NOT\s*RESOLVE|FAILED\s*TO\s*CONNECT|FETCH\s*FAILED|CURL\s*ERROR)/i',
                $err
            )) {
                return true;
            }

            // لو لا يوجد status/code إطلاقًا ومع ذلك في حقل error عام
            if (!isset($raw['status']) && !isset($raw['code']) && $err !== '') {
                return true;
            }
        }

        // نصوص أخطاء شبكيّة شائعة
        if (is_string($raw)) {
            if (preg_match(
                '/(ECONNREFUSED|ENOTFOUND|EAI_AGAIN|ETIMEDOUT|TIMEDOUT|TIMEOUT|NETWORK|CONNECTION\s*REFUSED|COULD\s*NOT\s*RESOLVE|FAILED\s*TO\s*CONNECT|FETCH\s*FAILED|CURL\s*ERROR)/i',
                $raw
            )) {
                return true;
            }
        }

        return false;
    }

    private static function parseStatusCode(mixed $raw): int
    {
        // أرقام مباشرة
        if (is_int($raw)) return $raw;
        if (is_string($raw) && is_numeric($raw)) return (int) $raw;

        // مصفوفة من المزود
        if (is_array($raw)) {
            if (isset($raw['status']) && is_numeric($raw['status'])) return (int) $raw['status'];
            if (isset($raw['code'])   && is_numeric($raw['code']))   return (int) $raw['code'];
        }

        // نصوص قديمة/حرة من المزود
        if (is_string($raw)) {
            $u = strtoupper(str_replace(['-', ' ', '_'], '', $raw));

            if (str_contains($u, 'DELETED')) return 0; // جلسة محذوفة = غير متصل
            if (str_contains($u, 'CONNECTED') || str_contains($u, 'SUCCESSCHAT') || str_contains($u, 'SUCCESS')) return 1;
            if (str_contains($u, 'SCANNED') || str_contains($u, 'SCANOK')) return 4;
            if (str_contains($u, 'QR') || str_contains($u, 'SCAN')) return 3;

            // أي ERROR/FAIL من المزود (والاتصال به قائم) = الجلسة غير متصلة
            if (str_contains($u, 'ERROR') || str_contains($u, 'FAIL') || str_contains($u, 'FAILED')) return 0;
        }

        // افتراضي: جاري الاتصال
        return 2;
    }

    private static function normalizeRaw(int $code): string
    {
        return match ($code) {
            -1 => 'فشل في الاتصال',
             0 => 'لا يوجد اتصال',
             1 => 'متصل',
             2 => 'جاري الاتصال',
             3 => 'البار كود جاهز للمسح',
             4 => 'تم مسح البار كود',
            default => 'لا يوجد اتصال',
        };
    }

    private static function sessionStates(): array
    {
        try {
            $t = static::providerTriple();
            if (!$t) {
                return ['code' => -1, 'label' => static::normalizeRaw(-1), 'ok' => false];
            }
            [$prov, $session, $token] = $t;

            $raw = $prov->status($session, $token);

            // ⬅️ هنا نتحقق أولًا: هل المزوّد غير قابل للوصول؟
            if (static::isUnreachable($raw)) {
                return ['code' => -1, 'label' => static::normalizeRaw(-1), 'ok' => false];
            }

            $code  = static::parseStatusCode($raw);
            $label = static::normalizeRaw($code);

            static::safeLog('info', 'WA status snapshot', [
                'raw'     => is_scalar($raw) ? (string)$raw : json_encode($raw, JSON_UNESCAPED_UNICODE),
                'code'    => $code,
                'label'   => $label,
                'session' => $session,
            ]);

            return ['code' => $code, 'label' => $label, 'ok' => true];
        } catch (\Throwable $e) {
            static::safeLog('error', 'sessionStates failed', ['error' => $e->getMessage()]);
            return ['code' => -1, 'label' => static::normalizeRaw(-1), 'ok' => false];
        }
    }

    /** كاش سريع (5 ثواني) يمنع الاتصال الخارجي في كل طلب ويعمل حتى لو تعطّل المزود */
    private static function sessionStatesCached(): array
    {
        $now = time();
        if (($now - static::$_stateCache['ts']) <= self::STATE_TTL && isset(static::$_stateCache['value']['code'])) {
            return static::$_stateCache['value'];
        }

        try {
            $t = static::providerTriple();
            $session = $t[1] ?? '__no_session__';
            $key = 'wa:status:' . $session;

            // ❗️اعتمد لقطة واحدة موحّدة من sessionStates()
            $val = Cache::remember($key, 5, fn () => static::sessionStates());

            static::$_stateCache = ['value' => $val, 'ts' => time()];
            return $val;
        } catch (\Throwable $e) {
            static::safeLog('error', 'sessionStatesCached failed', ['error' => $e->getMessage()]);
            if (($now - static::$_stateCache['ts']) <= self::STATE_TTL && isset(static::$_stateCache['value']['code'])) {
                return static::$_stateCache['value'];
            }
            $val = static::sessionStates(); // فالـباك موحّد
            static::$_stateCache = ['value' => $val, 'ts' => time()];
            return $val;
        }
    }

    /* ===== أسماء/أرقام الأعضاء ===== */

    private static function cleanJid(string $jid): string
    {
        $clean = (string) preg_replace('/@.+$/', '', $jid);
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
        $out  = [];
        $seen = [];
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

    /** ===== فحوصات ربط تمنع حذف المجموعة لو مستخدمة ===== */
    protected static function blockingRefsCount(WhatsGroupLink $record): int
    {
        try {
            if (Schema::hasTable((new TblTargat)->getTable())) {
                return (int) TblTargat::where('wa_group_id', $record->id)->count();
            }
        } catch (\Throwable $e) {
            static::safeLog('error', 'blockingRefsCount failed', ['error' => $e->getMessage()]);
        }
        return 0;
    }

    protected static function deleteGroupCascade(WhatsGroupLink $record): array
    {
        $deletedMembers = 0;
        DB::transaction(function () use ($record, &$deletedMembers) {
            // حذف الأعضاء المرتبطين بهذه المجموعة
            $deletedMembers = (int) WhatsGroupMember::where('entity_id', $record->entity_id)
                ->where('group_id', $record->id)
                ->delete();

            // حذف المجموعة نفسها
            $record->delete();
        });

        return ['deleted_members' => $deletedMembers];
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
            ->recordUrl(fn () => null)
            ->columns([
                Tables\Columns\TextColumn::make('group_name')
                    ->label('الاسم (مزود)')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('display_name')
                    ->label('الاسم (معروض)')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('group_jid')
                    ->label('JID')
                    ->copyable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('account_name')
                    ->label('اسم الحساب')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('account_msisdn')
                    ->label('رقم الحساب')
                    ->formatStateUsing(fn ($state) => ($state ?? '—'))
                    ->copyable()
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\BadgeColumn::make('transfer_type')
                    ->label('نوع المستند')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1       => 'قبض',
                        2       => 'توريد',
                        default => 'غير محدد',
                    })
                    ->color(fn ($state) => match ((int) $state) {
                        1       => 'success',
                        2       => 'info',
                        default => 'gray',
                    })
                    ->icon(fn ($state) => match ((int) $state) {
                        1       => 'heroicon-o-arrow-down-circle',
                        2       => 'heroicon-o-arrow-up-circle',
                        default => null,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('entity_name')
                    ->label('الجهة')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('currency')
                    ->label('العملة')
                    ->searchable()
                    ->toggleable(),

                // ✅ عمود المستخدم (اسم الموظف أو "كافة المستخدمين")
                Tables\Columns\TextColumn::make('user_display')
                    ->label('المستخدم')
                    ->state(function (WhatsGroupLink $record) {
                        if ($record->all_users || empty($record->employee_id)) {
                            return 'كافة المستخدمين';
                        }
                        $emp = EntityEmployee::find($record->employee_id);
                        return $emp?->employee_name ?? '—';
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y-m-d H:i')
                    ->label('أُنشئ')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->headerActions([
                Tables\Actions\Action::make('session_status')
                    ->label(fn () => 'الحالة: ' . (static::sessionStatesCached()['label'] ?? '—'))
                    ->icon(function () {
                        $code = (int) (static::sessionStatesCached()['code'] ?? 0);
                        return match ($code) {
                            1   => 'heroicon-o-signal',               // متصل
                            3   => 'heroicon-o-qr-code',              // QR جاهز
                            4   => 'heroicon-o-check-circle',         // تم المسح
                            -1  => 'heroicon-o-exclamation-triangle', // خطأ
                            2   => 'heroicon-o-clock',                // جاري الاتصال
                            default => 'heroicon-o-clock',
                        };
                    })
                    ->color(function () {
                        $code = (int) (static::sessionStatesCached()['code'] ?? 0);
                        return match ($code) {
                            1       => 'success',
                            3, 4    => 'info',
                            -1      => 'danger',
                            2       => 'warning',
                            default => 'gray',
                        };
                    })
                    ->disabled()
                    ->extraAttributes(['wire:poll.6s' => ''])
                    ->button(),

                Tables\Actions\Action::make('sync_session')
                    ->label('اتصال / تحديث')
                    ->icon('heroicon-o-sparkles')
                    ->visible(fn () => in_array((int) (static::sessionStatesCached()['code'] ?? 0), [0, -1], true))
                    ->action(function () {
                        try {
                            $t = static::providerTriple();

                            // ✅ لا نحاول الاتصال إذا لم يكن الكيان مربوطاً بمزود واتساب مفعل
                            if (!$t) {
                                Notification::make()
                                    ->title('لا يمكن الاتصال بالمزود')
                                    ->warning()
                                    ->body('هذا الكيان غير مربوط بمزود واتساب مفعل. افتح شاشة "المزودون" وحدد المزود لهذا الكيان ثم حاول مرة أخرى.')
                                    ->send();
                                return;
                            }

                            [$prov, $session, $token, $entityNum, $waNum] = $t;

                            static::purgeEntitySessions($entityNum);
                            $prov->createSession('e_' . $entityNum, 'wa_' . $waNum, $session, $token);
                            static::upsertSessionRow($entityNum, $session, false);

                            $raw   = $prov->status($session, $token);
                            $code  = static::parseStatusCode($raw);
                            $label = static::normalizeRaw($code);

                            if ($code === 1) { // متصل
                                static::upsertSessionRow($entityNum, $session, true);
                                Cache::forget('wa:status:' . $session);
                                Notification::make()
                                    ->title('تم الاتصال وحُفظت الجلسة')
                                    ->success()
                                    ->body($label)
                                    ->send();
                                static::$_stateCache = [
                                    'value' => ['code' => $code, 'label' => $label, 'ok' => true],
                                    'ts'    => time(),
                                ];
                                return;
                            }

                            if ($code === -1) { // خطأ
                                static::deleteSessionRow($session);
                                Cache::forget('wa:status:' . $session);
                                Notification::make()
                                    ->title('حالة خطأ — حُذفت الجلسة من القاعدة')
                                    ->danger()
                                    ->body($label)
                                    ->send();
                                static::$_stateCache = [
                                    'value' => ['code' => $code, 'label' => $label, 'ok' => true],
                                    'ts'    => time(),
                                ];
                                return;
                            }

                            // إن رجع المزوّد نص "DELETED" صراحة
                            if (is_string($raw) && stripos((string) $raw, 'DELETED') !== false) {
                                $prov->deleteSession($session, $token);
                                static::deleteSessionRow($session);
                                Cache::forget('wa:status:' . $session);
                                Notification::make()->title('حُذفت الجلسة')->success()->send();
                                static::$_stateCache = [
                                    'value' => [
                                        'code'  => 0,
                                        'label' => static::normalizeRaw(0),
                                        'ok'    => true,
                                    ],
                                    'ts' => time(),
                                ];
                                return;
                            }

                            Cache::forget('wa:status:' . $session);
                            Notification::make()
                                ->title('قيد الإطلاق')
                                ->info()
                                ->body($label ?: 'جاري الاتصال')
                                ->send();
                            static::$_stateCache = [
                                'value' => ['code' => $code, 'label' => $label, 'ok' => true],
                                'ts'    => time(),
                            ];
                        } catch (\Throwable $e) {
                            static::safeLog('error', 'WA connect/update failed', ['error' => $e->getMessage()]);
                            Notification::make()
                                ->title('فشل الاتصال')
                                ->danger()
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('show_qr')
                    ->label('عرض الباركود (QR)')
                    ->icon('heroicon-o-qr-code')
                    ->visible(fn () => ((int) (static::sessionStatesCached()['code'] ?? 0)) === 3)
                    ->modalHeading('امسح الباركود من تطبيق واتساب')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->form([
                        Placeholder::make('qr_view')
                            ->label('')
                            ->extraAttributes(['style' => 'min-height:320px', 'wire:poll.1000ms' => ''])
                            ->content(function () {
                                try {
                                    $t = static::providerTriple();
                                    if (!$t) {
                                        return new HtmlString('<div style="padding:16px;text-align:center">غير متصل بالمزود.</div>');
                                    }
                                    [$prov, $session, $token] = $t;

                                    $qr          = $prov->qr($session, $token);
                                    $qrStatusRaw = $qr['status'] ?? null;
                                    $qrCode      = static::parseStatusCode($qrStatusRaw);

                                    $rawStatus   = $prov->status($session, $token);
                                    $statusCode  = static::parseStatusCode($rawStatus);

                                    // عند الاتصال: نعرض رسالة فقط
                                    if ($qrCode === 1 || $statusCode === 1) {
                                        $box      = 'background:#fff;padding:24px;border-radius:16px;box-shadow:0 0 0 1px #e5e7eb;text-align:center;';
                                        $title    = 'font-size:18px;font-weight:700;color:#16a34a;margin-bottom:6px;';
                                        $subtitle = 'font-size:13px;color:#64748b;';
                                        return new HtmlString(
                                            '<div style="display:flex;align-items:center;justify-content:center;max-height:75vh;overflow:auto;padding:16px;">' .
                                            '<div style="' . $box . '">' .
                                            '<div style="' . $title . '">تم الاتصال بنجاح ✅</div>' .
                                            '<div style="' . $subtitle . '">يمكنك الآن إغلاق النافذة بالضغط على زر «إغلاق».</div>' .
                                            '</div></div>'
                                        );
                                    }

                                    $statusText = static::normalizeRaw($qrCode);
                                    $wrap  = 'display:flex;align-items:center;justify-content:center;max-height:75vh;overflow:auto;padding:16px;';
                                    $box   = 'background:#fff;padding:24px;border-radius:16px;box-shadow:0 0 0 1px #e5e7eb;';
                                    $img   = 'display:block;width:min(520px,88vw);height:auto;image-rendering:pixelated;object-fit:contain;';
                                    $pill  = 'display:inline-flex;align-items:center;gap:8px;background:#0ea5e9;color:#fff;border-radius:9999px;padding:6px 12px;font-size:12px;margin-bottom:12px;';
                                    $hint  = '<div style="text-align:center;margin-top:12px;font-size:12px;color:#64748b;white-space:normal;line-height:1.6">
                                        وجّه كاميرا واتساب لهذا الكود.<br>
                                        بعد المسح، انتظر ثوانٍ قليلة حتى يتم الاتصال تلقائيًا.<br>
                                        عند الاتصال ستظهر عبارة <strong>تم الاتصال</strong> — يُمكنك عندها الضغط على زر <strong>إغلاق</strong>.
                                    </div>';

                                    if (is_array($qr) && isset($qr['png']) && is_string($qr['png']) && $qr['png'] !== '') {
                                        $src = 'data:image/png;base64,' . $qr['png'];
                                        return new HtmlString(
                                            '<div style="' . $wrap . '"><div style="' . $box . '">' .
                                            '<div style="' . $pill . '">الحالة: ' . $statusText . '</div>' .
                                            '<img alt="QR" src="' . $src . '" style="' . $img . '">' .
                                            $hint .
                                            '</div></div>'
                                        );
                                    }

                                    if (is_array($qr) && isset($qr['raw']) && is_string($qr['raw']) && $qr['raw'] !== '') {
                                        $encoded = rawurlencode($qr['raw']);
                                        $remote  = "https://api.qrserver.com/v1/create-qr-code/?size=440x440&margin=1&data={$encoded}&_t=" . time();
                                        return new HtmlString(
                                            '<div style="' . $wrap . '"><div style="' . $box . '">' .
                                            '<div style="' . $pill . '">الحالة: ' . $statusText . '</div>' .
                                            '<img alt="QR" src="' . $remote . '" style="' . $img . '">' .
                                            $hint .
                                            '</div></div>'
                                        );
                                    }

                                    return new HtmlString('<div style="padding:16px;text-align:center">لا يوجد باركود متاح الآن.</div>');
                                } catch (\Throwable $e) {
                                    static::safeLog('error', 'WA QR failed', ['error' => $e->getMessage()]);
                                    return new HtmlString('<div style="padding:16px;color:#b91c1c;text-align:center">فشل تحميل الباركود.</div>');
                                }
                            }),
                    ]),

                Tables\Actions\Action::make('delete_session')
                    ->label('حذف الجلسة')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn () => ((int) (static::sessionStatesCached()['code'] ?? 0)) === 1)
                    ->action(function () {
                        try {
                            $t = static::providerTriple();
                            if (!$t) {
                                Notification::make()->title('الضبط ناقص')->warning()->send();
                                return;
                            }
                            [$prov, $session, $token, $entityNum] = $t;

                            $prov->deleteSession($session, $token);

                            static::deleteSessionRow($session);
                            static::purgeEntitySessions($entityNum);

                            Cache::forget('wa:status:' . $session);
                            static::$_stateCache = [
                                'value' => [
                                    'code'  => 0,
                                    'label' => static::normalizeRaw(0),
                                    'raw'   => 'DELETED',
                                    'ok'    => true,
                                ],
                                'ts' => time(),
                            ];

                            Notification::make()->title('حُذفت الجلسة')->success()->send();
                        } catch (\Throwable $e) {
                            static::safeLog('error', 'WA delete failed', ['error' => $e->getMessage()]);
                            Notification::make()->title('فشل حذف الجلسة')->danger()->body($e->getMessage())->send();
                        }
                    }),

                Tables\Actions\Action::make('fetch_groups')
                    ->label('جلب المجموعات')
                    ->icon('heroicon-o-arrow-down-on-square-stack')
                    ->visible(fn () => ((int) (static::sessionStatesCached()['code'] ?? 0)) === 1)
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
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->options(function () {
                                        try {
                                            $t = static::providerTriple();
                                            if (!$t) {
                                                return [];
                                            }
                                            [$prov, $session, $token] = $t;
                                            $opts = [];
                                            foreach ($prov->groups($session, $token) as $g) {
                                                $opts[$g['jid']] = $g['label'];
                                            }
                                            return $opts;
                                        } catch (\Throwable) {
                                            return [];
                                        }
                                    }),
                            ])->columns(1),

                        Forms\Components\Section::make('إعدادات الحفظ')
                            ->schema([
                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\Select::make('account_id')
                                        ->label('اسم الحساب')
                                        ->placeholder('— اختر الحساب —')
                                        ->searchable()
                                        ->preload()
                                        ->options(function () {
                                            $tenantId = optional(filament()->getTenant())->id;
                                            if (!$tenantId) {
                                                return [];
                                            }

                                            return TblAccount::query()
                                                ->where('entity_id', $tenantId)
                                                ->where('active', true)
                                                ->orderBy('account_name')
                                                ->pluck('account_name', 'id')
                                                ->toArray();
                                        })
                                        ->required()
                                        ->columnSpan(6),

                                    Forms\Components\TextInput::make('entity_name')
                                        ->label('اسم الجهة')
                                        ->maxLength(191)
                                        ->columnSpan(6),
                                ]),

                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\TextInput::make('account_msisdn')
                                        ->label('رقم الحساب')
                                        ->maxLength(32)
                                        ->columnSpan(6),

                                    Forms\Components\Select::make('transfer_type')
                                        ->label('نوع المستند الافتراضي')
                                        ->options([1 => 'قبض', 2 => 'توريد'])
                                        ->native(false)
                                        ->columnSpan(6),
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
                                            ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                            ->orderBy('currencie_name')
                                            ->pluck('currencie_name', 'currencie_name')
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
                                        $exists = Currency::where('entity_id', $tenantId)->where('currencie_name', $name)->first();
                                        if ($exists) return $exists->currencie_name;

                                        $cur = Currency::create(['entity_id' => $tenantId, 'currencie_name' => $name]);
                                        return $cur->currencie_name;
                                    })
                                    ->columnSpanFull(),

                                // ✅ خيار كافة المستخدمين + اختيار موظف
                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\Toggle::make('all_users')
                                        ->label('كافة المستخدمين')
                                        ->inline(false)
                                        ->default(false)
                                        ->live()
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            if ($state) {
                                                $set('employee_id', null);
                                            }
                                        })
                                        ->columnSpan(3),

                                    Forms\Components\Select::make('employee_id')
                                        ->label('اسم الموظف')
                                        ->placeholder('— اختر الموظف —')
                                        ->searchable()
                                        ->preload()
                                        ->options(function () {
                                            $tenantId = optional(filament()->getTenant())->id;
                                            return EntityEmployee::query()
                                                ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                                ->where('active', true)
                                                ->orderBy('employee_name')
                                                ->pluck('employee_name', 'id')
                                                ->toArray();
                                        })
                                        ->disabled(fn (Get $get) => (bool) $get('all_users'))
                                        ->dehydrated(true)
                                        ->columnSpan(9),
                                ]),

                                Forms\Components\Grid::make(12)->schema([
                                    Forms\Components\Toggle::make('allow_in_group')
                                        ->label('عمولة مبلغ صافي')
                                        ->columnSpan(6),

                                    Forms\Components\Toggle::make('active')
                                        ->label('تفعيل المجموعة')
                                        ->columnSpan(6),
                                ]),
                            ])->columns(12),
                    ])
                    ->action(function (array $data) {
                        try {
                            $t = static::providerTriple();
                            if (!$t) {
                                Notification::make()
                                    ->title('الضبط ناقص')
                                    ->warning()
                                    ->body('لا يمكن الحفظ.')
                                    ->send();
                                return;
                            }
                            [$prov, $session, $token, $entityNum] = $t;

                            $jid = (string)($data['group_jid'] ?? '');
                            if ($jid === '') {
                                Notification::make()->title('اختر المجموعة')->warning()->send();
                                return;
                            }

                            $found      = collect($prov->groups($session, $token))->firstWhere('jid', $jid);
                            $groupLabel = (string)($found['label'] ?? '');

                            // منطق الحفظ: إن لم يُختر موظف ➜ كافة المستخدمين تلقائيًا
                            $isAllUsers = !empty($data['all_users']) || empty($data['employee_id']);
                            $empId      = $isAllUsers ? null : ($data['employee_id'] ?? null);

                            // 🔹 ربط الحساب من TblAccount
                            $accountId   = (int) ($data['account_id'] ?? 0);
                            $accountName = null;
                            if ($accountId > 0) {
                                $accountName = TblAccount::query()
                                    ->where('entity_id', $entityNum)
                                    ->where('id', $accountId)
                                    ->value('account_name');
                            }

                            WhatsGroupLink::updateOrCreate(
                                ['entity_id' => $entityNum, 'group_jid' => $jid],
                                [
                                    'session_name'   => $session,
                                    'group_name'     => $groupLabel,
                                    'display_name'   => $groupLabel,

                                    'account_id'     => $accountId ?: null,
                                    'account_name'   => $accountName,

                                    'account_msisdn' => $data['account_msisdn'] ?? null,
                                    'transfer_type'  => $data['transfer_type'] ?? null,
                                    'entity_name'    => $data['entity_name'] ?? null,
                                    'currency'       => $data['currency'] ?? null,
                                    'all_users'      => $isAllUsers,
                                    'employee_id'    => $empId,
                                    'allow_in_group' => array_key_exists('allow_in_group', $data) ? (bool) $data['allow_in_group'] : null,
                                    'active'         => array_key_exists('active', $data) ? (bool) $data['active'] : null,
                                ]
                            );

                            Notification::make()->title('تم حفظ بيانات المجموعة')->success()->send();
                        } catch (\Throwable $e) {
                            static::safeLog('error', 'fetch_groups failed', ['error' => $e->getMessage()]);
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
                            // ✅ لا نحمل من المزود هنا نهائياً، فقط نظهر معلومات ثابتة
                            Forms\Components\Section::make('بيانات المجموعة (ثابتة)')
                                ->schema([
                                    Placeholder::make('group_info')
                                        ->label('المجموعة')
                                        ->content(fn () =>
                                            new HtmlString(
                                                '<div><strong>'
                                                . e($record->group_name ?: $record->display_name ?: 'مجموعة')
                                                . '</strong><br><code>'
                                                . e($record->group_jid)
                                                . '</code></div>'
                                            )
                                        ),
                                ])->columns(1),

                            Forms\Components\Section::make('حقول المجموعة')
                                ->schema([
                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\Select::make('account_id')
                                            ->label('اسم الحساب')
                                            ->placeholder('— اختر الحساب —')
                                            ->searchable()
                                            ->preload()
                                            ->default($record->account_id > 0 ? $record->account_id : null)
                                            ->options(function () {
                                                $tenantId = optional(filament()->getTenant())->id;
                                                if (!$tenantId) {
                                                    return [];
                                                }

                                                return TblAccount::query()
                                                    ->where('entity_id', $tenantId)
                                                    ->where('active', true)
                                                    ->orderBy('account_name')
                                                    ->pluck('account_name', 'id')
                                                    ->toArray();
                                            })
                                            ->required()
                                            ->columnSpan(6),

                                        Forms\Components\TextInput::make('entity_name')
                                            ->label('اسم الجهة')
                                            ->maxLength(191)
                                            ->default($record->entity_name)
                                            ->columnSpan(6),
                                    ]),

                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\TextInput::make('account_msisdn')
                                            ->label('رقم الحساب')
                                            ->maxLength(32)
                                            ->default($record->account_msisdn)
                                            ->columnSpan(6),

                                        Forms\Components\Select::make('transfer_type')
                                            ->label('نوع المستند الافتراضي')
                                            ->options([1 => 'قبض', 2 => 'توريد'])
                                            ->native(false)
                                            ->default($record->transfer_type)
                                            ->columnSpan(6),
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
                                                ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                                ->orderBy('currencie_name')
                                                ->pluck('currencie_name', 'currencie_name')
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
                                            $exists = Currency::where('entity_id', $tenantId)->where('currencie_name', $name)->first();
                                            if ($exists) {
                                                return $exists->currencie_name;
                                            }
                                            $cur = Currency::create(['entity_id' => $tenantId, 'currencie_name' => $name]);
                                            return $cur->currencie_name;
                                        })
                                        ->columnSpanFull(),

                                    // ✅ خيار كافة المستخدمين + اختيار موظف (تعديل) بدون أصفار
                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\Toggle::make('all_users')
                                            ->label('كافة المستخدمين')
                                            ->inline(false)
                                            ->default((bool) $record->all_users)
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                if ($state) {
                                                    $set('employee_id', null);
                                                }
                                            })
                                            ->columnSpan(3),

                                        Forms\Components\Select::make('employee_id')
                                            ->label('اسم الموظف')
                                            ->placeholder('— اختر الموظف —')
                                            ->searchable()
                                            ->preload()
                                            ->default($record->employee_id ?: null)
                                            ->options(function () {
                                                $tenantId = optional(filament()->getTenant())->id;
                                                return EntityEmployee::query()
                                                    ->when($tenantId, fn ($q) => $q->where('entity_id', $tenantId))
                                                    ->where('active', true)
                                                    ->orderBy('employee_name')
                                                    ->pluck('employee_name', 'id')
                                                    ->toArray();
                                            })
                                            ->disabled(fn (Get $get) => (bool) $get('all_users'))
                                            ->dehydrated(true)
                                            ->columnSpan(9),
                                    ]),

                                    Forms\Components\Grid::make(12)->schema([
                                        Forms\Components\Toggle::make('allow_in_group')
                                            ->label('السماح بالحوالات')
                                            ->default((bool) $record->allow_in_group)
                                            ->columnSpan(6),

                                        Forms\Components\Toggle::make('active')
                                            ->label('تفعيل المجموعة')
                                            ->default((bool) $record->active)
                                            ->columnSpan(6),
                                    ]),
                                ])->columns(12),
                        ];
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        try {
                            // ✅ منطق التعديل محلي فقط، بدون أي اتصال بالمزوّد

                            // منطق "كافة المستخدمين"
                            $isAllUsers = !empty($data['all_users']) || empty($data['employee_id']);
                            $empId      = $isAllUsers ? null : ($data['employee_id'] ?? null);

                            // ربط الحساب
                            $accountId   = (int) ($data['account_id'] ?? 0);
                            $accountName = $record->account_name;
                            if ($accountId > 0) {
                                $accountName = TblAccount::query()
                                    ->where('entity_id', $record->entity_id)
                                    ->where('id', $accountId)
                                    ->value('account_name') ?? $accountName;
                            } else {
                                $accountId = 0;
                            }

                            $record->update([
                                // لا نلمس session_name / group_jid / group_name / display_name
                                'session_name'   => $record->session_name,
                                'group_jid'      => $record->group_jid,
                                'group_name'     => $record->group_name,
                                'display_name'   => $record->display_name,

                                'account_id'     => $accountId ?: null,
                                'account_name'   => $accountName,

                                'account_msisdn' => $data['account_msisdn'] ?? $record->account_msisdn,
                                'transfer_type'  => $data['transfer_type'] ?? $record->transfer_type,
                                'entity_name'    => $data['entity_name'] ?? $record->entity_name,
                                'currency'       => $data['currency'] ?? $record->currency,

                                'all_users'      => $isAllUsers,
                                'employee_id'    => $empId,

                                'allow_in_group' => array_key_exists('allow_in_group', $data)
                                    ? (bool) $data['allow_in_group']
                                    : $record->allow_in_group,

                                'active'         => array_key_exists('active', $data)
                                    ? (bool) $data['active']
                                    : $record->active,
                            ]);

                            Notification::make()->title('تم تحديث المجموعة')->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('فشل التحديث')->danger()->body($e->getMessage())->send();
                        }
                    }),

                // 🔴 زر "عرض الأعضاء (لايف)" محذوف نهائيًا حسب طلبك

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
                                return [
                                    Placeholder::make('msg')
                                        ->content('الضبط ناقص: غير متصل بالمزوّد.'),
                                ];
                            }
                            [$prov, $session, $token] = $t;

                            $rows       = $prov->groupMembers($session, $token, $record->group_jid);
                            $normalized = static::normalizeMembers(is_array($rows) ? $rows : []);

                            $existing = WhatsGroupMember::where('entity_id', $record->entity_id)
                                ->where('group_id', $record->id)
                                ->pluck('member_jid')
                                ->all();

                            $opts = [];
                            foreach ($normalized as $m) {
                                $jid = (string)($m['jid'] ?? '');
                                if ($jid === '' || in_array($jid, $existing, true)) {
                                    continue;
                                }
                                $label      = (string) $m['label'];
                                $opts[$jid] = $label;
                            }

                            if (!$opts) {
                                return [
                                    Placeholder::make('msg')
                                        ->content('لا يوجد أعضاء جدد لإضافتهم.'),
                                ];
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
                            return [
                                Placeholder::make('err')
                                    ->content('تعذّر جلب الأعضاء: ' . $e->getMessage()),
                            ];
                        }
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        try {
                            $sel = (array)($data['selected_members'] ?? []);
                            if (!$sel) {
                                Notification::make()->title('لم تُحدِّد أعضاء')->warning()->send();
                                return;
                            }

                            if (!Schema::hasTable((new WhatsGroupMember)->getTable())) {
                                Notification::make()->title('جدول الأعضاء غير موجود')->danger()->send();
                                return;
                            }

                            $t = static::providerTriple();
                            if (!$t) {
                                Notification::make()->title('الضبط ناقص')->warning()->send();
                                return;
                            }
                            [$prov, $session, $token] = $t;

                            $rows       = $prov->groupMembers($session, $token, $record->group_jid);
                            $normalized = static::normalizeMembers(is_array($rows) ? $rows : []);
                            $labels     = [];
                            foreach ($normalized as $m) {
                                $j = (string)($m['jid'] ?? '');
                                if ($j === '') {
                                    continue;
                                }
                                $labels[$j] = (string) $m['label'];
                            }

                            $added = 0;
                            foreach ($sel as $mjid) {
                                $mjid = (string) $mjid;
                                if ($mjid === '') {
                                    continue;
                                }

                                $idc   = static::cleanJid($mjid);
                                $label = trim((string)($labels[$mjid] ?? ''));

                                $member = WhatsGroupMember::firstOrNew([
                                    'entity_id'  => $record->entity_id,
                                    'group_id'   => $record->id,
                                    'member_jid' => $mjid,
                                ]);

                                $member->member_id_clean = $idc;
                                $member->member_name     = $label !== '' ? $label : $idc;
                                $member->active          = true;
                                $member->save();
                                $added++;
                            }

                            Notification::make()
                                ->title('تمت الإضافة')
                                ->success()
                                ->body("تمت إضافة {$added} عضو.")
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('فشل الإضافة')->danger()->body($e->getMessage())->send();
                        }
                    }),

                // ✅ زر "إدارة الأعضاء" من قاعدة البيانات فقط
                Tables\Actions\Action::make('manage_members')
                    ->label('إدارة الأعضاء')
                    ->icon('heroicon-o-users')
                    ->modalHeading('إدارة أعضاء المجموعة (من قاعدة البيانات)')
                    ->modalWidth('3xl')
                    ->modalSubmitActionLabel('تنفيذ الإجراء على الأعضاء المحددين')
                    ->modalCancelActionLabel('إغلاق')
                    ->form(function (WhatsGroupLink $record) {
                        if (!Schema::hasTable((new WhatsGroupMember)->getTable())) {
                            return [
                                Placeholder::make('msg')
                                    ->content('جدول الأعضاء غير موجود في قاعدة البيانات.'),
                            ];
                        }

                        $members = WhatsGroupMember::where('entity_id', $record->entity_id)
                            ->where('group_id', $record->id)
                            ->orderBy('member_name')
                            ->get();

                        if ($members->isEmpty()) {
                            return [
                                Placeholder::make('msg')
                                    ->content('لا يوجد أعضاء مسجلون لهذه المجموعة في القاعدة.'),
                            ];
                        }

                        $options = [];
                        foreach ($members as $m) {
                            $labelBase = trim($m->member_name ?: $m->member_id_clean ?: $m->member_jid);
                            $status    = $m->active ? 'مفعّل' : 'معطّل';
                            $options[(string) $m->id] = $labelBase . ' (' . $m->member_id_clean . ' - ' . $status . ')';
                        }

                        return [
                            CheckboxList::make('members_to_handle')
                                ->label('اختر الأعضاء المراد التعامل معهم')
                                ->options($options)
                                ->searchable()
                                ->bulkToggleable()
                                ->columns(2),

                            Forms\Components\Radio::make('members_action')
                                ->label('نوع الإجراء')
                                ->options([
                                    'deactivate' => 'تعطيل الأعضاء المحددين (إلغاء التفعيل فقط)',
                                    'delete'     => 'حذف الأعضاء المحددين نهائيًا من القاعدة',
                                ])
                                ->default('deactivate')
                                ->inline()
                                ->required(),
                        ];
                    })
                    ->action(function (WhatsGroupLink $record, array $data) {
                        $ids = array_filter((array)($data['members_to_handle'] ?? []));
                        if (empty($ids)) {
                            Notification::make()
                                ->title('لم تُحدّد أي عضو')
                                ->warning()
                                ->send();
                            return;
                        }

                        if (!Schema::hasTable((new WhatsGroupMember)->getTable())) {
                            Notification::make()
                                ->title('جدول الأعضاء غير موجود')
                                ->danger()
                                ->send();
                            return;
                        }

                        $mode = $data['members_action'] ?? 'deactivate';

                        if ($mode === 'deactivate') {
                            $affected = WhatsGroupMember::where('entity_id', $record->entity_id)
                                ->where('group_id', $record->id)
                                ->whereIn('id', $ids)
                                ->update(['active' => false]);

                            Notification::make()
                                ->title('تم تعطيل الأعضاء')
                                ->success()
                                ->body("تم تعطيل {$affected} عضو في هذه المجموعة.")
                                ->send();
                        } else {
                            $deleted = WhatsGroupMember::where('entity_id', $record->entity_id)
                                ->where('group_id', $record->id)
                                ->whereIn('id', $ids)
                                ->delete();

                            Notification::make()
                                ->title('تم حذف الأعضاء')
                                ->success()
                                ->body("تم حذف {$deleted} عضو من قاعدة البيانات لهذه المجموعة.")
                                ->send();
                        }
                    }),

                /** ==== حذف فردي مع فحص الربط وحذف الأعضاء تباعًا ==== */
                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحذف')
                    ->modalSubheading('سيتم حذف السجل من النظام فقط.')
                    ->successNotificationTitle('تم الحذف')
                    ->action(function (WhatsGroupLink $record) {
                        try {
                            $blocked = static::blockingRefsCount($record);
                            if ($blocked > 0) {
                                Notification::make()
                                    ->title('لا يمكن حذف المجموعة')
                                    ->danger()
                                    ->body("هذه المجموعة مستخدمة في إعدادات الجهات/الأهداف بعدد {$blocked} سجل. يرجى حذف بيانات المجموعات من إدارة الجهات أولًا، ثم أعد المحاولة.")
                                    ->send();
                                return;
                            }

                            $res = static::deleteGroupCascade($record);
                            Notification::make()
                                ->title('تم الحذف')
                                ->success()
                                ->body("حُذفت المجموعة مع {$res['deleted_members']} عضو.")
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('فشل الحذف')->danger()->body($e->getMessage())->send();
                        }
                    }),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('delete_selected')
                        ->label('حذف المحدد')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $deletedGroups       = 0;
                            $deletedMembersTotal = 0;
                            $blockedList         = [];

                            foreach ($records as $record) {
                                try {
                                    /** @var WhatsGroupLink $record */
                                    $blocked = static::blockingRefsCount($record);
                                    if ($blocked > 0) {
                                        $label = $record->display_name ?: ($record->group_name ?: $record->group_jid);
                                        $blockedList[] = "{$label} ({$blocked})";
                                        continue;
                                    }

                                    $res = static::deleteGroupCascade($record);
                                    $deletedGroups++;
                                    $deletedMembersTotal += (int) ($res['deleted_members'] ?? 0);
                                } catch (\Throwable $e) {
                                    static::safeLog('error', 'bulk delete one failed', [
                                        'error' => $e->getMessage(),
                                        'id'    => $record->id ?? null,
                                    ]);
                                }
                            }

                            $msg = "تم حذف {$deletedGroups} مجموعة، مع حذف {$deletedMembersTotal} عضو.";
                            if (!empty($blockedList)) {
                                $msg .= " لم تُحذف المجموعات التالية لوجود ربط بإدارة الجهات: " . implode('، ', $blockedList) . ".";
                            }

                            Notification::make()->title('نتيجة العملية')->success()->body($msg)->send();
                        }),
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
