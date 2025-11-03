<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

use App\Models\BranchAdmin;
use App\Models\Branch;
use App\Models\SpatieModels\Role;

use App\Filament\Resources\UserResource\Pages;

class UserResource extends Resource
{
    protected static ?string $model = BranchAdmin::class;

    protected static ?string $navigationGroup = 'إدارة النظام';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'المستخدمين';
    protected static ?string $modelLabel = 'مستخدم';
    protected static ?string $pluralModelLabel = 'المستخدمين';
    protected static ?int $navigationSort = 5;

    /** يظهر في لوحة app فقط */
    public static function shouldRegisterNavigation(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'app';
    }

    /** اسم المجموعة في السايدبار (إدارة النظام) */
    public static function getNavigationGroup(): ?string
    {
        return 'إدارة النظام';
    }

    public static function getNavigationLabel(): string
    {
        return trans('filament-users::user.resource.label'); // "المستخدمين"
    }

    public static function getLabel(): string
    {
        return trans('filament-users::user.resource.single');
    }

    public static function getPluralLabel(): string
    {
        return trans('filament-users::user.resource.label');
    }

    /** عرض سجلات هذا المورد محصورة على كيان المستخدم الحالي */
    public static function getEloquentQuery(): Builder
    {
        $entityId = Auth::user()?->currentTeam?->id ?? Auth::user()?->entity_id;

        return parent::getEloquentQuery()
            ->when($entityId, fn ($q) => $q->where('entity_id', $entityId));
    }

    public static function form(Form $form): Form
    {
        $entityId = Auth::user()?->currentTeam?->id ?? Auth::user()?->entity_id;

        return $form->schema([
            Forms\Components\Section::make(__('filament-users::user.resource.title.resource'))
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->label(trans('filament-users::user.resource.name')),

                    TextInput::make('username')
                        ->required()
                        ->unique(ignoreRecord: true, table: (new BranchAdmin)->getTable(), column: 'username')
                        ->label('اسم المستخدم'),

                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true, table: (new BranchAdmin)->getTable(), column: 'email')
                        ->label(trans('filament-users::user.resource.email')),

                    TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->maxLength(255)
                        ->label(trans('filament-users::user.resource.password'))
                        ->dehydrateStateUsing(function ($state) {
                            return filled($state) ? Hash::make($state) : null;
                        })
                        ->dehydrated(fn ($state) => filled($state)) // لا يحدّث الباسورد إلا إذا أدخل قيمة
                        ->helperText('اتركه فارغًا عند التعديل إذا لا تريد تغييره'),

                    Toggle::make('active')
                        ->default(true)
                        ->label('نشط'),

                    TextInput::make('whatsapp_phone')
                        ->tel()
                        ->label('جوال واتساب (اختياري)'),

                    Select::make('entity_id')
                        ->options(function () {
                            $branches = Branch::pluck('name', 'id')->toArray();
                            return $branches;
                        })
                        ->default($entityId)
                        ->required()
                        ->label(__("mada.account.resource.entity")),

                    // أدوار المستخدم داخل الكيان
                    Select::make('roles')
                        ->multiple()
                        ->preload()
                        ->relationship('roles', 'name')
                        ->options(function () use ($entityId) {
                            return Role::when($entityId, fn($q) => $q->where('entity_id', $entityId))
                                ->pluck('name', 'id');
                        })
                        ->label(trans('filament-users::user.resource.roles')),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->label(trans('filament-users::user.resource.id'))
                    ->toggleable(),

                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->label(trans('filament-users::user.resource.name')),

                TextColumn::make('username')
                    ->sortable()
                    ->searchable()
                    ->label('اسم المستخدم'),

                TextColumn::make('email')
                    ->sortable()
                    ->searchable()
                    ->label(trans('filament-users::user.resource.email')),

                TextColumn::make('entity.name')
                    ->label(__("mada.account.resource.entity"))
                    ->sortable(),

                IconColumn::make('active')
                    ->boolean()
                    ->label('نشط'),

                TextColumn::make('created_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->label(trans('filament-users::user.resource.created_at')),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active')
                    ->trueLabel('نشط فقط')
                    ->falseLabel('غير نشط')
                    ->placeholder('الكل'),
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
