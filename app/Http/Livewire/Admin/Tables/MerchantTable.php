<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Merchant;

class MerchantTable extends DataTableComponent
{

    protected $model = Merchant::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    protected $listeners = ['newMerchant' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make("Name", "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.merchants.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make("Created at", "created_at")
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return Merchant::query()
            ->select('id', 'name', 'created_at', 'updated_at');
    }



}
