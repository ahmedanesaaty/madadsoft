<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 👇 هذا هو المهم: استيراد كلاس التينانت الصحيح
use App\Models\Accounts\Entity;

class TblAccount extends Model
{
    use HasFactory;

    // اسم الجدول
    protected $table = 'tbl_accounts';

    protected $fillable = [
        'entity_id',
        'account_name',
        'note',
        'active',
    ];

    /**
     * علاقة التينانت (الكيان)
     * Filament يستخدمها لأننا حددنا:
     * protected static ?string $tenantOwnershipRelationshipName = 'entity';
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}
