<x-filament-tables::table class="mx-10 mt-10 ring-1 ring-gray-300 sm:-mx-6 md:mx-0 md:rounded-lg">
        <x-slot name="header">
        <div class="sm:flex-auto">
                  <h1 class="text-xl font-semibold text-gray-900">{{$this->info->Account}}</h1>
                </div>
                <div class=" min-w-full grid gap-8 columns-3  grid-flow-col ">
                <div class=" p-5 my-4 justify-between">
                   <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900">العملة</strong>{{$this->info->Currency}} </div>
                    <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900">الفرع</strong>{{$this->info->Entity}}</div>
                </div>
                <div class=" p-5 my-4">

                <div class="py-3.5  "> <strong class="font-semibold px-2 text-gray-900">من تاريخ :</strong>{{$this->info->Period['startDate']}} </div>
                <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900">إلى :</strong>{{$this->info->Period['endDate']}}</div>
            
                </div>
                <div class=" p-5 my-4">

                    <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900"> رصيد افتتاحي :</strong>{{$this->info->Balances['opening']}} </div>
                    <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900">الرصيد الحالي :</strong>{{$this->info->Balances['closing']}}</div>

                </div>
            </div>
              
            
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 ">ID</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.credit')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.debit')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 ">{{__('transaction.balance')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.transactionType')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.narration')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.transactionDate')}}</x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 " >{{__('transaction.transactionNo')}} </x-filament-tables::header-cell>
            <x-filament-tables::header-cell class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 ">{{__('transaction.reference')}}</x-filament-tables::header-cell>
           

        </x-slot>

        @foreach($this->transactions as $record)
            <x-filament-tables::row>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $record->id }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->credit }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->debit }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $record->balance }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->transactionType }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->narration }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->transactionDate }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ $record->transaction_no }}</x-filament-tables::cell>
                <x-filament-tables::cell  class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $record->reference }}</x-filament-tables::cell>
                

                

            </x-filament-tables::row>
        @endforeach
    </x-filament-tables::table>
