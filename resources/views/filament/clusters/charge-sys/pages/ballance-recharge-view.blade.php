<?php
use Illuminate\Support\Facades\Session;
?>
<x-filament-panels::page>
    {{-- <ul>
        <button style="margin: 5px" wire:click="get_userid(1)">شمال</button>
        <button style="margin: 5px" wire:click="get_userid(2)">جنوب</button>
    </ul> --}}

    @php
        $user_type = Session::get('user_type');
    @endphp
    @livewireStyles

    {{-- @livewire('RechargeBallance') --}}
     {{-- [
        'userid' => $userid,
    ]) --}}

    @livewire('RechargeBallance', [
        'user_type' => $user_type,
    ])
    {{-- @livewire('RechargeBallance', [
        'userid' => $userid,
    ]) --}}

    @livewireScripts
</x-filament-panels::page>
