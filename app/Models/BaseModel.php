<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as Eloquent;
use App\Traits\Owner\OwnerIdTrait;
class BaseModel extends Eloquent
{
    use OwnerIdTrait;
}
