<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as Eloquent;
use App\Traits\EntityScopeTrait;
class BaseEntityModel extends Eloquent
{
    use EntityScopeTrait;
}
