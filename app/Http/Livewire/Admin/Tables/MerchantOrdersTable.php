<?php

namespace App\Http\Livewire\Admin\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;

class MerchantOrdersTable extends DataTableComponent
{
    protected $model = Order::class;

    public $merchant_id;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Client Name", "client_name")
                ->searchable()
                ->sortable(),
            Column::make("Client Email", "client_email")
                ->searchable()
                ->sortable(),
            Column::make("Product", "product.name")
                ->searchable()
                ->sortable(),
            Column::make("User Id", "service_user_id")
                ->searchable()
                ->sortable(),
            Column::make("Status", "status")
                ->sortable()
                ->format(function($value, $row, Column $column) {
                    return Order::STATUS_LABELS[$value];
                }),
            Column::make("Created at", "created_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return Order::query()
            ->where('orders.merchant_id', '=', $this->merchant_id);
    }
}
