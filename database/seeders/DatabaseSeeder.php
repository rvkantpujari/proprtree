<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public $property;
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CountrySeeder::class);

        Property::withoutEvents(function () {
            $property = Property::create([
                'property_name' => 'ProprTree',
                'property_display_name' => 'Propr🌴ree',
                'property_slug' => 'proprtree-project',
                'random_slug_key' => 'project',
                'total_units' => 1,
                'street' => 'NA',
                'city' => 'NA',
                'country_id' => 101
            ]);
            $this->property = $property;
        });

        // User::factory(10)->create();

        User::create([
            'first_name' => 'Ravi Kant',
            'last_name' => 'Pujari',
            'email' => 'proprtree@gmail.com',
            'password' => 'ravi',
            'is_super_admin' => true,
        ]);

        User::create([
            'first_name' => 'Amit',
            'last_name' => 'Kumar',
            'email' => 'amit@gmail.com',
            'password' => 'amit',
            'is_super_admin' => false,
        ]);
    }
}
