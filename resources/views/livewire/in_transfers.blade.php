<div>

    <div  class="py-5 justify-center my-4">
        <form wire:submit.prevent="submitForm">
            {{ $this->form }}
            
            <x-filament-actions::modals />
      
        </form>
    </div>
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
@endif

@if($this->showTable)
@livewire('SearchResultTable',['isExport'=>$isExport,'express'=>$express,'receipt_name'=>$receipt_name])
       
@endif
</div>