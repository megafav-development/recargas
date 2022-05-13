<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Credit;

class MerchantCreditTable extends DataTableComponent
{

    protected $model = Credit::class;
    public $merchant_id;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
        $this->setSearchDisabled();
        $this->setColumnSelectDisabled();
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Amount", "amount")
                ->sortable(),
            Column::make("Reference code", "reference_code")
                ->sortable(),
            Column::make("Link", "link")
                ->sortable(),
            Column::make("Description", "description")
                ->sortable(),
            Column::make("Receipt type", "receipt_type.label")
                ->sortable(),
            Column::make("Created at", "created_at")
                ->sortable()
        ];
    }

    public function builder(): Builder
    {
        return Credit::query()
            ->where('credits.merchant_id', '=', $this->merchant_id);
    }


}
