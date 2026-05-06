<?php

namespace App\Livewire\Admin\Tables;

use App\Models\ProductGroup;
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

class ProductGroupTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    #[On('newProductGroup')]
    public function refresh(): void {}

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', ProductGroup::class);

        return $table
            ->query(
                ProductGroup::query()->select('name', 'created_at', 'id')
            )
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->url(fn(ProductGroup $record): string => route('admin.product-groups.show', $record->id)),
                TextColumn::make('created_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.product-group-table');
    }
}
