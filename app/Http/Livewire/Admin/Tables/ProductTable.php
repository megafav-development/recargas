<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = Product::class;

    public function configure(): void
    {
        $this->authorize('viewAny', Product::class);
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    public $product_group_id;

    protected $listeners = ['newProduct' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make(trans("Name"), "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.products.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make(trans("Created at"), "created_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return Product::query()
            ->where('products.product_group_id', '=', $this->product_group_id)
            ->select('name', 'id', 'created_at');
    }

}
