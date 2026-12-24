<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    /**
     * Seed the buildings where students attend classes in the current semester.
     */
    public function run(): void
    {
        $now = now();

        /** @var array<int, array{code: string, name_th: string, name_en: string|null, description: string|null, image_path: string|null, latitude: float|null, longitude: float|null}> $buildings */
        $buildings = [
            [
                'code' => '4',
                'name_th' => 'อาคาร 4',
                'name_en' => 'Building 4',
                'description' => 'อาคาร 4 เป็นอาคารหลักของคณะเทคโนโลยีดิจิทัล',
                'image_path' => null,
                'latitude' => 12.6629916,
                'longitude' => 102.1039476,
            ],
            [
                'code' => '35',
                'name_th' => 'อาคาร 35',
                'name_en' => 'Building 35',
                'description' => 'อาคาร 35 อาคารเรียนที่นักศึกษาใช้เรียนในภาคเรียนปัจจุบัน',
                'image_path' => null,
                'latitude' => 12.6647222,
                'longitude' => 102.1034296,
            ],
        ];

        $rows = array_map(
            fn (array $building): array => [...$building, 'created_at' => $now, 'updated_at' => $now],
            $buildings,
        );

        DB::table('building')->upsert(
            $rows,
            ['code'],
            ['name_th', 'name_en', 'description', 'image_path', 'latitude', 'longitude', 'updated_at'],
        );
    }
}
