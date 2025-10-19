<?php

namespace App\Models\Whatsapp;

use Illuminate\Database\Eloquent\Model;

class WhatsSession extends Model
{
    protected $table = 'whats_sessions';

    // نسمح بالتعبئة للحقول الأربع
    protected $fillable = [
        'entity_id',
        'person_name',
        'session_name',
        'is_connected',
    ];

    protected $casts = [
        'is_connected' => 'boolean',
    ];

    // timestamps مفعّلة تلقائيًا لتوافق الميجريشن (created_at/updated_at)
}
