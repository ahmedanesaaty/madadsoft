<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use App\Traits\EntityScopeTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Accounts\Entity;

class Role extends SpatieRole
{
    //
  use EntityScopeTrait;
  public function entity(): BelongsTo{
    return $this->belongsTo(Entity::class);
}
}
