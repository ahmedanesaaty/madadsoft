<?php use Carbon\Carbon;?>
<div>

 <div class=" min-w-full grid gap-8 columns-3  grid-flow-col ">
                   <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900">{{$this->info->Account}} :</strong>{{$this->info->Currency}} </div>
                

                    <div class="py-3.5  "> <strong class="font-semibold px-2 text-gray-900"> من {{Carbon::parse($this->from_date)->toFormattedDateString()}}</strong><strong class="font-semibold px-2 text-gray-900">الى{{Carbon::parse($this->to_date)->toFormattedDateString()}}</strong> </div>
            
                

                    <div class="py-3.5  w-64"> <strong class="font-semibold px-2 text-gray-900"> رصيد افتتاحي :</strong>{{ $this->balance }} </div>

                
 </div>

<div>
{{ $this->table }}
</div>
</div>