<?php

namespace App\Livewire\Employee\Tables;

use App\Models\Merchant;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class OrdersTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        if (Auth::user()->cannot('viewAny', Order::class)) {
            abort(401);
        }

        return $table
            ->query(Order::query())
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->url(fn(Order $record): string => route('employee.orders.show', $record->id)),
                TextColumn::make('product.name')
                    ->sortable(),
                TextColumn::make('merchant.name')
                    ->sortable(),
                TextColumn::make('employee.name')
                    ->sortable(),
                TextColumn::make('external_id')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('status')
                    ->sortable()
                    ->formatStateUsing(fn($state): string => trans(Order::STATUS_LABELS[$state])),
                TextColumn::make('created_at')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label(trans('Product'))
                    ->options(
                        Product::query()->orderBy('name', 'desc')->pluck('name', 'id')->prepend('Todos', '')
                    ),
                SelectFilter::make('status')
                    ->label(trans('Status'))
                    ->options(
                        collect(Order::STATUS_LABELS)->prepend('Todos', '')->all()
                    ),
                SelectFilter::make('employee_id')
                    ->label(trans('Employee'))
                    ->options(
                        User::query()
                            ->whereIn('role', [User::ROLES['EMPLOYEE'], User::ROLES['MANAGER']])
                            ->orderBy('name', 'desc')
                            ->pluck('name', 'id')
                            ->prepend('Todos', '')
                    ),
                SelectFilter::make('merchant_id')
                    ->label(trans('Merchant'))
                    ->options(
                        Merchant::query()->orderBy('name', 'desc')->pluck('name', 'id')->prepend('Todos', '')
                    ),
            ]);
    }

    public function render(): View
    {
        return view('livewire.employee.tables.orders-table');
    }
}
