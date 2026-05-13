<?php

namespace App\Http\Controllers\Admin\Equipments;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Equipment;

class IndexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            $pages = $request->input('pages', 10);
            $serial_value = "";

            $statusesName = $request->input('status', []);

            $query = Equipment::with(['typeEquipment','user', 'manufacturer', 'equipmentModel',
            'statusEquipment' => function($q){
                $q->wherePivotNull('date_to');
            }])->orderBy('id','Desc');

            //Счётчик количества оборудования для отображения во вкладке "Оборудование"
            $queryEquipments = Equipment::all();
            $equipmentsCounter = 0;

            foreach ($queryEquipments as $equipment) {
                $equipmentsCounter++;
            }

            $equipments = $query->paginate($pages)->appends($request->query());

            return view('admin.equipments.index',
        [
            'equipments' => $equipments,
            'equipmentsCounter' => $equipmentsCounter,
            'serial_value' => $serial_value,
            'pages' => $pages,
            'statusesName' => $statusesName,
        ],);
    }

}
