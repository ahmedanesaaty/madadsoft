<div>

@if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
@endif
@livewire('in-transfers',['isExport'=>$isExport])
</div>

