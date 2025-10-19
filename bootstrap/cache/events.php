<?php return array (
  'Illuminate\\Foundation\\Support\\Providers\\EventServiceProvider' => 
  array (
    'Filament\\Events\\Auth\\Registered' => 
    array (
      0 => 'App\\Listeners\\AddUserDataAfterRegistration@handle',
    ),
    'App\\Events\\SendOTP' => 
    array (
      0 => 'App\\Listeners\\SendOtpListener@handle',
    ),
    'App\\Events\\TransactionPosted' => 
    array (
      0 => 'App\\Listeners\\SendPostedNotification@handle',
    ),
    'Illuminate\\Auth\\Events\\Login' => 
    array (
      0 => 'App\\Listeners\\SwitchDefaultTenant@handle',
    ),
    'Filament\\Events\\TenantSet' => 
    array (
      0 => 'App\\Listeners\\SwitchTeam@handle',
    ),
  ),
);