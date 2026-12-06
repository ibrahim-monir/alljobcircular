<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BangladeshLocationSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/bangladesh-administrative-areas.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        DB::transaction(function () use ($data) {
            foreach ($data['divisions'] as $divisionData) {
                $division = Location::query()
                    ->whereNull('parent_id')
                    ->where('name', $divisionData['name'])
                    ->first();

                if (! $division) {
                    $division = Location::create([
                        'name' => $divisionData['name'],
                        'level' => 'division',
                    ]);
                } elseif ($division->level !== 'division') {
                    $division->update(['level' => 'division']);
                }

                foreach ($divisionData['districts'] as $districtData) {
                    $district = Location::updateOrCreate(
                        ['name' => $districtData['name'], 'parent_id' => $division->id],
                        ['level' => 'district']
                    );

                    foreach ($districtData['upazilas'] as $upazilaName) {
                        Location::updateOrCreate(
                            ['name' => $upazilaName, 'parent_id' => $district->id],
                            ['level' => 'upazila']
                        );
                    }
                }
            }
        });
    }
}
