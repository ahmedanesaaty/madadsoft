<?php
namespace app\Models\States;


class Pending extends TransferState
{
    protected static $name ='pending';
    public function color(): string
    {
        return 'gray';
    }
    public function isDraft()
    {
        return $this->equals(Draft::class);
    }
   
}

?>