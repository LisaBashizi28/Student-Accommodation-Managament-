<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TenantDetails extends Component
{
    public $tenant;
    public $payments;
    public $paymentSchedule = [];
    public $totalPaid = 0;
    public $totalPending = 0;
    public $totalOverdue = 0;

    // Payment Modal Properties
    public $showPaymentModal = false;
    public $paymentMonth;
    public $paymentStartMonth;
    public $paymentStartYear;
    public $numberOfMonths = 1;
    public $paymentAmount;
    public $paymentDate;
    public $paymentMethod = 'cash';
    public $referenceNumber;
    public $paymentNotes;

    protected $rules = [
        'numberOfMonths' => 'required|integer|min:1|max:12',
        'paymentAmount' => 'required|numeric|min:0',
        'paymentDate' => 'required|date',
        'paymentMethod' => 'required|in:cash,bank_transfer,nsfas,bursary',
        'referenceNumber' => 'nullable|string|max:255',
        'paymentNotes' => 'nullable|string|max:500',
    ];

    public function mount($tenantId)
    {
        $this->tenant = Tenant::with([
            'room.floor.unit.block.site',
            'bed',
            'payments'
        ])->findOrFail($tenantId);

        $this->loadData();
    }

    public function loadData()
    {
        $this->payments = $this->tenant->payments()
            ->orderBy('payment_date', 'desc')
            ->get();

        $this->generatePaymentSchedule();
        $this->calculatePaymentSummary();
    }

    public function generatePaymentSchedule()
    {
        if (!$this->tenant->lease_start_date || !$this->tenant->lease_end_date) {
            return;
        }

        $startDate = Carbon::parse($this->tenant->lease_start_date);
        $endDate = Carbon::parse($this->tenant->lease_end_date);
        $monthlyRent = $this->tenant->monthly_rent ?? 0;
        
        $this->paymentSchedule = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $dueDate = $currentDate->copy();
            
            // Check if payment exists for this month (rent payments only)
            $payment = $this->tenant->payments()
                ->where('payment_type', 'rent')
                ->where('status', 'paid')
                ->whereYear('payment_date', $dueDate->year)
                ->whereMonth('payment_date', $dueDate->month)
                ->first();
            
            $status = 'pending';
            $amountPaid = 0;
            $paymentDate = null;
            $paymentId = null;
            
            if ($payment) {
                $amountPaid = $payment->amount;
                $paymentDate = $payment->payment_date;
                $paymentId = $payment->id;
                
                if ($amountPaid >= $monthlyRent) {
                    $status = 'paid';
                } else {
                    $status = 'partial';
                }
            } elseif ($dueDate->isPast() && $dueDate->lt(now()->startOfMonth())) {
                $status = 'overdue';
            }
            
            $this->paymentSchedule[] = [
                'month' => $dueDate->format('F Y'),
                'year' => $dueDate->year,
                'month_num' => $dueDate->month,
                'due_date' => $dueDate->format('Y-m-d'),
                'amount_due' => $monthlyRent,
                'amount_paid' => $amountPaid,
                'balance' => $monthlyRent - $amountPaid,
                'status' => $status,
                'payment_date' => $paymentDate,
                'payment_id' => $paymentId,
                'is_current_month' => $dueDate->isSameMonth(now()),
            ];
            
            $currentDate->addMonth();
        }
    }

    public function calculatePaymentSummary()
    {
        $this->totalPaid = 0;
        $this->totalPending = 0;
        $this->totalOverdue = 0;
        
        foreach ($this->paymentSchedule as $schedule) {
            $this->totalPaid += $schedule['amount_paid'];
            
            if ($schedule['status'] === 'overdue') {
                $this->totalOverdue += $schedule['balance'];
            } elseif ($schedule['status'] === 'pending' || $schedule['status'] === 'partial') {
                $this->totalPending += $schedule['balance'];
            }
        }
    }

    public function openPaymentModal($month, $year, $monthNum, $amountDue)
    {
        $this->showPaymentModal = true;
        $this->paymentMonth = $month;
        $this->paymentStartYear = $year;
        $this->paymentStartMonth = $monthNum;
        $this->numberOfMonths = 1;
        $this->paymentAmount = $amountDue;
        $this->paymentDate = now()->format('Y-m-d');
        $this->referenceNumber = null;
        $this->paymentNotes = null;
    }

    public function updatedNumberOfMonths()
    {
        // Automatically calculate total amount when number of months changes
        $monthlyRent = $this->tenant->monthly_rent ?? 0;
        $this->paymentAmount = $monthlyRent * $this->numberOfMonths;
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
        $this->reset([
            'paymentMonth', 
            'paymentStartYear', 
            'paymentStartMonth', 
            'numberOfMonths',
            'paymentAmount', 
            'paymentDate', 
            'paymentMethod', 
            'referenceNumber', 
            'paymentNotes'
        ]);
        $this->resetValidation();
    }

    public function savePayment()
    {
        $this->validate();

        DB::transaction(function () {
            $startDate = Carbon::create($this->paymentStartYear, $this->paymentStartMonth, 1);
            $monthlyRent = $this->tenant->monthly_rent ?? 0;
            
            // Create individual payment records for each month
            for ($i = 0; $i < $this->numberOfMonths; $i++) {
                $monthDate = $startDate->copy()->addMonths($i);
                
                // Check if payment already exists for this month
                $existingPayment = $this->tenant->payments()
                    ->where('payment_type', 'rent')
                    ->whereYear('payment_date', $monthDate->year)
                    ->whereMonth('payment_date', $monthDate->month)
                    ->first();
                
                if (!$existingPayment) {
                    Payment::create([
                        'tenant_id' => $this->tenant->id,
                        'amount' => $monthlyRent,
                        'payment_date' => $monthDate->format('Y-m-d'),
                        'payment_type' => 'rent',
                        'payment_method' => $this->paymentMethod,
                        'reference_number' => $this->referenceNumber . ($this->numberOfMonths > 1 ? " (Month $i+1/$this->numberOfMonths)" : ''),
                        'status' => 'paid',
                        'notes' => $this->paymentNotes . ($this->numberOfMonths > 1 ? " | Advance payment for {$this->numberOfMonths} months" : ''),
                    ]);
                }
            }
        });

        session()->flash('message', "Payment recorded successfully for {$this->numberOfMonths} month(s)!");
        
        $this->closePaymentModal();
        $this->loadData();
    }

    public function downloadDocument($type)
    {
        if ($type === 'bank_statement' && $this->tenant->bank_statement_path) {
            return Storage::disk('public')->download($this->tenant->bank_statement_path);
        }

        if ($type === 'contract' && $this->tenant->contract_path) {
            return Storage::disk('public')->download($this->tenant->contract_path);
        }

        session()->flash('error', 'Document not found.');
    }

    public function render()
    {
        return view('livewire.tenant-details', [
            'recentPayments' => $this->payments->take(5),
        ]);
    }
}