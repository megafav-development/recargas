<?php

namespace App\Http\Livewire\Admin\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MerchantOrdersTable extends DataTableComponent
{
    use AuthorizesRequests;

    protected $model = Order::class;

    public $merchant_id;

    public function configure(): void
    {
        $this->authorize('viewAny', Order::class);
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    public function columns(): array
    {
        return [
            Column::make(trans("Id"), "id")
                ->sortable(),
            Column::make(trans("Client Name"), "client_name")
                ->searchable()
                ->sortable(),
            Column::make(trans("Client Email"), "client_email")
                ->searchable()
                ->sortable(),
            Column::make(trans("Product"), "product.name")
                ->searchable()
                ->sortable(),
            Column::make(trans("User Id"), "service_user_id")
                ->searchable()
                ->sortable(),
            Column::make(trans("Status"), "status")
                ->sortable()
                ->format(function($value, $row, Column $column) {
                    return trans(Order::STATUS_LABELS[$value]);
                }),
            Column::make(trans("Created at"), "created_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return Order::query()
            ->where('orders.merchant_id', '=', $this->merchant_id);
    }
}
