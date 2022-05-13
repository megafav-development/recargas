<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;

class UserTable extends DataTableComponent
{

    protected $model = User::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    protected $listeners = ['newUser' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make("Name", "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.users.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make("role", "role")
                ->format(
                    fn($value, $row, Column $column) => User::ROLE_LABELS[$value]
                )
                ->sortable(),
            Column::make("Created at", "created_at")
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return User::query()
            ->select('id', 'name', 'created_at', 'updated_at', 'role')
            ->where('id', '!=', auth()->user()->id);
    }

}
