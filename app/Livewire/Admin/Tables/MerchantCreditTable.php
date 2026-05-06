<?php

namespace App\Livewire\Admin\Tables;

use App\Models\Credit;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\View\View;
use Livewire\Component;

class MerchantCreditTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    public int $merchant_id;

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', Credit::class);

        return $table
            ->query(
                Credit::query()->where('credits.merchant_id', '=', $this->merchant_id)
            )
            ->defaultSort('id', 'desc')
            ->searchable(false)
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('amount')
                    ->sortable(),
                TextColumn::make('reference_code')
                    ->sortable(),
                TextColumn::make('link')
                    ->sortable(),
                TextColumn::make('description')
                    ->sortable(),
                TextColumn::make('receipt_type.label')
                    ->label(trans('Receipt type'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.merchant-credit-table');
    }
}
