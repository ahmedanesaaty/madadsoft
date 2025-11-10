<?php

namespace App\Filament\Tenants;

use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

final class CreateTeam extends RegisterTenant
{
    /** لا أيقونة */
    protected static ?string $navigationIcon = null;

    /** لا تُسجَّل في التنقّل */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    /** لا عناصر تنقّل */
    public static function registerNavigationItems(): array
    {
        return [];
    }

    /** لا Cluster */
    public static function getCluster(): ?string
    {
        return null;
    }

    /** مطلوبة من RegisterTenant — نعيد نصًا فارغًا */
    public static function getLabel(): string
    {
        return '';
    }

    /** إخفاء تسمية التنقّل إن حاول شيء عرضها */
    public static function getNavigationLabel(): string
    {
        return '';
    }

    /** إخفاء العنوان تمامًا */
    public function getTitle(): string
    {
        return '';
    }

    /** إخفاء مسار فتات التنقّل */
    public function getBreadcrumbs(): array
    {
        return [];
    }

    /** لا حقول إطلاقًا (واجهة فارغة) */
    public function form(Form $form): Form
    {
        return $form->schema([]);
    }

    /** لا أزرار ولا إجراءات */
    protected function getHeaderActions(): array
    {
        return [];
    }

    /** منع الوصول حتى لو تم تسجيل الراوت من الإضافة */
    public static function canAccess(): bool
    {
        return false; // يعطي 403
    }

    /** نُبقي المعالج موجودًا (لن يُستدعى مع canAccess=false) */
    protected function handleRegistration(array $data): Model
    {
        // لو أردت إبقاء الإنشاء التشغيلي بصمت، اتركه كما هو:
        $newTeam = app(\App\Filament\Tenants\Actions\CreateTeam::class)->create(
            auth(filament()->getPlugin('filament-saas-panel')->authGuard)->user(),
            Arr::only($data, ['name', 'currency_id', 'parent_id', 'year_start', 'multi_currency', 'locale'])
        );

        return $newTeam;
    }
}
