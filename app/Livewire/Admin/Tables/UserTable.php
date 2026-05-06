<?php

namespace App\Livewire\Admin\Tables;

use App\Models\User;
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

class UserTable extends Component implements HasActions, HasForms, HasTable
{
    use InteractsWithActions;
    use InteractsWithForms;
    use InteractsWithTable;

    #[On('newUser')]
    public function refresh(): void {}

    public function table(Table $table): Table
    {
        $this->authorize('viewAny', User::class);

        return $table
            ->query(
                User::query()
                    ->select('id', 'name', 'created_at', 'updated_at', 'role', 'two_factor_secret')
                    ->where('id', '!=', auth()->id())
            )
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable()
                    ->url(fn(User $record): string => route('admin.users.show', $record->id)),
                TextColumn::make('role')
                    ->sortable()
                    ->formatStateUsing(fn($state): string => trans(User::ROLE_LABELS[$state])),
                TextColumn::make('two_factor_secret')
                    ->label(trans('2FA'))
                    ->sortable()
                    ->formatStateUsing(fn($state): string => empty($state) ? trans('Disabled') : trans('Enabled')),
                TextColumn::make('created_at')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->sortable(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.admin.tables.user-table');
    }
}
