<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;
    protected $fillable = ['company_id','system_id','status','valid_until','meta'];
    protected $casts = ['valid_until'=>'date', 'meta'=>'array'];
    public function system() { return $this->belongsTo(System::class); }
    public function company() { return $this->belongsTo(Company::class, 'company_id'); }
    public function isActive(): bool
    {
        if ($this->status !== 'active') return false;
        return is_null($this->valid_until) || $this->valid_until->isFuture();
    }
}
