<?php

namespace App\Livewire\Admin\Merchant;

use App\Models\ReceiptType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
class AddCredit extends Component
{
    use AuthorizesRequests;

    public $merchant;

    public $showModal = false;
    public $amount;
    public $link;
    public $reference_code;
    public $description;
    public $receipt_type;
    public $receipt_types;

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'link' => 'nullable|url|max:255',
        'reference_code' => 'nullable|string|max:255',
        'description' => 'required|string|max:255',
        'receipt_type' => 'required|numeric|exists:receipt_types,id'
    ];

    public function mount() {
        $this->receipt_types = ReceiptType::all();
    }

    public function openCreditModal() {
        $this->showModal = true;
    }

    public function addCredit() {

        $this->authorize('update', $this->merchant);

        $this->validate();

        DB::beginTransaction();
        try {
            $now = Carbon::now();

            DB::table('credits')->insert([
                'description' => $this->description,
                'link' => $this->link,
                'reference_code' => $this->reference_code,
                'amount' => $this->amount,
                'receipt_type_id' => $this->receipt_type,
                'merchant_id' => $this->merchant->id,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            DB::table('merchants')->where('id', '=', $this->merchant->id)->update([
                'credit' => $this->merchant->credit + $this->amount,
                'updated_at' => $now
            ]);

            DB::commit();

        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();
            $this->dispatch('toastr:error', [
                'message' => $ex->getMessage()
            ]);
            return;
        }

        $this->showModal = false;

        $this->amount = null;
        $this->link = null;
        $this->reference_code = null;
        $this->description = null;
        $this->receipt_type = null;

        $this->dispatch('toastr:success', [
            'message' => 'Credit added'
        ]);
        $this->dispatch('refreshMerchant');
    }

    public function render()
    {
        return view('livewire.admin.merchant.add-credit');
    }
}
