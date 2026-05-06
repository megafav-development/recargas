<?php

namespace App\Livewire\Admin\Tables;

use App\Models\Merchant;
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

class MerchantTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    #[On('newMerchant')]
    public function refresh(): void {}

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', Merchant::class);

        return $table
            ->query(
                Merchant::query()->select('id', 'name', 'created_at', 'updated_at')
            )
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->url(fn(Merchant $record): string => route('admin.merchants.show', $record->id)),
                TextColumn::make('created_at')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.merchant-table');
    }
}
