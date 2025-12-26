<?php

namespace App\Livewire\PaymentReminders;

use Livewire\Component;
use App\Models\PaymentReminder;
use Illuminate\Support\Facades\Gate;

class Index extends Component
{
    public function mount()
    {
        Gate::authorize('send payment reminders');
    }
    
    public function render()
    {
        $reminders = PaymentReminder::with('sender')
            ->latest()
            ->paginate(10);
            
        return view('livewire.payment-reminders.index', compact('reminders'))
            ->layout('layouts.app');
    }
}