<?php

namespace App\Livewire\Employee\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class OrdersTable extends DataTableComponent
{
    protected $model = Order::class;


    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
        $this->setSearchPlaceholder('ID Externo');
        if (Auth::user()->cannot('viewAny', Order::class)) {
            abort(401);
        }
    }

    public function columns(): array
    {
        return [
            Column::make(trans("Id"), "id")
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('employee.orders.show', $row->id) . '" >'.$row->id . '</a>';
                })
                ->html()
                ->sortable(),
            Column::make(trans("Product"), "product.name")
                ->sortable(),
            Column::make(trans("Merchant"), "merchant.name")
                ->sortable(),
            Column::make(trans("Employee"), "employee.name")
                ->sortable(),
            Column::make(trans("External Id"), "external_id")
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

    public function filters() : array
    {
        $products = Product::query()
            ->orderBy('name', 'desc')
            ->pluck('name', 'id')
            ->all();
        $products = ['' => 'Todos'] + $products;

        $order_status = Order::STATUS_LABELS;
        $order_status = ['' => 'Todos'] + $order_status;

        $employees = User::query()
            ->whereIn('role', [User::ROLES['EMPLOYEE'], User::ROLES['MANAGER']])
            ->orderBy('name', 'desc')
            ->pluck('name', 'id')
            ->all();
        $employees = ['' => 'Todos'] + $employees;

        $merchants = Merchant::query()
            ->orderBy('name', 'desc')
            ->pluck('name', 'id')
            ->all();
        $merchants = ['' => 'Todos'] + $merchants;

        return [
            SelectFilter::make(trans('Product'))
                ->options($products)
                ->filter(function(Builder $builder, string $value) {
                    $builder->where('product.id', '=', $value);
            }),
            SelectFilter::make(trans('Status'))
                ->options($order_status)
                ->filter(function(Builder $builder, string $value) {
                    $builder->where('status', '=', $value);
                }),
            SelectFilter::make(trans('Employee'))
                ->options($employees)
                ->filter(function(Builder $builder, string $value) {
                    $builder->where('employee_id', '=', $value);
                }),
            SelectFilter::make(trans('Merchant'))
                ->options($merchants)
                ->filter(function(Builder $builder, string $value) {
                    $builder->where('merchant_id', '=', $value);
                })
        ];

    }

}
