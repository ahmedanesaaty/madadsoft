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
// والصح أنوة كل واحد يبتعد عن الثاني حالياً بدون تواصل وكل واحد يقع أبن
// ناس بدون محاولة كسب رضاء أحد من الطرفين
// كل واحد يجلس هادئ وعاقل
// خلي الموضوغ على الأشخاص الكبار
