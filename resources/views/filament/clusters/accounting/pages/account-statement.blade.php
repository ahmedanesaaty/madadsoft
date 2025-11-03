<x-filament-panels::page>
@if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
@endif

<form wire:submit.prevent="submitForm">
         {{ $this->form }}
       
    </form>
@if($showTable)

<div  class="py-5 justify-center my-4">

@if($account && $is_detail)
@livewire('TransactionTable',['account'=>$account,'from_date'=>$from_date,'to_date'=>$to_date,'currency'=>$currency,'entity'=>$entity])

@else
@livewire('AccountBalancesTable',['account'=>$account,'from_date'=>$from_date,'to_date'=>$to_date,'currency'=>$currency,'entity'=>$entity])

@endif

</div>   
@endif



</x-filament-panels::page>