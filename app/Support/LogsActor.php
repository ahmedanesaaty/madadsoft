<?php

namespace App\Support;

use Spatie\Activitylog\Models\Activity;

trait LogsActor
{
    protected function logActivity(string $description, array $extra = []): void
    {
        $user = auth('accounts')->user();

        activity() // من spatie/activitylog
            ->causedBy($user)
            ->tap(function (Activity $activity) use ($user, $extra) {
                // خزّن كيان الشركة في عمود مباشر (أفضل للأداء) + في properties
                $activity->log_name = 'app'; // اسم السجل
                $activity->entity_id = $user?->entity_id ?? $user?->currentTeam?->id; // عمود entity_id (نشوفه بالمigration أدناه)
                $activity->properties = array_merge([
                    'entity_id' => $activity->entity_id,
                    'user_id'   => $user?->id,
                    'user_name' => $user?->name,
                    'roles'     => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->toArray() : [],
                ], $extra);
            })
            ->log($description);
    }
}
