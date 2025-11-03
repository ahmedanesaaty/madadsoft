<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Filament\Events\Auth\Registered;
use BezhanSalleh\FilamentShield\Support\Utils;
use BezhanSalleh\FilamentShield\FilamentShield;

use App\Models\SpatieModels\Role;
class AddUserDataAfterRegistration
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        //
        $user = $event->getUser();

        $user->update([
            'type' => 'admin',
        ]);
        // setPermissionsTeamId($user->current_team_id);
        // $role= FilamentShield::createRole(tenantId: $user->current_team_id);
        // // $role= Role::findOrCreate( Utils::getSuperAdminName());
        //  // $user->roles()->attach($role->id,['entity_id' =>$user->current_team_id]);
        //   $user->assignRole($role);
        // Log::info("User additional data added for user ID: {$user->id}");
    }
}
