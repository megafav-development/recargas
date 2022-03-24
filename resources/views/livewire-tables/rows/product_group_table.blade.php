<x-livewire-tables::table.cell>
<div><a href="{{route('product-groups.show', $row->id)}}">{{$row->id}}</a></div>
</x-livewire-tables::table.cell>
<x-livewire-tables::table.cell>
<div>{{$row->name}}</div>
</x-livewire-tables::table.cell>
<x-livewire-tables::table.cell>
<div>{{$row->created_at}}</div>
</x-livewire-tables::table.cell>
<x-livewire-tables::table.cell>
<div>{{$row->updated_at}}</div>
</x-livewire-tables::table.cell>
