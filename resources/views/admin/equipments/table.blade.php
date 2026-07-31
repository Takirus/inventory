{{--Генерируемая таблица с оборудованием (AJAX)--}}
@foreach ($equipments as $equipment)
    <tr>
        <td>{{ $equipment->typeEquipment->name ?? 'Нет информации' }}</td>
        <td>{{ $equipment->equipmentModel?->name }} </td>
        <td>{{ $equipment->manufacturer?->name }} </td>
        <td>{{ $equipment->serial_code ?? '—' }} </td>
        <td>{{ $equipment->inventory_code ?? 'Нет информации'  }}</td>
        <td class="text-{{ App\Helpers\getColorByName::getColor($equipment->statusEquipment->first()?->color) }}">
            {{ $equipment->statusEquipment->first()->name ?? 'Не известен'}}
        </td>
        <td>{{ $equipment->user->name ?? 'Нет информации'  }}</td>
        <td>{{ $equipment->location->object->address ?? 'Не известно'  }} <br> {{ $equipment->location->name ?? 'Не известно' }}</td>
    </tr>
@endforeach
