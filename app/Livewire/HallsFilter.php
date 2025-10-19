<?php

namespace App\Livewire;
use App\Models\halls\Hall;
use Livewire\Component;

class HallsFilter extends Component
{
    public $halls;
    public function mount(): void
    {
        $this->halls = Hall::with(['media'])->get();
        // $this->clinics = Clinic::with(['clinic_booking'])->get();
    }
    public $searchTerm = '';
    public $search = '';
    public $searchFields = ['name', 'address', 'city'];

    // Clinic
    public function gethallsProperty()
    {
        return Hall::query()
            ->when($this->search !== '', function ($query) {
                $query->where(function ($query) {
                    foreach ($this->searchFields as $field) {
                        $query->orWhere($field, 'like', '%' . $this->search . '%');
                    }
                });
            })
            ->latest()
            ->get();
    }

    public function updatedSearchTerm()
    {
        $this->halls = Hall::when($this->searchTerm, function ($query) {
            return $query->where('name', 'like', "%{$this->searchTerm}%")
                         ->orWhere('address', 'like', "%{$this->searchTerm}%")
                         ->orWhere('city', 'like', "%{$this->searchTerm}%");
        })->get();
    }
    public function render()
    {
        return view('livewire.halls-filter',['halls' => $this->halls]);
    }
}
