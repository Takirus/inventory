<?php
// database/factories/EquipmentFactory.php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Location;
use App\Models\Manufacturer;
use App\Models\EquipmentModel;
use App\Models\TypeEquipment;
use App\Models\User;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    /**
     * Простые префиксы серийных номеров, чтобы данные выглядели похоже на боевые
     * (KJ-xxxxxxxxx, JH-xxxxxxxxx, KI-xxxxxxxxx и т.п. — как в реальных данных)
     */
    protected array $serialPrefixes = ['KJ', 'JH', 'KI', 'AB', 'CD', 'ZX', 'MN'];

    public function definition(): array
    {
        return [
            // Берём случайный существующий id из связанных таблиц.
            // Если таблица пуста — factory сама её засеет (см. configure()).
            'type_id'         => TypeEquipment::inRandomOrder()->value('id'),
            'manufacturer_id' => Manufacturer::inRandomOrder()->value('id'),
            'model_id'        => EquipmentModel::inRandomOrder()->value('id'),
            'location_id'     => Location::inRandomOrder()->value('id'),
            'user_id'         => User::inRandomOrder()->value('id'),

            'serial_code' => $this->faker->randomElement($this->serialPrefixes)
                . '-' . $this->faker->unique()->numerify('#########'),

            // С_ОС + 7 цифр, как в исходном файле; unique() гарантирует отсутствие дублей
            'inventory_code' => 'С_ОС' . $this->faker->unique()->numerify('#######'),

            'created_at' => $this->faker->dateTimeBetween('-1 year', '-1 month'),
            'updated_at' => now(),
        ];
    }

    /**
     * Гарантируем, что связанные справочники не пустые —
     * иначе inRandomOrder()->value('id') вернёт null и упадёт FK constraint.
     */

    public function configure(): static
    {
        return $this->afterMaking(function (Equipment $equipment) {
            if (is_null($equipment->type_id) || is_null($equipment->manufacturer_id)
                || is_null($equipment->model_id) || is_null($equipment->location_id)
                || is_null($equipment->user_id)) {
                throw new \RuntimeException(
                    'Справочники (types/manufacturers/models/locations/users) пусты. '
                    . 'Сначала засейте их (см. EquipmentSeeder::ensureLookups()).'
                );
            }
        })->afterCreating(function (Equipment $equipment) {
            $statusId = Status::where('entity', 'equipment')->inRandomOrder()->value('id');

            if ($statusId) {
                DB::table('status_equipment')->insert([
                    'equipment_id' => $equipment->id,
                    'status_id'    => $statusId,
                    'date_from' => $dateFrom = $this->faker->dateTimeBetween('-2 years', '-1 month'),
                    'date_to'   =>  null,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]);
            }
        });
    }
}
