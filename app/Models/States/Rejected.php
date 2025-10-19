<?php
namespace App\Models\States;

class Rejected extends TransferState
{
    protected static $name ='rejected';
    public function color(): string
    {
        return 'red';
    }
   
}

?>