<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\Bed;
use App\Models\Tenant;
use Livewire\Component;
use Livewire\WithFileUploads;

class TenantRegistration extends Component
{
    use WithFileUploads;

    public $room;
    public $availableBeds = [];
    
    public $tenant_type = 'cash_student';
    public $full_name;
    public $email;
    public $phone;
    public $student_number;
    public $id_number;
    public $funder;
    public $merchant_name;
    public $lease_start;
    public $lease_end;
    public $registration_fee = 0;
    public $monthly_rent;
    public $selected_bed_id;
    public $bank_statement;
    public $contract;

    protected function rules()
    {
        $rules = [
            'tenant_type' => 'required|in:cash_student,nsfas,residential',
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'lease_start' => 'required|date',
            'lease_end' => 'required|date|after:lease_start',
            'monthly_rent' => 'required|numeric|min:0',
            'selected_bed_id' => 'required|exists:beds,id',
        ];

        if ($this->tenant_type === 'cash_student') {
            $rules['student_number'] = 'required|string|max:50';
            $rules['registration_fee'] = 'required|numeric|min:0';
        }

        if ($this->tenant_type === 'nsfas') {
            $rules['student_number'] = 'required|string|max:50';
            $rules['funder'] = 'required|string|max:255';
            $rules['merchant_name'] = 'required|string|max:255';
        }

        if ($this->tenant_type === 'residential') {
            $rules['id_number'] = 'required|string|max:50';
            $rules['bank_statement'] = 'required|file|mimes:pdf|max:2048';
            $rules['contract'] = 'required|file|mimes:pdf|max:2048';
        }

        return $rules;
    }

    public function mount($roomId)
    {
        $this->room = Room::with('beds')->findOrFail($roomId);
        $this->availableBeds = $this->room->beds()->where('is_occupied', false)->get();
        $this->monthly_rent = $this->room->price_per_month;

        if ($this->availableBeds->isEmpty()) {
            session()->flash('error', 'No available beds in this room.');
            return redirect()->route('rooms.index');
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'room_id' => $this->room->id,
            'bed_id' => $this->selected_bed_id,
            'tenant_type' => $this->tenant_type,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'lease_start' => $this->lease_start,
            'lease_end' => $this->lease_end,
            'monthly_rent' => $this->monthly_rent,
            'status' => 'active',
        ];

        if ($this->tenant_type === 'cash_student') {
            $data['student_number'] = $this->student_number;
            $data['registration_fee'] = $this->registration_fee;
        }

        if ($this->tenant_type === 'nsfas') {
            $data['student_number'] = $this->student_number;
            $data['funder'] = $this->funder;
            $data['merchant_name'] = $this->merchant_name;
        }

        if ($this->tenant_type === 'residential') {
            $data['id_number'] = $this->id_number;
            $data['bank_statement_path'] = $this->bank_statement->store('bank_statements', 'public');
            $data['contract_path'] = $this->contract->store('contracts', 'public');
        }

        Tenant::create($data);

        session()->flash('message', 'Tenant registered successfully!');
        return redirect()->route('rooms.index');
    }

    public function render()
    {
        return view('livewire.tenant-registration');
    }
}