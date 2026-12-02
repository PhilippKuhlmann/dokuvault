<?php

namespace Database\Seeders;

use App\Models\DeviceModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * A few device models as examples - drawn, photographed or both.
 *
 * The point is to show what the model catalog can do: a device whose
 * manufacturer and model match an entry gets its front - at every customer,
 * without anyone linking anything.
 *
 * A handful is enough for that. A complete manufacturer catalog would be
 * maintenance without end, and the drawn front of the device type covers
 * everything else.
 */
class DeviceModelSeeder extends Seeder
{
    /** [manufacturer, model, device type, height units, drawing or null, full depth] */
    private const MODELS = [
        ['Ubiquiti', 'USW-Pro-24-PoE', 'networkswitch', 1, 'unifi-usw-pro-24-poe', false],
        ['Ubiquiti', 'USW-Pro-48-PoE', 'networkswitch', 1, 'unifi-usw-pro-48-poe', false],
        // 400 mm deep - in a 600 mm rack nothing fits behind it.
        ['Ubiquiti', 'USW-Pro-Max-48-PoE', 'networkswitch', 1, null, true],
        ['APC', 'Smart-UPS 1500 RM', 'ups', 2, 'apc-smart-ups-rack', false],
        ['Dell', 'PowerEdge R650', 'server', 1, 'dell-poweredge-1he', false],
        // Tower, converted for the rack: 4U, 68 cm deep.
        ['Wortmann', 'TERRA SERVER 7430 G5', 'server', 4, null, true],
    ];

    public function run(): void
    {
        foreach (self::MODELS as [$manufacturer, $model, $type, $units, $drawing, $fullDepth]) {
            $entry = DeviceModel::firstOrCreate(
                [
                    'device_type' => $type,
                    'manufacturer_key' => DeviceModel::schluessel($manufacturer),
                    'model_key' => DeviceModel::schluessel($model),
                ],
                [
                    'manufacturer' => $manufacturer,
                    'model' => $model,
                    'height_units' => $units,
                    'full_depth' => $fullDepth,
                    'drawing' => $drawing,
                ]
            );

            $this->photo($entry);
        }
    }

    /**
     * A product photo from database/seeders/images/, named after manufacturer
     * and model ("ubiquiti-usw-pro-24-poe.png") - copied into storage as if
     * uploaded under Admin -> Gerätemodelle.
     *
     * Only when the entry has none yet: an image someone uploaded by hand
     * stays.
     */
    private function photo(DeviceModel $entry): void
    {
        $name = Str::slug($entry->manufacturer.' '.$entry->model).'.png';
        $source = database_path('seeders/images/'.$name);

        if ($entry->image_path || ! is_file($source)) {
            return;
        }

        $target = DeviceModel::BILDORDNER.'/'.$name;
        Storage::disk('local')->put($target, file_get_contents($source));
        $entry->update(['image_path' => $target]);
    }
}
