<?php

namespace App\Livewire\Admin\Tables;

use App\Models\ReceiptType;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class ReceiptTypeTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    #[On('newReceiptType')]
    public function refresh(): void {}

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', ReceiptType::class);

        return $table
            ->query(ReceiptType::query())
            ->searchable(false)
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('label')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.receipt-type-table');
    }
}
