<?php
namespace App\Filament\Resources;
use App\Filament\Resources\RoleResource\Pages;
use App\Services\FeatureGate;
use Filament\Resources\Resource;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Filament\Forms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;
use Filament\Tables;
use Filament\Tables\Table;
class RoleResource extends Resource
{
    protected static ?string $model = Role::class;
    protected static ?string $navigationGroup = 'إدارة النظام';
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'الأدوار والصلاحيات';
    protected static ?string $modelLabel = 'دور';
    protected static ?string $pluralModelLabel = 'الأدوار';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        $user =Auth::user();
        $companyId = (int) ($user->company_id ?? 0);
        $perms = Permission::query()->orderBy('name')->get()->groupBy(fn($p)=> Str::before($p->name,'.'));
        $schema = [
            Forms\Components\TextInput::make('name')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('guard_name')->default('web')->required(),
        ];
        foreach ($perms as $systemKey => $group) {
            $licensed = FeatureGate::licensed($companyId, $systemKey);
            $schema[] = Forms\Components\Fieldset::make(strtoupper($systemKey))
                ->schema($group->map(function($p) use ($licensed){
                    $isPro = Str::contains($p->name, ['ifrs','pro','admin','consolidated','multi']);
                    return Forms\Components\Toggle::make("permissions.{$p->name}")
                        ->label(Str::after($p->name,'.'))
                        ->disabled($isPro && !$licensed)
                        ->helperText($isPro && !$licensed ? 'يتطلب ترخيصًا مفعّلًا' : null);
                })->values()->all())
                ->columns(3);
        }
        return $form->schema($schema)->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('guard_name')->sortable(),
            Tables\Columns\TextColumn::make('permissions_count')->counts('permissions')->label('Permissions'),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
