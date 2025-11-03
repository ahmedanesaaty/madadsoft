<?php

namespace App\Filament\Tenants;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class CreateTeam extends RegisterTenant
{
    public static function registerNavigationItems()
    {
        return [];
    }

    public static function getCluster() {}

    public static function getLabel(): string
    {
        return 'استثمارك هنا';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('avatar')
                    ->alignCenter()
                    ->avatar()
                    ->collection('avatar')
                    ->label('شعار الشركة'),

                TextInput::make('name')
                    ->label('اسم الشركة')
                    ->required()
                    ->maxLength(255)
                    ->unique('ifrs_entities', 'name')
                    ->validationMessages([
                        'unique' => 'اسم الشركة موجود مسبقاً. يرجى اختيار اسم آخر.',
                        'required' => 'اسم الشركة مطلوب.',
                    ])
                    ->default(
                        auth('accounts')->user()->teams()->count() > 0
                            ? null
                            : auth('accounts')->user()->name
                    ),
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $newTeam = app(\App\Filament\Tenants\Actions\CreateTeam::class)
            ->create(
                auth(filament()->getPlugin('filament-saas-panel')->authGuard)->user(),
                // احصر البيانات لتفادي تمرير أي حقول حساسة كـ id/created_at
                Arr::only($data, ['name', 'currency_id', 'parent_id', 'year_start', 'multi_currency', 'locale'])
            );

        // حفظ الشعار بعد الإنشاء بدون التأثير على أي حقول أخرى
        if (!empty($data['avatar'])) {
            $newTeam->syncFromMediaLibraryRequest($data['avatar'])->toMediaCollection('avatar');
        }

        return $newTeam;
    }
}
