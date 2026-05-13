<div class="table-header">
    <h2>Оборудование: {{ $equipmentsCounter }}</h2>
    <button class="filtersWindow" id="openWindow">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 01-14 0 7 7 0 0114 0z" />
        </svg>
    </button>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Поиск оборудования</h3>
            <span id="closeWindow" class="close">&times;</span>
        </div>

        <form id="ajaxForm" class="form-grid">
            @csrf
            {{--Поиск оборудования по объектам--}}
            <div class="form-group">
                <label>Объект</label>
                <input type="text" id="object_search"
                       class="form-control @error('object_id') is-invalid @enderror"
                       autocomplete="off">

                <input type="hidden" name="object_id" id="object_id">

                <div id="object_dropdown" class="dropdown-menu">
                </div>

                @error('location_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{--Поиск местонахождения оборудования на объекте--}}
            <div class="form-group">
                <label>Местонахождение оборудования</label>
                <input type="text" id="location_search"
                       class="form-control @error('location_id') is-invalid @enderror"
                       placeholder="Сначала выберите объект"
                       disabled
                       autocomplete="off">

                <input type="hidden" name="location_id" id="location_id">

                <div id="location_dropdown" class="dropdown-menu">
                </div>

                @error('location_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{--Поиск вида оборудования--}}
            <div class="form-group">
                <label>Вид оборудования</label>
                <input type="text" id="type_equipment_search"
                       class="form-control @error('type_equipment_id') is-invalid @enderror"
                       autocomplete="off"
                       required>

                <input type="hidden" name="type_equipment_id" id="type_equipment_id">

                {{-- Выпадающий список видов оборудования --}}
                <div id="type_equipment_dropdown" class="dropdown-menu">
                </div>

                @error('type_equipment_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{--Поиск производителя--}}
            <div class="form-group">
                <label>Производитель оборудования</label>
                <input type="text" id="manufacturer_search"
                class="form-control @error('manufacturer_id') is-invalid @enderror"
                autocomplete="off"
                required>

                <input type="hidden" name="manufacturer_id" id="manufacturer_id">

                {{-- Выпадающий список производителей --}}
                <div id="manufacturer_dropdown" class="dropdown-menu">
                </div>

                @error('manufacturer_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{--Поиск модели оборудования для выбранного производителя--}}
            <div class="form-group">
                <label for="model_search">Модель <span class="text-danger">*</span></label>
                <input type="text"
                       id="model_search"
                       class="form-control @error('model_id') is-invalid @enderror"
                       placeholder="Сначала выберите производителя"
                       autocomplete="off"
                       disabled
                       required>
                <input type="hidden" name="model_id" id="model_id">

                {{-- Выпадающий список моделей --}}
                <div id="model_dropdown" class="dropdown-menu">
                </div>

                @error('model_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{--Серийный--}}
            <div class="form-group">
                <label>Серийный номер</label>
                <input type="text" id="serial_number_search"
                       class="form-control"
                       autocomplete="off">
                <input type="hidden" name="serial_number" id="serial_number_id">
            </div>

            {{--Инвентарный--}}
            <div class="form-group">
                <label>Инвентарный номер</label>
                <input type="text" id="inventory_number_search"
                       class="form-control"
                       autocomplete="off">
                <input type="hidden" name="inventory_number" id="inventory_number_id">
            </div>

            {{--Состояние оборудования--}}
            <div class="form-group">
                <label>Состояние оборудования</label>
                <input type="text" id="status_search"
                       class="form-control"
                       autocomplete="off">

                <input type="hidden" name="status_id" id="status_id">

                <div id="status_dropdown" class="dropdown-menu"></div>

                @error('condition')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="reset" class="btn-secondary" id="reset-filters">Очистить</button>
                <button type="submit" class="btn-primary">Применить</button>
            </div>
        </form>
    </div>
</div>
