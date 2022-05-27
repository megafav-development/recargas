<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\ProductGroup;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductGroupTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = ProductGroup::class;

    public function configure(): void
    {
        $this->authorize('viewAny', ProductGroup::class);
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    protected $listeners = ['newProductGroup' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make(trans("Name"), "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.product-groups.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make(trans("Created at"), "created_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return ProductGroup::query()
            ->select('name', 'created_at', 'id');
    }


}
