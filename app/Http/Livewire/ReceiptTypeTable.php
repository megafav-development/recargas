<?php

namespace App\Http\Livewire;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\ReceiptType;

class ReceiptTypeTable extends DataTableComponent
{

    protected $listeners = ['newReceiptType' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Name", "name")
                ->sortable(),
            Column::make("Label", "label")
                ->sortable(),
        ];
    }

    public function query(): Builder
    {
        return ReceiptType::query();
    }

    public function rowView(): string
    {
        return 'livewire-tables.rows.receipt_type_table';
    }

}
