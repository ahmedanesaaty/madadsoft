<?php

namespace App\Livewire;
use App\Models\clinics\Clinic;
use Illuminate\Support\Collection;
use Livewire\Component;

class ClinicFilterPage extends Component
{
    // public $search = '';
    // public $selectedSpecialization = '';
    // public $selectedAddress = '';

    // protected $queryString = [
    //     'search' => ['except' => ''],
    //     'selectedSpecialization' => ['except' => ''],
    //     'selectedAddress' => ['except' => '']
    // ];

    // public function getSpecializationsProperty()
    // {
    //     return Clinic::distinct()
    //         ->pluck('Specialization', 'Specialization')
    //         ->toArray();
    // }

    // public function getAddressesProperty()
    // {
    //     return Clinic::distinct()
    //         ->pluck('Address', 'Address')
    //         ->toArray();
    // }

    // public function getFilteredClinicsProperty()
    // {
    //     return Clinic::query()
    //         ->when($this->search, function ($query) {
    //             $query->where('clinic_name', 'like', '%' . $this->search . '%')
    //                 ->orWhere('doctor_name', 'like', '%' . $this->search . '%');
    //         })
    //         ->when($this->selectedSpecialization, function ($query) {
    //             $query->where('Specialization', $this->selectedSpecialization);
    //         })
    //         ->when($this->selectedAddress, function ($query) {
    //             $query->where('Address', $this->selectedAddress);
    //         })
    //         ->get();
    // }

    // public Collection $clinics;
    public $clinics;
    public function mount(): void
    {
        $this->clinics = Clinic::with(['clinic_booking'])->get();
    }
    public $searchTerm = '';
    public $search = '';
    public $searchFields = ['clinic_name', 'Address', 'Specialization'];
    // Clinic
    public function getClinicsProperty()
    {
        return Clinic::query()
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
        $this->clinics = Clinic::when($this->searchTerm, function ($query) {
            return $query->where('clinic_name', 'like', "%{$this->searchTerm}%")
                         ->orWhere('Address', 'like', "%{$this->searchTerm}%")
                         ->orWhere('Specialization', 'like', "%{$this->searchTerm}%");
        })->get();
    }
    public function render()
{
        return view('livewire.clinic-filter-page',['clinics' => $this->clinics]);
        // return view('livewire.clinicpagee',['clinics' => $this->clinics]);
    }
}
