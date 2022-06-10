<?php

namespace App\Http\Livewire\Employee\Tables;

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
        return [
            SelectFilter::make(trans('Product'))
                ->options(
                        Product::query()
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn($product) => $product->name)
                        ->toArray()
                )->filter(function(Builder $builder, string $value) {
                    if (!empty($value))
                    $builder->where('products.id', '=', $value);
            }),
            SelectFilter::make(trans('Status'))
                ->options(
                    array_merge(['' => 'Todos'],
                    Order::STATUS_LABELS)
                )->filter(function(Builder $builder, string $value) {
                    $builder->where('status', '=', $value);
                }),
            SelectFilter::make(trans('Employee'))
                ->options(
                    User::query()
                        ->whereIn('role', [User::ROLES['EMPLOYEE'], User::ROLES['MANAGER']])
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn($user) => $user->name)
                        ->toArray()
                )->filter(function(Builder $builder, string $value) {
                    $builder->where('employee_id', '=', $value);
                }),
            SelectFilter::make(trans('Merchant'))
                ->options(
                    Merchant::query()
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn($merchant) => $merchant->name)
                        ->toArray()
                )->filter(function(Builder $builder, string $value) {
                    $builder->where('merchant_id', '=', $value);
                })
        ];

    }

}
