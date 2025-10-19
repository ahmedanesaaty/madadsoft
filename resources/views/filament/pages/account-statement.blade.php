<x-filament-panels::page>

    <x-filament-tables::table class="-mx-4 mt-10 ring-1 ring-gray-300 sm:-mx-6 md:mx-0 md:rounded-lg">
        <x-slot name="header">
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 ">ID</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >Name</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >Value</x-filament-tables::header-cell>
        </x-slot>

        @foreach($this->getTableRecords() as $record)
            <x-filament-tables::row>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $record['id'] }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record['name'] }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record['value'] }}</x-filament-tables::cell>
            </x-filament-tables::row>
        @endforeach
    </x-filament-tables::table>

</x-filament-panels::page>
