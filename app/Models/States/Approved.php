<?php
namespace App\Models\States;

class Approved extends TransferState
{
    protected static $name ='approved';

    public function color(): string
    {
        return 'green';
    }
   

}

?>