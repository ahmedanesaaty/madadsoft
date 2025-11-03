<?php
namespace app\Models\States;


class Paid extends TransferState
{
    protected static $name ='paid';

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