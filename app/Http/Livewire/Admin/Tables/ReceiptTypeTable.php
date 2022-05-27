<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\ReceiptType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReceiptTypeTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = ReceiptType::class;

    public function configure(): void
    {
        $this->authorize('viewAny', ReceiptType::class);
        $this->setPrimaryKey('id');
        $this->setSearchDisabled();
    }

    protected $listeners = ['newReceiptType' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make(trans("Id"), "id")
                ->sortable(),
            Column::make(trans("Label"), "label")
                ->sortable(),
        ];
    }

}
