<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Merchant;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MerchantTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = Merchant::class;

    public function configure(): void
    {
        $this->authorize('viewAny', Merchant::class);
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    protected $listeners = ['newMerchant' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make(trans("Name"), "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.merchants.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make(trans("Created at"), "created_at")
                ->sortable(),
            Column::make(trans("Updated at"), "updated_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return Merchant::query()
            ->select('id', 'name', 'created_at', 'updated_at');
    }



}
