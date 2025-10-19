<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\CompanySegregatingTrait;

class District extends BaseModel
{
    use CompanySegregatingTrait;
    public static int $user_Type=2;
    public $timestamps = false;
    protected $fillable = ['name','discription','city_id'];
    public function city(): BelongsTo{
        return $this->belongsTo(City::class);
    }
}
