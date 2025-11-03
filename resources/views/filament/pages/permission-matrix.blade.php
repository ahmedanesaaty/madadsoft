<x-filament::page>
    <x-filament::section>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="font-semibold">
                        <th class="px-2 py-1 text-left">System</th>
                        <th class="px-2 py-1 text-left">Permission</th>
                        <th class="px-2 py-1 text-left">Tier</th>
                        <th class="px-2 py-1 text-left">Licensed?</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->rows as $r)
                        <tr>
                            <td class="px-2 py-1">{{ strtoupper($r['system']) }}</td>
                            <td class="px-2 py-1">{{ $r['permission'] }}</td>
                            <td class="px-2 py-1">{{ $r['tier'] }}</td>
                            <td class="px-2 py-1">
                                @if($r['licensed'])
                                    <span class="text-green-600">active</span>
                                @else
                                    <span class="text-red-600">inactive</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament::page>
