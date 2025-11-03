<?php

namespace App\Traits;
use Filament\Actions\Action;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
trait SearchTransferHeader
{
    //
    protected function getHeaderActions(): array
    {

       // dd(static::getResource()::getModel());
        return [
            // Actions\CreateAction::make(),
            Action::make('searchTransfer')
            ->label(__('transfer.out.search'))
           //  ->modalContentFooter(view('transfer_table'))
             ->modalContent(fn (): View => view(
                'transfer_table',
                ['isExport' =>self::$resource::$isExport],
            ))
    ->stickyModalHeader()
    ->modalHeading(__('transfer.out.findTranser'))
  //  ->slideOver()
 //   ->modalWidth('2xl')
    ->modalWidth('7xl')
    ->modalSubmitAction(false)
    ->modalCancelAction(false)
    ->authorize(fn () => Gate::allows('create',static::getResource()::getModel()) )
            
        ];
    }
}
