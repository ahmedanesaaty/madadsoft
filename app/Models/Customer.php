<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use IFRS\Traits\Segregating;
use IFRS\Interfaces\Segregatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Customer extends BaseModel implements Segregatable
{
    use Segregating;


    protected $fillable = ['name','mobile','address','active','entity_id','account_id','discription'];
    
    
    public function account(): BelongsTo{
        return $this->belongsTo(Account::class);
    }
}
