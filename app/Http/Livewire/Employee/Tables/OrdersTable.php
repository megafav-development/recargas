<?php

namespace App\Http\Livewire\Employee\Tables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Merchant;
use Auth;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class OrdersTable extends DataTableComponent
{
    protected $model = Order::class;


    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
        if (Auth::user()->cannot('viewAny')) {
            abort(401);
        }
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('employee.orders.show', $row->id) . '" >'.$row->id . '</a>';
                })
                ->html()
                ->sortable(),
            Column::make("Product", "product.name")
                ->sortable(),
            Column::make("Merchant", "merchant.name")
                ->sortable(),
            Column::make("Employee", "employee.name")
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

    public function filters() : array
    {
        return [
            SelectFilter::make('Products')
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
            SelectFilter::make('Status')
                ->options(
                    array_merge(['' => 'Todos'],
                    Order::STATUS_LABELS)
                )->filter(function(Builder $builder, string $value) {
                    $builder->where('status', '=', $value);
                }),
            SelectFilter::make('Employee')
                ->options(
                    User::query()
                        ->where('role', '=', User::ROLES['EMPLOYEE'])
                        ->orderBy('name')
                        ->get()
                        ->keyBy('id')
                        ->map(fn($user) => $user->name)
                        ->toArray()
                )->filter(function(Builder $builder, string $value) {
                    $builder->where('employee_id', '=', $value);
                }),
            SelectFilter::make('Merchant')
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
