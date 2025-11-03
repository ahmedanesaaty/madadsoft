<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_id',
        'branch_limit',
        'user_limit',
    ];

    public function company()
    {
      return $this->BelongsTo(Company::class);    
    }

}
