<?php

namespace App\Listeners;

use App\Events\TransactionPosted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Accounts\Account;
use App\Models\Account as UserAccount;
use App\Notifications\TransactionCreatedNotification;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

class SendPostedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TransactionPosted $event): void
    {
        //
        $ledgers = $event->transaction->ledgers;
        // dd( $ledgers);
        foreach ($ledgers as $ledger) {
            $post_account = $ledger->postAccount;

            if (in_array($post_account->account_type, [Account::PAYABLE, Account::RECEIVABLE])) {
                if ($post_account->mobile) {
                    $user = UserAccount::where('phone', $post_account->mobile)->first();

                    if ($user) {
                        //$user->notify(new TransactionCreatedNotification($event->transaction));
                        $type = trans('mada.docTypes.doc' . $event->transaction->doc_type);
                        $user->notify(
                            Notification::make()
                                ->title("{$type} من {$event->transaction->entity->name}")
                                ->body($event->transaction->narration)
                                ->actions([
                                    Action::make('view')
                                        ->button(),
                                    Action::make('undo')
                                        ->color('gray'),
                                ])
                                ->toDatabase()
                        );
                    }
                    //dd( $user,$post_account);
                }
            }
        }
        // Send the notification to the user
    }
}
