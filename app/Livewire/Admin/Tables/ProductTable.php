<?php

namespace App\Livewire\Admin\Tables;

use App\Models\Product;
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

class ProductTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    public int $product_group_id;

    #[On('newProduct')]
    public function refresh(): void {}

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', Product::class);

        return $table
            ->query(
                Product::query()
                    ->where('products.product_group_id', '=', $this->product_group_id)
                    ->select('name', 'id', 'created_at')
            )
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->url(fn(Product $record): string => route('admin.products.show', $record->id)),
                TextColumn::make('created_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.product-table');
    }
}
