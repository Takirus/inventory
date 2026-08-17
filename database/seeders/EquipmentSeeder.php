<?php
// database/seeders/EquipmentSeeder.php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Location;
use App\Models\LocationObject;
use App\Models\Manufacturer;
use App\Models\EquipmentModel;
use App\Models\TypeEquipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Сколько записей оборудования сгенерировать
     */
    protected int $count = 200;

    public function run(): void
    {
        $this->ensureLookups();

        // Быстрее: собираем факторкой пачками по 50, чтобы не съесть всю память сразу
        $chunks = (int) ceil($this->count / 50);

        for ($i = 0; $i < $chunks; $i++) {
            $batchSize = min(50, $this->count - $i * 50);
            Equipment::factory()->count($batchSize)->create();
        }

        $this->command->info("Готово: добавлено {$this->count} записей в equipment.");
    }

    /**
     * Если справочники пустые — наполняем их минимальным набором,
     * иначе EquipmentFactory не сможет подставить валидные FK.
     */
    protected function ensureLookups(): void
    {
        if (LocationObject::count() === 0) {
            LocationObject::factory()->count(5)->create();
        }

        if (Location::count() === 0) {
            Location::factory()->count(15)->create(); // привязано к object_id внутри своей фабрики
        }

        if (TypeEquipment::count() === 0) {
            collect(['Компьютер', 'Монитор', 'Принтер', 'МФУ', 'Ноутбук', 'Сервер', 'Коммутатор'])
                ->each(fn ($name) => TypeEquipment::create(['name' => $name]));
        }

        if (Manufacturer::count() === 0) {
            collect(['HP', 'Dell', 'Lenovo', 'Canon', 'Epson', 'Cisco', 'Asus'])
                ->each(fn ($name) => Manufacturer::create(['name' => $name]));
        }

        if (EquipmentModel::count() === 0) {
            Manufacturer::all()->each(function ($manufacturer) {
                for ($i = 1; $i <= 5; $i++) {
                    EquipmentModel::create([
                        'manufacturer_id' => $manufacturer->id,
                        'name' => $manufacturer->name . ' Model-' . $i,
                    ]);
                }
            });
        }

        if (User::count() === 0) {
            User::factory()->count(5)->create();
        }
    }
}
