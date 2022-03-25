<?php

namespace App\Http\Livewire;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Product;

class ProductTable extends DataTableComponent
{

    public $product_group_id;

    protected $listeners = ['newProduct' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Created at", "created_at")
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->sortable(),
        ];
    }

    public function query(): Builder
    {
        return Product::query()
            ->join('product_groups', 'products.product_group_id', '=', 'product_groups.id')
            ->where('product_groups.id', '=', $this->product_group_id);
    }

    public function rowView(): string
    {
        return 'livewire-tables.rows.product_table';
    }

}
