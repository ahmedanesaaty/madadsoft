<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Accounts\Entity; // عدّل المسار إذا لزم

class SmsMessage extends Model
{
    protected $table = 'sms_messages';

    protected $fillable = [
        'entity_id',
        'sender_number',
        'original_message',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // علاقة التملّك (مطابقة لاسم العلاقة في الريسورس)
    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
