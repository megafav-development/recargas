<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Credit;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MerchantCreditTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = Credit::class;
    public $merchant_id;

    public function configure(): void
    {
        $this->authorize('viewAny', Credit::class);
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
        $this->setSearchDisabled();
        $this->setColumnSelectDisabled();
    }

    public function columns(): array
    {
        return [
            Column::make(trans("Id"), "id")
                ->sortable(),
            Column::make(trans("Amount"), "amount")
                ->sortable(),
            Column::make(trans("Reference code"), "reference_code")
                ->sortable(),
            Column::make(trans("Link"), "link")
                ->sortable(),
            Column::make(trans("Description"), "description")
                ->sortable(),
            Column::make(trans("Receipt type"), "receipt_type.label")
                ->sortable(),
            Column::make(trans("Created at"), "created_at")
                ->sortable()
        ];
    }

    public function builder(): Builder
    {
        return Credit::query()
            ->where('credits.merchant_id', '=', $this->merchant_id);
    }


}
