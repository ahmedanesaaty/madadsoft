<?php
namespace App\Models\Accounts;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use IFRS\Models\Category as IfCategory;
use App\Traits\CompanySegregatingTrait;
use App\Traits\Owner\OwnerIdTrait;
use App\Traits\EntityScopeTrait;

class Category extends IfCategory
{
    // use CompanySegregatingTrait;
    use EntityScopeTrait;
    protected $fillable = [
        'name',
        'category_type',
        'entity_id',
        'debit_limit',
        'is_debit_limited',

    ];
}
