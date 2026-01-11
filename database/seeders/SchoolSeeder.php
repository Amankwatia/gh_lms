<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schools = [
            [
                'name' => 'Achimota School',
                'code' => 'ACHIMOTA',
                'email' => 'info@achimota.edu.gh',
                'phone' => '+233302401234',
                'address' => 'Achimota, Accra, Greater Accra Region',
                'region' => 'Greater Accra',
                'motto' => 'Ut Omnes Unum Sint',
                'is_active' => true,
            ],
            [
                'name' => 'Wesley Girls High School',
                'code' => 'WGHS',
                'email' => 'info@wesleygirls.edu.gh',
                'phone' => '+233332023456',
                'address' => 'Cape Coast, Central Region',
                'region' => 'Central',
                'motto' => 'Live Pure, Speak True, Right Wrong, Follow the King',
                'is_active' => true,
            ],
            [
                'name' => 'Prempeh College',
                'code' => 'PREMPEH',
                'email' => 'info@prempeh.edu.gh',
                'phone' => '+233322034567',
                'address' => 'Kumasi, Ashanti Region',
                'region' => 'Ashanti',
                'motto' => 'Nihil Nisi Optimum',
                'is_active' => true,
            ],
            [
                'name' => 'Mfantsipim School',
                'code' => 'MFANTSIPIM',
                'email' => 'info@mfantsipim.edu.gh',
                'phone' => '+233332045678',
                'address' => 'Cape Coast, Central Region',
                'region' => 'Central',
                'motto' => 'Dwen Hwe Kan',
                'is_active' => true,
            ],
            [
                'name' => 'St. Augustine College',
                'code' => 'AUGUSCO',
                'email' => 'info@augusco.edu.gh',
                'phone' => '+233332056789',
                'address' => 'Cape Coast, Central Region',
                'region' => 'Central',
                'motto' => 'Omnia Vincit Labor',
                'is_active' => true,
            ],
        ];

        foreach ($schools as $school) {
            School::create($school);
        }
    }
}
