<?php

namespace App\Http\Controllers\Admin\Equipments;

use App\Models\Equipment;
use App\Models\EquipmentModel;
use App\Models\Location;
use App\Models\LocationObject;
use App\Models\Manufacturer;
use App\Models\Status;
use App\Models\TypeEquipment;
use Illuminate\Http\Request;

class AjaxController
{
    /**
     * AJAX: Динамичное обновление таблицы оборудования на главной странице
     */
    public function filterRefreshEquipment(Request $request)
    {
        $query = Equipment::with(['typeEquipment', 'manufacturer', 'equipmentModel','location']);

        if($request->has('objectId'))
        {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('object_id', '=', $request->objectId);
            });
        }

        if($request->has('locationId'))
        {
            $query->where('location_id', '=', $request->locationId);
        }

        if($request->has('typeEquipmentId'))
        {
            $query->where('type_id', '=', $request->typeEquipmentId);
        }

        if($request->has('manufacturerId'))
        {
            $query->where('manufacturer_id', '=', $request->manufacturerId);
        }

        if($request->has('modelId'))
        {
            $query->where('model_id', '=', $request->modelId);
        }

        if ($request->filled('serialNumber')) {
            $query->where('serial_code', 'LIKE', '%' . $request->serialNumber . '%');
        }

        if ($request->filled('inventoryNumber')) {
            $query->where('inventory_code', 'LIKE', '%' . $request->inventoryNumber . '%');
        }

        if($request->has('statusId'))
        {
            $query->whereHas('currentStatusEquipment', function ($q) use ($request) {
                $q->where('status_id', '=', $request->statusId);
            });
        }

        $equipments = $query->get();
        return view('admin.equipments.table',compact('equipments'));
    }

    /**
     * AJAX: Поиск объекта
     */
    public function searchObjectEquipment(Request $request){
        $query = LocationObject::query();

        if($request->has('object_search') && $request->object_search){
            $query->where('address', 'LIKE', '%' . $request->object_search . '%');
        }

        $Objects = $query->orderBy('address')
            ->limit(10)
            ->get(['id', 'address']);

        return response()->json($Objects);
    }

    /**
     * AJAX: Поиск оборудования внутри объекта
     */
    public function searchLocationEquipment(Request $request){
        $request->validate([
            'object_id' => 'required|exists:objects,id'
        ]);

        $query = Location::where('object_id', $request->object_id);

        if ($request->has('location_search') && $request->location_search) {
            $query->where('name', 'LIKE', '%' . $request->location_search . '%');
        }

        $locations = $query->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($locations);
    }

    /**
     * AJAX: Поиск вида оборудования
     */
    public function searchTypeEquipment(Request $request)
    {
        $query = TypeEquipment::query();

        if ($request->has('typeEquipment_search') && $request->typeEquipment_search) {
            $query->where('name', 'LIKE', '%' . $request->typeEquipment_search . '%');
        }

        $TypesEquipments = $query->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($TypesEquipments);
    }

    /**
     * AJAX: Поиск производителей
     */
    public function searchManufacturers(Request $request)
    {
        $query = Manufacturer::query();

        if ($request->has('manufacturer_search') && $request->manufacturer_search) {
            $query->where('name', 'LIKE', '%' . $request->manufacturer_search . '%');
        }

        $manufacturers = $query->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($manufacturers);
    }


    /**
     * AJAX: Поиск моделей по производителю
     */
    public function getModels(Request $request)
    {
        $request->validate([
            'manufacturer_id' => 'required|exists:manufacturers,id'
        ]);

        $query = EquipmentModel::where('manufacturer_id', $request->manufacturer_id);

        if ($request->has('model_search') && $request->model_search) {
            $query->where('name', 'LIKE', '%' . $request->model_search . '%');
        }

        $models = $query->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($models);
    }

    /**
     * AJAX: Получение списка статусов
     */
    public function getStatusEquipment(Request $request)
    {
        $query = Status::query();

        $query->whereHas('status_equipment');

        if ($request->has('status_search') && $request->status_search) {
            $query->where('name', 'LIKE', '%' . $request->status_search . '%');
        }

        $statuses = $query->orderBy('id')
            ->get(['id', 'name']);

        return response()->json($statuses);
    }

}
