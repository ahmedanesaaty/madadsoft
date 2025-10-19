<?php

namespace App\Models\recharge;

use App\Models\BaseEntityModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credential extends Model
// class Credential extends BaseEntityModel
{
    use HasFactory;
    protected $table = 'credentials';
    protected $fillable = [
        'userid',
        'username',
        'password',
        'entity_id',
        'user_type'
    ];

    // إضافة علاقة entity للتعامل مع tenant
    public function entity()
    {
        return $this->belongsTo(\App\Models\Accounts\Entity::class, 'entity_id');
    }
}
