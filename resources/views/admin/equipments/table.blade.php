{{--Генерируемая таблица с оборудованием (AJAX)--}}
@foreach ($equipments as $equipment)
    <tr>
        <td>{{ $equipment->typeEquipment->name }}</td>
        <td>{{ $equipment->equipmentModel?->name ?? 'Не известно' }}</td>
        <td>{{ $equipment->manufacturer?->name ?? 'Не известно' }}</td>
        <td>{{ $equipment->serial_code }}</td>
        <td>{{ $equipment->inventory_code }}</td>
        <td class="text-{{ App\Helpers\getColorByName::getColor($equipment->statusEquipment->first()?->color) }}">
            {{ $equipment->statusEquipment->first()->name ?? 'Не известен'}}
        </td>
        <td>{{ $equipment->user->name }}</td>
        <td>{{ $equipment->location->object->address }} <br> {{ $equipment->location->name }}</td>
        <td>
            <div class="btn-group">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Действия
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{route('admin.equipments.show', $equipment->id)}}">Подробнее</a></li>
                    <li><a class="dropdown-item" href="{{route('admin.equipments.edit', $equipment->id)}}">Редактировать</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <form action="{{route('admin.equipments.delete', $equipment->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <li><button class="dropdown-item btn-danger" type="submit">Удалить</button></li>
                    </form>
                </ul>
            </div>
        </td>
    </tr>
@endforeach
