<?php

namespace App\Filament\App\Resources\ExpressionAliasResource\Pages;

use App\Filament\App\Resources\ExpressionAliasResource;
use App\Models\ExpressionAlias;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Validation\ValidationException;

class ManageExpressionAliases extends ManageRecords
{
    protected static string $resource = ExpressionAliasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة اسم بديل')
                ->modalHeading('إضافة اسم بديل')
                ->modalWidth('sm')
                ->slideOver(false)
                ->mutateFormDataUsing(function (array $data): array {
                    $tenant  = Filament::getTenant();
                    $entityId = $tenant?->id;

                    if (! $entityId) {
                        throw ValidationException::withMessages([
                            'kind' => 'تعذر تحديد الكيان الحالي. أعد فتح الصفحة أو اختر الشركة.',
                        ]);
                    }

                    // منع التكرار داخل نفس (entity_id + kind + original)
                    $exists = ExpressionAlias::query()
                        ->where('entity_id', $entityId)
                        ->where('kind', (string) $data['kind'])
                        ->where('original', (string) $data['original'])
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            'original' => 'هذا الاسم الأصلي موجود مسبقًا لنفس النوع.',
                        ]);
                    }

                    $data['entity_id'] = $entityId;
                    return $data;
                })
                ->using(fn (array $data) => ExpressionAlias::create($data))
                ->successNotificationTitle('تم الحفظ بنجاح'),
        ];
    }
}
