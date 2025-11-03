<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Traits\CompanySegregatingTrait;
use App\Traits\Owner\OwnerIdTrait;

class City extends BaseModel
{
    use CompanySegregatingTrait;
    use OwnerIdTrait;

    protected static int $user_Type=2;
    public $timestamps = false;
    protected $fillable = ['name','discription','country_id'];

    public function country(): BelongsTo{
        return $this->belongsTo(Country::class);
    }
}
