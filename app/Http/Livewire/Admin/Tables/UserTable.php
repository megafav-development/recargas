<?php

namespace App\Http\Livewire\Admin\Tables;

use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserTable extends DataTableComponent
{

    use AuthorizesRequests;

    protected $model = User::class;

    public function configure(): void
    {
        $this->authorize('viewAny', User::class);
        $this->setPrimaryKey('id');
    }

    protected $listeners = ['newUser' => '$refresh'];

    public function columns(): array
    {
        return [
            Column::make(trans("Name"), "name")
                ->sortable()
                ->searchable()
                ->format(function($value, $row, Column $column) {
                    return '<a href="' . route('admin.users.show', $row->id) . '" >'.$row->name . '</a>';
                })
                ->html(),
            Column::make(trans("Role"), "role")
                ->format(
                    fn($value, $row, Column $column) => trans(User::ROLE_LABELS[$value])
                )
                ->sortable(),
            Column::make(trans("2FA"), "two_factor_secret")
                ->sortable()
                ->format(function($value, $row, Column $column) {
                    if (empty($value)) {
                        return trans('Disabled');
                    }
                    return trans('Enabled');
                }),
            Column::make(trans("Created at"), "created_at")
                ->sortable(),
            Column::make(trans("Updated at"), "updated_at")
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
