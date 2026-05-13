@extends('layouts.main')

@section('content')
<div class="container px-4 text-center">
    @include('layouts.modal_windows.equipment_filtration')

  <div class="table-responsive">
    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>Тип</th>
                <th>Модель</th>
                <th>Производитель</th>
                <th>Серийный</th>
                <th>Инвентарный</th>
                <th>Статус</th>
                <th>Сотрудник</th>
                <th>Нахождение</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="filterTableEquipment">
            {{--Генерируемая таблица с оборудованием (AJAX)--}}
            @include('admin.equipments.table')
        </tbody>
    </table>
    @if (session('success'))
        <div class="alert alert-success">
           {{ session('success') }}
        </div>
    @endif
</div>

{{ $equipments->links('pagination::bootstrap-5') }}

  <a href="{{route('admin.equipments.create')}}" class="btn btn-primary position-fixed" style="bottom: 100px; right: 30px; z-index: 999;">
    ➕ Добавить
    </a>
@endsection
