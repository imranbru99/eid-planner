<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\EidPlan::query()->updateOrCreate(
            ['plan_name' => 'Plan 1'],
            [
                'plan_name' => 'Plan 1',
                'eid_name' => 'fitr',
                'prayer_on' => '2026-12-02',
                'masjid_name' => 'Masjid 1',
                'takbir_lead' => 'Takbir 1',
                'clothes' => 'Clothes 1',
                'meal_planned' => true,
                'note' => 'Notes for family note on record 1.'
            ]
        );
        \App\Models\EidPlan::query()->updateOrCreate(
            ['plan_name' => 'Plan 2'],
            [
                'plan_name' => 'Plan 2',
                'eid_name' => 'adha',
                'prayer_on' => '2026-12-03',
                'masjid_name' => 'Masjid 2',
                'takbir_lead' => 'Takbir 2',
                'clothes' => 'Clothes 2',
                'meal_planned' => false,
                'note' => 'Notes for family note on record 2.'
            ]
        );
        \App\Models\EidPlan::query()->updateOrCreate(
            ['plan_name' => 'Plan 3'],
            [
                'plan_name' => 'Plan 3',
                'eid_name' => 'fitr',
                'prayer_on' => '2026-12-04',
                'masjid_name' => 'Masjid 3',
                'takbir_lead' => 'Takbir 3',
                'clothes' => 'Clothes 3',
                'meal_planned' => true,
                'note' => 'Notes for family note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Eidtable Masjid',
                'reach' => 'desk1@eid-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Eidtable Masjid',
                'reach' => 'desk2@eid-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Eidtable Masjid',
                'reach' => 'desk3@eid-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
