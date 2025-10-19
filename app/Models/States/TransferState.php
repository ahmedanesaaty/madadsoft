<?php
namespace App\Models\States;
use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;
use Spatie\ModelStates\Attributes\AllowTransition;
use Spatie\ModelStates\Attributes\RegisterState;

/**
 * @extends State<\App\Models\Booking>
 */
abstract class TransferState extends State
{
    abstract public function color(): string;
    public static function config(): StateConfig
    {
        return parent::config()
            ->default(Pending::class)
            ->allowTransition(Pending::class, Approved::class)
            ->allowTransition(Pending::class, Rejected::class)
            ->allowTransition(Approved::class, Paid::class)
            // ->allowTransition(Booked::class, Picked::class)
            // ->allowTransition(Picked::class, Returned::class)
            // ->allowTransition(Returned::class, Rated::class)
        ;
    }
   
}

?>