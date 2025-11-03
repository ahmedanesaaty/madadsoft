<?php

namespace App\Traits;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\ActionGroup;

trait TransactionTable
{
    //
    protected static function doc_type($type)
    {
        if($type >10)
        return ' ';
      $types = config('mada.doc_types'); // Assume you have roles defined in your config
      return trans('mada.docTypes.'.$types[$type]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('account.name')
                    ->label(__("transaction.mainAccount"))
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency.name')
                    // ->numeric()
                    ->label(__("transaction.currency"))
                    ->sortable(),
                    Tables\Columns\TextColumn::make('amount')
                    ->label(__("transaction.amount"))
                    ,
                // Tables\Columns\TextColumn::make('exchange_rate_id')
                //     ->numeric()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('owner.name')->label(__("transfer.in.user"))
                ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('doc_id')
                ->label(__("transfer.in.doc"))
                ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('transaction_date')
                    ->date()
                    ->label(__("transaction.transactionDate"))
                    ->sortable(),
                    Tables\Columns\TextColumn::make('doc_type')
                    ->formatStateUsing(fn (string $state): string =>self::doc_type($state))
                    ->label(__("transaction.docType"))
                    ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('reference')
                //     ->searchable(),
                // Tables\Columns\TextColumn::make('transaction_no')
                //     ->searchable(),
                Tables\Columns\TextColumn::make('entity.name')
                ->label(__("transfer.in.entity")),
                // Tables\Columns\TextColumn::make('transaction_type')
                // ->label(__("transaction.transactionType")),
                Tables\Columns\TextColumn::make('narration')
                ->label(__("transaction.narration"))
                    ->searchable(),
                // Tables\Columns\IconColumn::make('credited')
                //     ->boolean(),
                    Tables\Columns\IconColumn::make('is_posted')
                    ->label(__("transaction.isPosted"))

                    ->boolean(),
                // Tables\Columns\TextColumn::make('destroyed_at')
                //     ->dateTime()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('deleted_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('main_account_amount')
                //     ->numeric()
                //     ->sortable(),
                // Tables\Columns\IconColumn::make('compound')
                //     ->boolean(),
                // Tables\Columns\TextColumn::make('attachment_id')
                //     ->numeric()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('attachment_type')
                //     ->searchable(),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at','desc')

            ->actions([
                Tables\Actions\Action::make('post')
             //  ->authorize(fn ($record) => auth()->user()->can(self::POST_POLICY, $record))
            //    ->authorize('post')
                //ledger_post_cash::purchase

                ->label(__("transaction.post"))

    ->action(fn ($record) => $record->post())
    ->requiresConfirmation()
    ->visible(fn ($record) => $record->is_posted===false),
                ActionGroup::make([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->disabled(fn ($record) => $record->is_posted===true),

        ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPermissionPrefixes(): array
    {
        return [
           'view_any',
            'view',
            'show_other',
            'create',
            'update',
            'update_other',

           // 'restore_any',
           // 'replicate',
        //    'reorder',
            'delete',
            'delete_other',

            // 'restore',
          // 'force_delete_any',
            'post',
             'post_other'
        ];
    }

}
