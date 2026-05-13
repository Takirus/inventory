document.addEventListener('DOMContentLoaded', function() {
    const objectSearch = document.getElementById('object_search');
    const objectId = document.getElementById('object_id');
    const objectDropdown = document.getElementById('object_dropdown');

    const locationSearch = document.getElementById('location_search');
    const locationId = document.getElementById('location_id');
    const locationDropdown = document.getElementById('location_dropdown');

    const typeEquipmentSearch = document.getElementById('type_equipment_search');
    const typeEquipmentId = document.getElementById('type_equipment_id');
    const typeEquipmentDropdown = document.getElementById('type_equipment_dropdown');

    const manufacturerSearch = document.getElementById('manufacturer_search');
    const manufacturerId = document.getElementById('manufacturer_id');
    const manufacturerDropdown = document.getElementById('manufacturer_dropdown');

    const modelSearch = document.getElementById('model_search');
    const modelId = document.getElementById('model_id');
    const modelDropdown = document.getElementById('model_dropdown');

    const serialSearch = document.getElementById('serial_number_search');
    const serialId = document.getElementById('serial_number_id');

    const inventorySearch = document.getElementById('inventory_number_search');
    const inventoryId = document.getElementById('inventory_number_id');

    const statusSearch = document.getElementById('status_search');
    const statusId = document.getElementById('status_id');
    const statusDropdown = document.getElementById('status_dropdown');

    const reset = document.getElementById('reset-filters');

    let searchTimeout = null;
    let selectedObjectId = null;
    let selectedLocationId = null;
    let selectedTypeEquipmentId = null;
    let selectedManufacturerId = null;
    let selectedModelId = null;
    let selectedSerialNumber = null;
    let selectedInventoryNumber = null;
    let selectedStatusId = null;

    // ==================== ОБЪЕКТ ====================
    function searchObject(){
        const searchTerm = objectSearch.value.trim();

        fetch(`/ajax/get-object?object_search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(objects => {
                if (objects.length > 0) {
                    objectDropdown.innerHTML = objects.map(o => `
                        <a href="#" class="dropdown-item" data-id="${o.id}" data-name="${o.address}">
                            ${o.address}
                        </a>
                    `).join('');
                } else {
                    objectDropdown.innerHTML = '<div class="dropdown-item text-muted">Ничего не найдено</div>';
                }
                objectDropdown.style.display = 'block';
            })
    }

    // ==================== РАСПОЛОЖЕНИЕ ОБОРУДОВАНИЯ ====================
    function getLocation() {
        if (!selectedObjectId) return;

        const searchTerm = locationSearch.value.trim();
        let url = `/ajax/get-location?object_id=${selectedObjectId}`;

        if (searchTerm.length >= 2) {
            url += `&location_search=${encodeURIComponent(searchTerm)}`;
        }

        fetch(url)
            .then(l => l.json())
            .then(locations => {
                locationDropdown.innerHTML = locations.length > 0
                    ? locations.map(l => `
                        <a href="#" class="dropdown-item" data-id="${l.id}" data-name="${l.name}">
                            ${l.name}
                        </a>
                      `).join('')
                    : '<div class="dropdown-item text-muted">Ничего не найдено</div>';
                locationDropdown.style.display = 'block';
            });
    }

    // ==================== ВИД ОБОРУДОВАНИЯ ====================
    function searchTypeEquipment() {
        const searchTerm = typeEquipmentSearch.value.trim();

        fetch(`/ajax/search-typeEquipment?typeEquipment_search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(types => {
                if (types.length > 0) {
                    typeEquipmentDropdown.innerHTML = types.map(t => `
                        <a href="#" class="dropdown-item" data-id="${t.id}" data-name="${t.name}">
                            ${t.name}
                        </a>
                    `).join('');
                } else {
                    typeEquipmentDropdown.innerHTML = '<div class="dropdown-item text-muted">Ничего не найдено</div>';
                }
                typeEquipmentDropdown.style.display = 'block';
            })
    }

    // ==================== ПРОИЗВОДИТЕЛИ ====================
    function searchManufacturers() {
        const searchTerm = manufacturerSearch.value.trim();

        let url = '/ajax/search-manufacturers';

        if (selectedTypeEquipmentId) {
            url += `?type_equipment_id=${selectedTypeEquipmentId}`;
            if (searchTerm) url += `&manufacturer_search=${encodeURIComponent(searchTerm)}`;
        } else {
            url += `?manufacturer_search=${encodeURIComponent(searchTerm)}`;
        }

        fetch(url)
            .then(r => r.json())
            .then(manufacturers => {
                if (manufacturers.length > 0) {
                    manufacturerDropdown.innerHTML = manufacturers.map(m => `
                        <a href="#" class="dropdown-item" data-id="${m.id}" data-name="${m.name}">
                            ${m.name}
                        </a>
                    `).join('');
                } else {
                    manufacturerDropdown.innerHTML = '<div class="dropdown-item text-muted">Ничего не найдено</div>';
                }
                manufacturerDropdown.style.display = 'block';
            });
    }

    // ==================== МОДЕЛИ ====================
    function loadModels() {
        if (!selectedManufacturerId) return;

        const searchTerm = modelSearch.value.trim();
        let url = `/ajax/get-models?manufacturer_id=${selectedManufacturerId}`;

        if (searchTerm.length >= 2) {
            url += `&model_search=${encodeURIComponent(searchTerm)}`;
        }

        fetch(url)
            .then(r => r.json())
            .then(models => {
                modelDropdown.innerHTML = models.length > 0
                    ? models.map(m => `
                        <a href="#" class="dropdown-item" data-id="${m.id}" data-name="${m.name}">
                            ${m.name}
                        </a>
                      `).join('')
                    : '<div class="dropdown-item text-muted">Нет моделей</div>';
                modelDropdown.style.display = 'block';
            });
    }
    // ==================== СЕРИЙНЫЙ НОМЕР ====================
    function searchSerialNumber() {
        selectedSerialNumber = serialSearch.value.trim() || null;
        serialId.value = selectedSerialNumber || '';
        AjaxUpdateEquipmentTable();
    }

    // ==================== ИНВЕНТАРНЫЙ НОМЕР ====================
    function searchInventoryNumber() {
        selectedInventoryNumber = inventorySearch.value.trim() || null;
        inventoryId.value = selectedInventoryNumber || '';
        AjaxUpdateEquipmentTable();
    }

    // ==================== СТАТУСЫ ====================
    function searchStatuses() {
        const searchTerm = statusSearch.value.trim();

        fetch(`/ajax/get-status?status_search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(statuses => {
                if (statuses.length > 0) {
                    statusDropdown.innerHTML = statuses.map(s => `
                    <a href="#" class="dropdown-item" data-id="${s.id}" data-name="${s.name}">
                        ${s.name}
                    </a>
                `).join('');
                } else {
                    statusDropdown.innerHTML = '<div class="dropdown-item text-muted">Ничего не найдено</div>';
                }
                statusDropdown.style.display = 'block';
            });
    }

    function AjaxUpdateEquipmentTable() {
        const params = new URLSearchParams();

        if (selectedObjectId) params.append('objectId', selectedObjectId);
        if (selectedLocationId) params.append('locationId', selectedLocationId);
        if (selectedTypeEquipmentId) params.append('typeEquipmentId', selectedTypeEquipmentId);
        if (selectedManufacturerId) params.append('manufacturerId', selectedManufacturerId);
        if (selectedModelId) params.append('modelId', selectedModelId);
        if (selectedSerialNumber) params.append('serialNumber', selectedSerialNumber);
        if (selectedInventoryNumber) params.append('inventoryNumber', selectedInventoryNumber);
        if (selectedStatusId) params.append('statusId', selectedStatusId);

        fetch(`/ajax/filter?${params.toString()}`)
            .then(r => r.text())
            .then(html => {
                document.getElementById('filterTableEquipment').innerHTML = html;
            });
    }

    // ==================== ОБРАБОТЧИКИ ====================

    // Объект
    objectSearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchObject, 300);
    });

    objectSearch.addEventListener('focus',() => {
        searchObject();
    });

    // Расположение
    locationSearch.addEventListener('input', () => {
        if (selectedObjectId) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(getLocation, 300);
        }
    });

    locationSearch.addEventListener('focus', () => {
        if (selectedObjectId) getLocation();
    });

    // Вид оборудования
    typeEquipmentSearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchTypeEquipment, 300);
    });

    typeEquipmentSearch.addEventListener('focus',() => {
        searchTypeEquipment();
    });

    // Производитель
    manufacturerSearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchManufacturers, 300);
    });

    manufacturerSearch.addEventListener('focus',() => {
        searchManufacturers();
    });

    // Модель
    modelSearch.addEventListener('input', () => {
        if (selectedManufacturerId) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(loadModels, 300);
      }
    });

    modelSearch.addEventListener('focus', () => {
        if (selectedManufacturerId) loadModels();
    });

    // Серийный номер
    serialSearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchSerialNumber, 400); // чуть большая задержка для текста
    });

    // Инвентарный номер
    inventorySearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchInventoryNumber, 400);
    });

    // Статус
    statusSearch.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchStatuses, 300);
    });

    statusSearch.addEventListener('focus', () => {
        searchStatuses();
    });

    // ==================== КНОПКА ====================
    reset.addEventListener('click',()=>{
        selectedObjectId = null;
        selectedLocationId = null;
        selectedTypeEquipmentId = null;
        selectedManufacturerId = null;
        selectedModelId = null;
        selectedStatusId = null;
        selectedSerialNumber = null;
        selectedInventoryNumber = null;

        objectSearch.value = '';
        objectId.value = '';

        locationSearch.value = '';
        locationId.value = '';
        locationSearch.disabled = true;
        locationSearch.placeholder = 'Сначала выберите объект';

        typeEquipmentSearch.value = '';
        typeEquipmentId.value = '';

        manufacturerSearch.value = '';
        manufacturerId.value = '';

        modelSearch.value = '';
        modelId.value = '';
        modelSearch.disabled = true;
        modelSearch.placeholder = 'Сначала выберите производителя';

        statusSearch.value = '';
        statusId.value = '';

        serialSearch.value = '';
        serialId.value = '';
        inventorySearch.value = '';
        inventoryId.value = '';

        AjaxUpdateEquipmentTable();
    });

    // ==================== ДРОПДАУНЫ ====================

    objectDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        objectSearch.value = item.dataset.name;
        objectId.value = item.dataset.id;
        objectDropdown.style.display = 'none';

        selectedObjectId = item.dataset.id;

        typeEquipmentSearch.value = '';
        typeEquipmentId.value = '';
        manufacturerSearch.value = '';
        manufacturerId.value = '';
        modelSearch.value = '';
        modelId.value = '';
        selectedManufacturerId = null;

        locationSearch.disabled = false;
        locationSearch.placeholder = 'Введите нужное помещение';
        locationSearch.value = '';
        locationId.value = '';
        selectedLocationId = null;

        AjaxUpdateEquipmentTable();
    });

    locationDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        locationSearch.value = item.dataset.name;
        locationId.value = item.dataset.id;
        locationDropdown.style.display = 'none';

        selectedLocationId = item.dataset.id;

        AjaxUpdateEquipmentTable();
    });

    typeEquipmentDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        typeEquipmentSearch.value = item.dataset.name;
        typeEquipmentId.value = item.dataset.id;
        typeEquipmentDropdown.style.display = 'none';

        selectedTypeEquipmentId = item.dataset.id;

        manufacturerSearch.value = '';
        manufacturerId.value = '';
        modelSearch.value = '';
        modelId.value = '';
        selectedManufacturerId = null;

        AjaxUpdateEquipmentTable();
    });

    manufacturerDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        manufacturerSearch.value = item.dataset.name;
        manufacturerId.value = item.dataset.id;
        manufacturerDropdown.style.display = 'none';

        selectedManufacturerId = item.dataset.id;

        modelSearch.disabled = false;
        modelSearch.placeholder = 'Начните вводить модель...';
        modelSearch.value = '';
        modelId.value = '';

        AjaxUpdateEquipmentTable();
    });

    modelDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        modelSearch.value = item.dataset.name;
        modelId.value = item.dataset.id;
        modelDropdown.style.display = 'none';

        selectedModelId = item.dataset.id;

        AjaxUpdateEquipmentTable();
    });

    statusDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        const item = e.target.closest('.dropdown-item');
        if (!item?.dataset.id) return;

        statusSearch.value = item.dataset.name;
        statusId.value = item.dataset.id;
        statusDropdown.style.display = 'none';

        selectedStatusId = item.dataset.id;
        AjaxUpdateEquipmentTable();
    });

    // Закрытие при клике вне
    document.addEventListener('click', function(e) {
        if (!objectSearch.contains(e.target) && !objectDropdown.contains(e.target)) {
            objectDropdown.style.display = 'none';
        }
        if (!locationSearch.contains(e.target) && !locationDropdown.contains(e.target)) {
            locationDropdown.style.display = 'none';
        }
        if (!typeEquipmentSearch.contains(e.target) && !typeEquipmentDropdown.contains(e.target)) {
            typeEquipmentDropdown.style.display = 'none';
        }
        if (!manufacturerSearch.contains(e.target) && !manufacturerDropdown.contains(e.target)) {
            manufacturerDropdown.style.display = 'none';
        }
        if (!modelSearch.contains(e.target) && !modelDropdown.contains(e.target)) {
            modelDropdown.style.display = 'none';
        }
        if (!statusSearch.contains(e.target) && !statusDropdown.contains(e.target)) {
            statusDropdown.style.display = 'none';
        }
    });


});
