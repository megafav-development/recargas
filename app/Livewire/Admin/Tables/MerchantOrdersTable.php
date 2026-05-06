<?php

namespace App\Livewire\Admin\Tables;

use App\Models\Order;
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

class MerchantOrdersTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    public int $merchant_id;

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', Order::class);

        return $table
            ->query(
                Order::query()->where('orders.merchant_id', '=', $this->merchant_id)
            )
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('client_name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('client_email')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('product.name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('service_user_id')
                    ->label(trans('User Id'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('status')
                    ->sortable()
                    ->formatStateUsing(fn($state): string => trans(Order::STATUS_LABELS[$state])),
                TextColumn::make('created_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.merchant-orders-table');
    }
}
