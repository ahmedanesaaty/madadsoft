<?php

namespace App\Livewire;
use App\Models\halls\Hall;
use Livewire\Component;

class Halldetiles extends Component
{
    public $hall;

    public function mount(Hall $hall)
    {
        $this->hall = $hall;
    }
    public function render()
    {
        return view('livewire.halldetiles');
    }
}
